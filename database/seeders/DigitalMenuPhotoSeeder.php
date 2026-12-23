<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Support\DigitalMenu\BranchMenu;
use App\Support\DigitalMenu\MenuBranches;
use App\Support\DigitalMenu\MenuImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Puts the kitchen's photo shoot on the QR menu: one item per photograph, served at every branch.
 *
 *   php artisan db:seed --class=DigitalMenuPhotoSeeder
 *
 * Photos come from public/images/koba/menu-{slug}-960.webp (made from the full-size originals in storage/app/media-originals, not in git) and are
 * copied to the QR menu's own image folder, so replacing one in the admin never touches the site.
 * Prices (ETB) and descriptions are SAMPLES to start from: check them in
 * Admin → QR menu → Items (or set per-branch prices in Branch menus) before going live.
 *
 * Safe to run again: categories are matched by name. An item that already exists (by name)
 * keeps everything the admin set; only an empty price or description is filled in.
 */
class DigitalMenuPhotoSeeder extends Seeder
{
    /** Category name => [description, cover photo slug, sort order]. */
    private const CATEGORIES = [
        'Cakes & Slices' => ['Whole cakes, layered slices and loaf cakes from our pastry kitchen.', 'black-forest', 0],
        'Pastries' => ['Baked fresh every morning.', 'butter-croissant', 1],
    ];

    /** [photo slug, item name, category, sample price, sample description]. Names follow the photo file names. */
    private const ITEMS = [
        ['black-forest', 'Black Forest', 'Cakes & Slices', 320, 'Chocolate sponge layered with cream and cherries, finished with dark chocolate.'],
        ['red-velvet', 'Red Velvet', 'Cakes & Slices', 290, 'Cocoa-red sponge with a silky cream cheese frosting.'],
        ['tiramisu-cake', 'Tiramisu Cake', 'Cakes & Slices', 340, 'Espresso-soaked sponge, mascarpone cream and a dusting of cocoa.'],
        ['chocolate-fudge', 'Chocolate Fudge', 'Cakes & Slices', 350, 'Dense fudge sponge under a dark mirror glaze.'],
        ['opera-cake', 'Opera Cake', 'Cakes & Slices', 330, 'Thin almond sponge, coffee buttercream and chocolate ganache, layered fine.'],
        ['trio-chocolate', 'Trio Chocolate', 'Cakes & Slices', 340, 'Dark, milk and white chocolate mousse in three even layers.'],
        ['belgian-chocolate', 'Belgian Chocolate', 'Cakes & Slices', 360, 'Rich Belgian chocolate mousse on a crisp base, glazed dark.'],
        ['ethiopian-espresso', 'Ethiopian Espresso', 'Cakes & Slices', 320, 'Chocolate and cream layers infused with Ethiopian espresso.'],
        ['honey-caramel-cake', 'Honey Caramel Cake', 'Cakes & Slices', 300, 'Soft honey sponge with caramel cream and a glossy caramel dome.'],
        ['russian-cake', 'Russian Cake', 'Cakes & Slices', 280, 'Layered sponge with buttercream and nuts, an old favourite.'],
        ['strawberry-vanilla', 'Strawberry Vanilla', 'Cakes & Slices', 300, 'Vanilla sponge with strawberry cream and a bright fruit glaze.'],
        ['chocolate-layer-cake', 'Chocolate Layer Cake', 'Cakes & Slices', 320, 'Chocolate sponge and hazelnut cream, crowned with a chocolate plaque.'],
        ['custard-caramel', 'Custard Caramel', 'Cakes & Slices', 260, 'Light sponge layered with vanilla custard and caramel.'],
        ['event-caramel', 'Event Caramel', 'Cakes & Slices', 280, 'Caramel cream between thin vanilla layers, piped with caramel.'],
        ['basque-cheesecake', 'Basque Cheesecake', 'Cakes & Slices', 330, 'Burnt-top Basque cheesecake: caramelised outside, creamy within.'],
        ['new-cheesecake', 'New Cheesecake', 'Cakes & Slices', 310, 'Creamy baked cheesecake finished with lemon cream and meringue.'],
        ['chocolate-brownie', 'Chocolate Brownie', 'Cakes & Slices', 220, 'A fudgy chocolate brownie dome topped with a chocolate disc.'],
        ['banana-slice', 'Banana Slice', 'Cakes & Slices', 180, 'Moist banana bread, sliced thick.'],
        ['marble-slice', 'Marble Slice', 'Cakes & Slices', 180, 'Vanilla and chocolate swirled through a buttery loaf.'],
        ['lemon-pound', 'Lemon Pound', 'Cakes & Slices', 170, 'Buttery pound cake bright with lemon zest.'],
        ['butter-croissant', 'Butter Croissant', 'Pastries', 110, 'All-butter croissant: crisp layers, soft centre.'],
        ['chocolate-croissant', 'Chocolate Croissant', 'Pastries', 130, 'Croissant dough rolled around dark chocolate.'],
        ['portuguese-tart', 'Portuguese Tart', 'Pastries', 120, 'Flaky pastry around a caramelised custard centre.'],
        ['pineapple-pie', 'Pineapple Pie', 'Pastries', 140, 'Golden pastry filled with sweet pineapple.'],
        ['white-dark-chocolate-muffins', 'White & Dark Chocolate Muffin', 'Pastries', 150, 'Chocolate muffin with dark chocolate chunks and a white chocolate drizzle.'],
        ['chocolate-donut', 'Chocolate Donut', 'Pastries', 110, 'Soft yeast donut dipped in chocolate glaze.'],
        ['custard-donut', 'Custard Donut', 'Pastries', 120, 'Sugar-dusted donut filled with vanilla custard.'],
        ['fasting-donut', 'Fasting Donut', 'Pastries', 100, 'Our donut for fasting days, golden and lightly sweet.'],
        ['honey-bread', 'Honey Bread', 'Pastries', 90, 'Soft, lightly sweet bread made with honey.'],
        ['sliced-honey-bread', 'Sliced Honey Bread', 'Pastries', 120, 'Flaky honey bread, cut into pieces to share.'],
    ];

    public function run(MenuBranches $branches): void
    {
        $keys = $branches->keys();
        $categories = [];

        foreach (self::CATEGORIES as $name => [$description, $cover, $order]) {
            $category = MenuCategory::firstOrNew(['name' => $name]);
            if (! $category->exists) {
                $category->fill(['description' => $description, 'image' => $this->photo($cover, 'categories'), 'sort_order' => $order])->save();
            }
            $categories[$name] = $category;
        }

        $added = 0;
        $filled = 0;
        foreach (self::ITEMS as $order => [$slug, $name, $categoryName, $price, $description]) {
            if ($existing = MenuItem::firstWhere('name', $name)) {
                // Fill only what is still empty; never overwrite the admin's own price or text.
                $missing = array_filter(['price' => $existing->price === null ? $price : null, 'description' => blank($existing->description) ? $description : null], fn ($v) => $v !== null);
                if ($missing) {
                    $existing->update($missing);
                    $filled++;
                }

                continue;
            }
            $category = $categories[$categoryName];
            $item = MenuItem::create([
                'category_id' => $category->id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'image' => $this->photo($slug, 'items'),
                'is_available' => true,
                'is_featured' => false,
                'sort_order' => $order + 1,
            ]);
            BranchMenu::syncItem($item, $keys);
            $added++;
        }

        // Every branch serves these items, so every branch shows their categories.
        foreach ($categories as $category) {
            BranchMenu::syncCategory($category, $keys);
        }

        $this->command?->info("QR menu: $added items added and $filled given sample prices or descriptions, at ".count($keys).' branches.');
    }

    /** Copies public/images/koba/menu-{slug}-960.webp to the QR menu's image folder; returns its path there. */
    private function photo(string $slug, string $folder): ?string
    {
        $source = public_path("images/koba/menu-$slug-960.webp");
        if (! is_file($source)) {
            return null;
        }
        $path = "digital-menu/$folder/photo-$slug.webp";
        Storage::disk(MenuImages::DISK)->put($path, file_get_contents($source));

        return $path;
    }
}
