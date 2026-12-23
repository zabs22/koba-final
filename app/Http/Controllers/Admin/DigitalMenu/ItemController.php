<?php

namespace App\Http\Controllers\Admin\DigitalMenu;

use App\Http\Controllers\Admin\DigitalMenu\Concerns\AssignsBranches;
use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\RestaurantSetting;
use App\Support\DigitalMenu\BranchMenu;
use App\Support\DigitalMenu\MenuBranches;
use App\Support\DigitalMenu\MenuImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** QR digital menu: the dishes and drinks, their prices and availability. */
class ItemController extends Controller
{
    use AssignsBranches;

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'integer'],
            'show' => ['nullable', Rule::in(['all', 'available', 'unavailable', 'featured'])],
        ]);

        $items = MenuItem::query()
            ->with('category')
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('menu_items.name', 'like', '%'.addcslashes($q, '%_\\').'%'))
            ->when($filters['category'] ?? null, fn ($query, $id) => $query->where('menu_items.category_id', $id))
            ->when(($filters['show'] ?? 'all') === 'available', fn ($query) => $query->where('menu_items.is_available', true))
            ->when(($filters['show'] ?? 'all') === 'unavailable', fn ($query) => $query->where('menu_items.is_available', false))
            ->when(($filters['show'] ?? 'all') === 'featured', fn ($query) => $query->where('menu_items.is_featured', true))
            ->join('menu_categories', 'menu_categories.id', '=', 'menu_items.category_id')
            ->orderBy('menu_categories.sort_order')
            ->orderBy('menu_items.sort_order')
            ->orderBy('menu_items.name')
            ->select('menu_items.*')
            ->paginate(20)
            ->withQueryString();

        return view('admin.digital-menu.items.index', [
            'items' => $items,
            'categories' => MenuCategory::ordered()->get(),
            'filters' => $filters,
            'settings' => RestaurantSetting::current(),
            'totals' => [
                'all' => MenuItem::count(),
                'available' => MenuItem::where('is_available', true)->count(),
                'featured' => MenuItem::where('is_featured', true)->count(),
            ],
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! MenuCategory::exists()) {
            return redirect()->route('admin.digital-menu.categories.create')
                ->with('error', 'Add a category first: every item belongs to one.');
        }

        $item = new MenuItem(['category_id' => $request->integer('category') ?: null]);

        return view('admin.digital-menu.items.form', $this->formData($item));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $branches = $this->requestedBranches($request);
        $data['image'] = $request->hasFile('image') ? MenuImages::store($request->file('image'), 'items') : null;

        $item = MenuItem::create($data);
        // A new item goes to the ticked branches (all of them when the form has no choice).
        BranchMenu::syncItem($item, $branches ?? app(MenuBranches::class)->keys());

        return redirect()->route('admin.digital-menu.items.index')->with('status', "“{$item->name}” was added to the menu.");
    }

    public function edit(MenuItem $item): View
    {
        return view('admin.digital-menu.items.form', $this->formData($item));
    }

    public function update(Request $request, MenuItem $item): RedirectResponse
    {
        $data = $this->validated($request);
        $branches = $this->requestedBranches($request);
        $data['image'] = MenuImages::replace($request->file('image'), $item->image, 'items', $request->boolean('remove_image'));

        $item->update($data);
        if ($branches !== null) {
            BranchMenu::syncItem($item, $branches);
        }

        return redirect()->route('admin.digital-menu.items.index')->with('status', "“{$item->name}” was saved.");
    }

    public function destroy(MenuItem $item): RedirectResponse
    {
        MenuImages::delete($item->image);
        $item->delete();

        return redirect()->route('admin.digital-menu.items.index')->with('status', "“{$item->name}” was deleted.");
    }

    /** Quick switch from the list: available / unavailable, featured / not. */
    public function toggle(Request $request, MenuItem $item): RedirectResponse
    {
        $field = $request->validate(['field' => ['required', Rule::in(['is_available', 'is_featured'])]])['field'];
        $item->update([$field => ! $item->{$field}]);

        $message = match ($field) {
            'is_available' => $item->is_available ? "“{$item->name}” is available again." : "“{$item->name}” is marked unavailable.",
            'is_featured' => $item->is_featured ? "“{$item->name}” is featured." : "“{$item->name}” is no longer featured.",
        };

        return back()->with('status', $message);
    }

    private function formData(MenuItem $item): array
    {
        return [
            'item' => $item,
            'categories' => MenuCategory::ordered()->get(),
            'settings' => RestaurantSetting::current(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'integer', Rule::exists('menu_categories', 'id')],
            'description' => ['nullable', 'string', 'max:2000'],
            // Optional: with no price, guests see "Ask for the price".
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999', 'decimal:0,2'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'dietary' => ['nullable', 'array'],
            'dietary.*' => [Rule::in(array_keys(MenuItem::MARKS))],
            'image' => MenuImages::RULES,
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'price.decimal' => 'The price can have at most two decimal places.',
        ], ['category_id' => 'category']);

        return [
            ...collect($data)->except(['image', 'remove_image'])->all(),
            'sort_order' => $data['sort_order'] ?? 0,
            // Kept in the menus' order; none ticked is saved as no marks.
            'dietary' => array_values(array_intersect(array_keys(MenuItem::MARKS), $data['dietary'] ?? [])) ?: null,
            // Unticked checkboxes are not sent at all.
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }
}
