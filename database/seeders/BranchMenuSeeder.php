<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\MenuItemBranch;
use App\Support\DigitalMenu\MenuBranches;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Puts each branch's printed menu on its QR menu (data: config/branch_menus.php).
 *
 *   php artisan db:seed --class=BranchMenuSeeder
 *
 * Each dish is served only at the branches whose menu lists it, at that branch's price.
 * Other branches are not touched.
 *
 * Safe to run again, and it never undoes the admin's work:
 * - categories and items are matched by name (an item by name within its category), so
 *   nothing is added twice; a dish already on the QR menu (Cappuccino) only gets the
 *   branch's price;
 * - a branch price, description or dietary mark that is already set is kept;
 * - items the admin took off a branch's menu stay off (an existing branch row is not re-enabled).
 */
class BranchMenuSeeder extends Seeder
{
    /**
     * Categories made earlier by DigitalMenuPhotoSeeder, moved after the food
     * (to their place in config) only while they are still at their first position.
     */
    private const FIRST_ORDER = ['Cakes & Slices' => [0, 20], 'Pastries' => [1, 21], 'Hot Drinks' => [2, 30]];

    public function run(MenuBranches $branches): void
    {
        $config = config('branch_menus');
        $known = $branches->keys();
        $counts = ['categories' => 0, 'items' => 0, 'priced' => 0];

        $categories = [];
        foreach ($config['categories'] as $name => $info) {
            $categories[$name] = $this->category($name, $info, $counts);
        }
        foreach (self::FIRST_ORDER as $name => [$from, $to]) {
            MenuCategory::where('name', $name)->where('sort_order', $from)->update(['sort_order' => $to]);
        }

        foreach ($config['branches'] as $branch => $menu) {
            if (! in_array($branch, $known, true)) {
                $this->command?->warn("No branch called “{$branch}”: its menu was skipped.");

                continue;
            }
            foreach ($menu as $categoryName => $rows) {
                $category = $categories[$categoryName];
                $category->branchLinks()->firstOrCreate(['branch_key' => $branch]);

                foreach ($rows as $order => [$name, $price, $marks, $description]) {
                    $item = $this->item($category, $name, $price, self::marks($marks, $config['marks']), $description, $order + 1, $counts);
                    $this->serve($item, $branch, $price, $counts);
                }
            }
        }

        $this->command?->info(sprintf(
            'Branch menus: %d categories and %d items added, %d branch prices set (%s).',
            $counts['categories'], $counts['items'], $counts['priced'], implode(', ', array_keys($config['branches'])),
        ));
    }

    private function category(string $name, array $info, array &$counts): MenuCategory
    {
        $category = MenuCategory::firstOrNew(['name' => $name]);
        if (! $category->exists) {
            $category->fill(['description' => $info['description'], 'sort_order' => $info['order'], 'status' => MenuCategory::ACTIVE])->save();
            $counts['categories']++;
        } elseif (blank($category->description) && $info['description']) {
            $category->update(['description' => $info['description']]);
        }

        return $category;
    }

    private function item(MenuCategory $category, string $name, int $price, array $marks, ?string $description, int $order, array &$counts): MenuItem
    {
        $item = MenuItem::where('category_id', $category->id)->whereRaw('lower(name) = ?', [Str::lower($name)])->first();

        if (! $item) {
            $counts['items']++;

            return MenuItem::create([
                'category_id' => $category->id,
                'name' => $name,
                'description' => $description,
                // The usual price: the first branch's. Every branch that serves it gets its own below.
                'price' => $price,
                'dietary' => $marks ?: null,
                'is_available' => true,
                'is_featured' => false,
                'sort_order' => $order,
            ]);
        }

        // Fill in only what is still empty.
        $missing = array_filter([
            'description' => blank($item->description) ? $description : null,
            'dietary' => empty($item->dietary) && $marks ? $marks : null,
        ]);
        if ($missing) {
            $item->update($missing);
        }

        return $item;
    }

    /** The branch serves the item at its own price (unless a branch price is already set). */
    private function serve(MenuItem $item, string $branch, int $price, array &$counts): void
    {
        $link = MenuItemBranch::firstOrNew(['item_id' => $item->id, 'branch_key' => $branch]);
        if (! $link->exists) {
            $link->is_available = true;
        }
        if ($link->price === null) {
            $link->price = $price;
            $counts['priced']++;
        }
        $link->save();
    }

    /** 'vf' => ['fasting', 'vegetarian'], in the menus' order. */
    private static function marks(string $letters, array $map): array
    {
        $keys = array_map(fn ($letter) => $map[$letter], array_filter(str_split($letters)));

        return array_values(array_intersect(array_keys(MenuItem::MARKS), $keys));
    }
}
