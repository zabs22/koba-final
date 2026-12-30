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
        // Third batch (Drive folder). Sort orders sit after Pastries (21) and before Hot Drinks (30) on the branch menus.
        'Whole Cakes' => ['Whole cakes to take home or order for a celebration.', 'red-velvet-whole', 22],
        'Bread' => ['Baguettes, loaves, sliced bread and focaccia from our bakery.', 'bread-basket', 23],
        'Cookies' => ['Cookies by the box, jar or pack.', 'cookie-stack', 24],
        'Chocolates' => ['Hand-finished chocolate bonbons and pralines.', 'bonbon-plate', 25],
    ];

    /** [photo slug, item name, category, sample price (null = not set yet), sample description]. Names follow the photo file names. */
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
        // Second batch from the shoot's Drive folder (Koba Photos-168, 180, 68, 69, 63, 100). Named as on the website;
        // no price yet (the menu shows "Ask for the price" until one is set in Admin → QR menu → Items).
        ['almond-croissant', 'Almond Croissant', 'Pastries', null, 'Our croissant, filled with almond cream and toasted almonds, dusted with icing sugar.'],
        ['pecan-tart', 'Pecan Tart', 'Pastries', null, 'Toasted pecans in deep caramel on a shortcrust base.'],
        ['coffee-eclair', 'Coffee Éclair', 'Pastries', null, 'Coffee cream in a crisp choux shell, finished with coffee glaze.'],
        ['vanilla-eclair', 'Vanilla Éclair', 'Pastries', null, 'Vanilla cream in a crisp choux shell under a white glaze.'],
        ['chocolate-eclair', 'Chocolate Éclair', 'Pastries', null, 'Chocolate cream in a crisp choux shell, glazed in dark chocolate.'],
        ['vegetable-focaccia', 'Vegetable Focaccia', 'Pastries', null, 'Olive oil focaccia with an open, golden crumb.'],
        // Third batch from the Drive folder: names are GUESSES from the photos (no names came with them) and there are
        // no prices. Rename or price them in Admin → QR menu → Items once the kitchen confirms.
        ['opera-cake-whole', 'Opera Cake (Whole)', 'Whole Cakes', null, 'Our Opera Cake as a whole cake: fine sponge layers under a glossy chocolate top.'],
        ['red-velvet-whole', 'Red Velvet (Whole)', 'Whole Cakes', null, 'Our Red Velvet as a whole cake, finished with red velvet crumb.'],
        ['basque-cheesecake-whole', 'Basque Cheesecake (Whole)', 'Whole Cakes', null, 'Our Basque Cheesecake as a whole cake, with its caramelised top.'],
        ['new-cheesecake-whole', 'New Cheesecake (Whole)', 'Whole Cakes', null, 'Our New Cheesecake as a whole cake, crowned with meringue.'],
        ['custard-caramel-whole', 'Custard Caramel (Whole)', 'Whole Cakes', null, 'Our Custard Caramel as a whole cake: light layers under a white top.'],
        ['chocolate-fudge-whole', 'Chocolate Fudge (Whole)', 'Whole Cakes', null, 'Our Chocolate Fudge as a whole cake, glazed dark and wrapped in chocolate lace.'],
        ['chocolate-brownie-whole', 'Chocolate Brownie (Whole)', 'Whole Cakes', null, 'Our Chocolate Brownie as a whole cake, with a crunchy chocolate coating.'],
        ['belgian-chocolate-whole', 'Belgian Chocolate (Whole)', 'Whole Cakes', null, 'Our Belgian Chocolate as a whole cake: chocolate layers under a dark mirror glaze.'],
        ['vanilla-cream-cake-whole', 'Vanilla Cream Cake (Whole)', 'Whole Cakes', null, 'Vanilla sponge layers under a white wave-patterned cream top.'],
        ['cocoa-chocolate-cake-whole', 'Cocoa Chocolate Cake (Whole)', 'Whole Cakes', null, 'Chocolate layer cake finished with a cocoa-dusted top.'],
        ['chocolate-hazelnut-cake-whole', 'Chocolate Hazelnut Cake (Whole)', 'Whole Cakes', null, 'Round chocolate cake in a crunchy chocolate and nut coating.'],
        ['berry-cheesecake-whole', 'Berry Cheesecake (Whole)', 'Whole Cakes', null, 'Baked cheesecake under a glossy red berry glaze.'],
        ['caramel-layer-cake-whole', 'Caramel Layer Cake (Whole)', 'Whole Cakes', null, 'Vanilla and chocolate layers under a caramel glaze with a piped border.'],
        ['chocolate-mousse-cake-whole', 'Chocolate Mousse Cake (Whole)', 'Whole Cakes', null, 'Chocolate mousse cake decorated with cream dots and chocolate pearls.'],
        ['chocolate-block-cake-whole', 'Chocolate Block Cake (Whole)', 'Whole Cakes', null, 'Chocolate cake in squares, finished with a chocolate drip.'],
        ['tiramisu-slice', 'Tiramisu Slice', 'Cakes & Slices', null, 'Soft layers with a cocoa-dusted top and a chocolate leaf.'],
        ['red-berry-mousse', 'Red Berry Mousse', 'Cakes & Slices', null, 'White mousse crowned with a glossy red dome.'],
        ['croissant-roll', 'Croissant Roll', 'Pastries', null, 'Croissant dough rolled into a golden swirl.'],
        ['custard-danish', 'Custard Danish', 'Pastries', null, 'Flaky Danish pastry with a custard centre and a cherry.'],
        ['pastry-swirl', 'Pastry Swirl', 'Pastries', null, 'Flaky spiral pastry with a sweet filling.'],
        ['classic-baguette', 'Classic Baguette', 'Bread', null, 'Golden, crisp-crusted French baguette.'],
        ['seeded-baguette', 'Seeded Baguette', 'Bread', null, 'Baguette topped with poppy seeds.'],
        ['whole-wheat-baguette', 'Whole Wheat Baguette', 'Bread', null, 'A darker baguette made with whole wheat flour.'],
        ['flour-dusted-baguette', 'Flour-Dusted Baguette', 'Bread', null, 'Pale, flour-dusted baguette with a soft crust.'],
        ['country-loaf', 'Country Loaf', 'Bread', null, 'Round country loaf with a scored, flour-dusted crust.'],
        ['rustic-loaf', 'Rustic Loaf', 'Bread', null, 'Round rustic loaf, deeply scored and baked dark.'],
        ['sliced-brown-bread', 'Sliced Brown Bread', 'Bread', null, 'Brown bread, sliced and ready for toast or sandwiches.'],
        ['sliced-white-bread', 'Sliced White Bread', 'Bread', null, 'Soft white bread, sliced.'],
        ['sliced-fruit-bread', 'Sliced Fruit Bread', 'Bread', null, 'Fruit bread, sliced.'],
        ['olive-focaccia', 'Olive Focaccia', 'Bread', null, 'Golden focaccia studded with whole olives.'],
        ['black-olive-focaccia', 'Black Olive Focaccia', 'Bread', null, 'Golden focaccia dotted with black olives.'],
        ['chocolate-cookies', 'Chocolate Cookies', 'Cookies', null, 'Chocolate cookies in a KOBA gift box.'],
        ['butter-finger-cookies', 'Butter Finger Cookies', 'Cookies', null, 'Butter finger cookies in a KOBA gift box.'],
        ['butter-cookies', 'Butter Cookies', 'Cookies', null, 'Golden butter cookies in a KOBA jar.'],
        ['star-shortbread', 'Star Shortbread', 'Cookies', null, 'Star-shaped shortbread in a KOBA gift box.'],
        ['butter-ball-cookies', 'Butter Ball Cookies', 'Cookies', null, 'Melt-in-the-mouth butter balls in a KOBA gift box.'],
        ['chocolate-chip-cookies', 'Chocolate Chip Cookies', 'Cookies', null, 'Chocolate chip cookies in a KOBA jar.'],
        ['checkerboard-cookies', 'Checkerboard Cookies', 'Cookies', null, 'Vanilla and chocolate checkerboard cookies in a KOBA jar.'],
        ['chocolate-stuffed-cookie', 'Chocolate Stuffed Cookie', 'Cookies', null, 'Thick chocolate cookie with a chocolate drizzle.'],
        ['red-velvet-cookie', 'Red Velvet Cookie', 'Cookies', null, 'Thick red velvet cookie with a white chocolate drizzle.'],
        ['white-chocolate-cookie', 'White Chocolate Cookie', 'Cookies', null, 'Thick vanilla cookie with white and dark chocolate.'],
        ['orange-bonbon', 'Orange Bonbon', 'Chocolates', null, 'Hand-painted orange chocolate bonbon with a soft centre.'],
        ['blue-bonbon', 'Blue Bonbon', 'Chocolates', null, 'Hand-painted blue-grey chocolate bonbon with a soft centre.'],
        ['yellow-bonbon', 'Yellow Bonbon', 'Chocolates', null, 'Hand-painted yellow chocolate bonbon with a soft centre.'],
        ['strawberry-bonbon', 'Strawberry Bonbon', 'Chocolates', null, 'Strawberry-shaped red chocolate bonbon with a soft centre.'],
        ['green-bonbon', 'Green Bonbon', 'Chocolates', null, 'Hand-painted green chocolate bonbon with a soft centre.'],
        ['dark-silver-bonbon', 'Dark & Silver Bonbon', 'Chocolates', null, 'Dark chocolate bonbon with a silver shimmer and a nutty centre.'],
        ['chocolate-logs', 'Chocolate Logs', 'Chocolates', null, 'Milk and white chocolate logs with a soft filling.'],
        ['coffee-bean-praline', 'Coffee Bean Praline', 'Chocolates', null, 'Square praline marked with a chocolate coffee bean.'],
        ['pink-marble-bonbon', 'Pink Marble Bonbon', 'Chocolates', null, 'Pink marbled chocolate bonbon with a soft centre.'],
        ['caramel-bonbon', 'Caramel Bonbon', 'Chocolates', null, 'Caramel-coloured chocolate bonbon with a soft centre.'],
        ['gold-swirl-bonbon', 'Gold Swirl Bonbon', 'Chocolates', null, 'Gold-swirled chocolate bonbon with a nutty centre.'],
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
