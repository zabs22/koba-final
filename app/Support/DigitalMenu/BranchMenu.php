<?php

namespace App\Support\DigitalMenu;

use App\Models\MenuCategory;
use App\Models\MenuCategoryBranch;
use App\Models\MenuItem;
use App\Models\MenuItemBranch;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * One branch's public menu, and keeping branch assignments in step.
 *
 * A guest at a branch sees an item only when all of these hold:
 *   - its category is active and assigned to that branch,
 *   - the item is assigned to that branch and available there,
 *   - the item is not switched off everywhere (menu_items.is_available).
 * Everything is filtered by the branch key in the query itself, so another
 * branch's items or prices can never reach the page.
 */
final class BranchMenu
{
    /** @return Collection<int, MenuCategory> categories with their items (each carrying branch_price) */
    public static function categories(string $branch): Collection
    {
        return MenuCategory::active()->ordered()
            ->whereHas('branchLinks', fn ($query) => $query->where('branch_key', $branch))
            ->with(['items' => fn ($query) => $query->ordered()
                ->join('menu_item_branch', function (JoinClause $join) use ($branch) {
                    $join->on('menu_item_branch.item_id', '=', 'menu_items.id')
                        ->where('menu_item_branch.branch_key', '=', $branch)
                        ->where('menu_item_branch.is_available', '=', true);
                })
                ->where('menu_items.is_available', true)
                ->select('menu_items.*', DB::raw('COALESCE(menu_item_branch.price, menu_items.price) as branch_price')),
            ])
            ->get()
            ->filter(fn (MenuCategory $category) => $category->items->isNotEmpty())
            ->values();
    }

    /** Assign an item to exactly these branches, keeping the price and availability already set at the others. */
    public static function syncItem(MenuItem $item, array $branches): void
    {
        $item->branchLinks()->whereNotIn('branch_key', $branches)->delete();
        $have = $item->branchLinks()->pluck('branch_key')->all();

        foreach (array_diff($branches, $have) as $key) {
            $item->branchLinks()->create(['branch_key' => $key]);
        }
    }

    /** Show a category at exactly these branches. */
    public static function syncCategory(MenuCategory $category, array $branches): void
    {
        $category->branchLinks()->whereNotIn('branch_key', $branches)->delete();
        $have = $category->branchLinks()->pluck('branch_key')->all();

        foreach (array_diff($branches, $have) as $key) {
            $category->branchLinks()->create(['branch_key' => $key]);
        }
    }

    /** Counts per branch key, for the admin overview. */
    public static function counts(): array
    {
        $categories = MenuCategoryBranch::query()->selectRaw('branch_key, count(*) as total')->groupBy('branch_key')->pluck('total', 'branch_key');
        $items = MenuItemBranch::query()->selectRaw('branch_key, count(*) as total, sum(case when is_available then 1 else 0 end) as available')
            ->groupBy('branch_key')->get()->keyBy('branch_key');

        return collect($categories->keys())->merge($items->keys())->unique()->mapWithKeys(fn ($key) => [$key => [
            'categories' => (int) ($categories[$key] ?? 0),
            'items' => (int) ($items[$key]->total ?? 0),
            'available' => (int) ($items[$key]->available ?? 0),
        ]])->all();
    }
}
