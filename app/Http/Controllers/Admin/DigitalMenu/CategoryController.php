<?php

namespace App\Http\Controllers\Admin\DigitalMenu;

use App\Http\Controllers\Admin\DigitalMenu\Concerns\AssignsBranches;
use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Support\DigitalMenu\BranchMenu;
use App\Support\DigitalMenu\MenuBranches;
use App\Support\DigitalMenu\MenuImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** QR digital menu: the categories, their order and whether guests see them. */
class CategoryController extends Controller
{
    use AssignsBranches;

    public function index(): View
    {
        return view('admin.digital-menu.categories.index', [
            'categories' => MenuCategory::ordered()->withCount('items')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.digital-menu.categories.form', ['category' => new MenuCategory]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $branches = $this->requestedBranches($request);
        $data['image'] = $request->hasFile('image') ? MenuImages::store($request->file('image'), 'categories') : null;
        $data['sort_order'] = MenuCategory::nextSortOrder();

        $category = MenuCategory::create($data);
        // A new category goes to the ticked branches (all of them when the form has no choice).
        BranchMenu::syncCategory($category, $branches ?? app(MenuBranches::class)->keys());

        return redirect()->route('admin.digital-menu.categories.index')->with('status', "“{$category->name}” was added to the menu.");
    }

    public function edit(MenuCategory $category): View
    {
        return view('admin.digital-menu.categories.form', ['category' => $category]);
    }

    public function update(Request $request, MenuCategory $category): RedirectResponse
    {
        $data = $this->validated($request);
        $branches = $this->requestedBranches($request);
        $data['image'] = MenuImages::replace($request->file('image'), $category->image, 'categories', $request->boolean('remove_image'));

        $category->update($data);
        if ($branches !== null) {
            BranchMenu::syncCategory($category, $branches);
        }

        return redirect()->route('admin.digital-menu.categories.index')->with('status', "“{$category->name}” was saved.");
    }

    public function destroy(MenuCategory $category): RedirectResponse
    {
        $count = $category->items()->count();
        if ($count > 0) {
            return back()->with('error', "“{$category->name}” still has {$count} ".str('item')->plural($count).'. Move or delete them first.');
        }

        MenuImages::delete($category->image);
        $category->delete();

        return redirect()->route('admin.digital-menu.categories.index')->with('status', "“{$category->name}” was deleted.");
    }

    /** Show or hide the category (and its items) on the public menu. */
    public function toggle(MenuCategory $category): RedirectResponse
    {
        $category->update(['status' => $category->isActive() ? MenuCategory::INACTIVE : MenuCategory::ACTIVE]);

        return back()->with('status', $category->isActive() ? "“{$category->name}” is visible on the menu." : "“{$category->name}” is hidden from the menu.");
    }

    /** Move one place up or down in the menu. */
    public function move(Request $request, MenuCategory $category): RedirectResponse
    {
        $direction = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'];

        DB::transaction(function () use ($category, $direction) {
            // Number the categories 0..n in their current order, then swap with the neighbour.
            $ids = MenuCategory::ordered()->lockForUpdate()->pluck('id')->all();
            $at = array_search($category->id, $ids, true);
            $to = $direction === 'up' ? $at - 1 : $at + 1;

            if (isset($ids[$to])) {
                [$ids[$at], $ids[$to]] = [$ids[$to], $ids[$at]];
            }

            foreach ($ids as $position => $id) {
                MenuCategory::whereKey($id)->update(['sort_order' => $position]);
            }
        });

        return back();
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in([MenuCategory::ACTIVE, MenuCategory::INACTIVE])],
            'image' => MenuImages::RULES,
            'remove_image' => ['nullable', 'boolean'],
        ], [], ['name' => 'category name']);

        // The image is stored by the caller.
        return collect($data)->except(['image', 'remove_image'])->all();
    }
}
