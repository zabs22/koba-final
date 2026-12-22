<?php

namespace App\Http\Controllers\Admin\DigitalMenu;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuCategoryBranch;
use App\Models\MenuItem;
use App\Models\MenuItemBranch;
use App\Models\RestaurantSetting;
use App\Support\DigitalMenu\BranchMenu;
use App\Support\DigitalMenu\MenuBranches;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * QR digital menu, per branch: which categories and dishes each branch serves,
 * at what price, and whether each dish is available there today.
 * The branches themselves are managed in Admin → Branches.
 */
class BranchMenuController extends Controller
{
    public function __construct(private MenuBranches $branches) {}

    public function index(): View
    {
        return view('admin.digital-menu.branches.index', [
            'branches' => $this->branches->all(),
            'counts' => BranchMenu::counts(),
            'totals' => ['categories' => MenuCategory::count(), 'items' => MenuItem::count()],
        ]);
    }

    public function edit(string $branch): View
    {
        $info = $this->branches->find($branch) ?? abort(404);

        return view('admin.digital-menu.branches.edit', [
            'branch' => $info,
            'branches' => $this->branches->all(),
            'categories' => MenuCategory::ordered()->with(['items' => fn ($query) => $query->ordered()])->get(),
            'shownCategories' => MenuCategoryBranch::where('branch_key', $branch)->pluck('category_id')->flip(),
            'links' => MenuItemBranch::where('branch_key', $branch)->get()->keyBy('item_id'),
            'settings' => RestaurantSetting::current(),
        ]);
    }

    public function update(Request $request, string $branch): RedirectResponse
    {
        $info = $this->branches->find($branch) ?? abort(404);

        $data = $request->validate([
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer'],
            'items' => ['nullable', 'array'],
            'items.*.on' => ['nullable', 'boolean'],
            'items.*.available' => ['nullable', 'boolean'],
            'items.*.price' => ['nullable', 'numeric', 'min:0', 'max:99999999', 'decimal:0,2'],
        ], [
            'items.*.price.decimal' => 'A price can have at most two decimal places.',
            'items.*.price.*' => 'Enter a price of 0 or more, or leave it empty for the usual price.',
        ]);

        $categoryIds = MenuCategory::whereIn('id', $data['categories'] ?? [])->pluck('id')->all();
        $rows = $data['items'] ?? [];

        DB::transaction(function () use ($branch, $categoryIds, $rows) {
            MenuCategoryBranch::where('branch_key', $branch)->whereNotIn('category_id', $categoryIds)->delete();
            $have = MenuCategoryBranch::where('branch_key', $branch)->pluck('category_id')->all();
            foreach (array_diff($categoryIds, $have) as $id) {
                MenuCategoryBranch::create(['category_id' => $id, 'branch_key' => $branch]);
            }

            // Only items that exist, and only the rows the form sent.
            foreach (MenuItem::whereIn('id', array_keys($rows))->pluck('id') as $id) {
                $row = $rows[$id];
                if (empty($row['on'])) {
                    MenuItemBranch::where('branch_key', $branch)->where('item_id', $id)->delete();

                    continue;
                }
                MenuItemBranch::updateOrCreate(
                    ['item_id' => $id, 'branch_key' => $branch],
                    ['price' => ($row['price'] ?? '') === '' ? null : $row['price'], 'is_available' => ! empty($row['available'])],
                );
            }
        });

        return redirect()->route('admin.digital-menu.branches.edit', $branch)->with('status', "{$info['short']}'s menu was saved.");
    }

    /** Start a branch's menu from another's: same categories, dishes, prices and availability. */
    public function copy(Request $request, string $branch): RedirectResponse
    {
        $info = $this->branches->find($branch) ?? abort(404);
        $from = $request->validate([
            'from' => ['required', 'string', Rule::in(array_diff($this->branches->keys(), [$branch]))],
        ], ['from.*' => 'Choose another branch to copy from.'])['from'];
        $source = $this->branches->find($from);

        DB::transaction(function () use ($branch, $from) {
            MenuCategoryBranch::where('branch_key', $branch)->delete();
            MenuItemBranch::where('branch_key', $branch)->delete();

            foreach (MenuCategoryBranch::where('branch_key', $from)->get() as $link) {
                MenuCategoryBranch::create(['category_id' => $link->category_id, 'branch_key' => $branch]);
            }
            foreach (MenuItemBranch::where('branch_key', $from)->get() as $link) {
                MenuItemBranch::create(['item_id' => $link->item_id, 'branch_key' => $branch, 'price' => $link->price, 'is_available' => $link->is_available]);
            }
        });

        return redirect()->route('admin.digital-menu.branches.edit', $branch)->with('status', "{$info['short']} now has {$source['short']}'s menu.");
    }
}
