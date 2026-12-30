<?php

namespace Tests\Feature\DigitalMenu;

use App\Models\MenuCategory;
use App\Models\MenuCategoryBranch;
use App\Models\MenuItem;
use App\Models\MenuItemBranch;
use App\Models\RestaurantSetting;
use App\Services\Demo\DemoState;
use App\Support\DigitalMenu\MenuQrCode;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Dashboard\DashboardTestCase;

/**
 * The QR digital menu: the location picker and branch menus (display only, each
 * branch isolated), the admin screens behind role:super_admin, and the QR codes.
 */
class DigitalMenuTest extends DashboardTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** A real 1×1 PNG (the test machine has no GD, so UploadedFile::fake()->image() is not available). */
    private function png(string $name = 'photo.png'): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'png');
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    /** Serve an item at a branch (and show its category there). */
    private function serve(MenuItem $item, string $branch, ?float $price = null, bool $available = true): MenuItem
    {
        MenuCategoryBranch::firstOrCreate(['category_id' => $item->category_id, 'branch_key' => $branch]);
        MenuItemBranch::create(['item_id' => $item->id, 'branch_key' => $branch, 'price' => $price, 'is_available' => $available]);

        return $item;
    }

    private function setBranchStatus(string $branch, string $status): void
    {
        app(DemoState::class)->put("branch-status:$branch", $status);
    }

    /* ---------- Choosing a location ---------- */

    public function test_location_picker_lists_open_and_paused_branches_but_not_closed_ones(): void
    {
        $this->setBranchStatus('atlas', 'paused');
        $this->setBranchStatus('peacock', 'closed');

        $this->get(route('qr-menu'))
            ->assertOk()
            ->assertSee('Where are you today?')
            ->assertSee('Search by name or area')
            ->assertSee(route('qr-menu.branch', 'kebena'))
            ->assertSee(route('qr-menu.branch', 'atlas'))
            ->assertSee(route('qr-menu.branch', '4-kilo'))
            ->assertDontSee(route('qr-menu.branch', 'peacock'))
            ->assertSee('Bole, Addis Ababa')
            ->assertSee('3 locations');
    }

    public function test_location_picker_handles_no_open_branches(): void
    {
        foreach (['kebena', 'atlas', '4-kilo', 'peacock'] as $key) {
            $this->setBranchStatus($key, 'closed');
        }

        $this->get(route('qr-menu'))->assertOk()->assertSee('No locations are open right now')->assertDontSee('Where are you today?');
    }

    public function test_unknown_or_closed_branch_shows_the_picker_with_a_notice(): void
    {
        $this->setBranchStatus('peacock', 'closed');

        $this->get(route('qr-menu.branch', 'nowhere'))->assertNotFound()->assertSee("That location's menu isn't available right now", false)->assertSee(route('qr-menu.branch', 'kebena'));
        $this->get(route('qr-menu.branch', 'peacock'))->assertNotFound()->assertDontSee(route('qr-menu.branch', 'peacock'));
    }

    /* ---------- One branch's menu ---------- */

    public function test_branch_menu_opens_without_logging_in_and_shows_that_branch(): void
    {
        $drinks = MenuCategory::factory()->create(['name' => 'Hot Drinks', 'sort_order' => 2]);
        $breakfast = MenuCategory::factory()->create(['name' => 'Breakfast', 'sort_order' => 1]);
        $this->serve(MenuItem::factory()->for($drinks, 'category')->create(['name' => 'Macchiato', 'price' => 85]), 'kebena');
        $this->serve(MenuItem::factory()->for($breakfast, 'category')->featured()->create(['name' => 'Firfir', 'price' => 250.5]), 'kebena');

        $this->get(route('qr-menu.branch', 'kebena'))
            ->assertOk()
            ->assertSee('Sanford, Addis Ababa')
            ->assertSee('Change location')
            ->assertSeeInOrder(['Breakfast', 'Hot Drinks'])
            ->assertSee('Macchiato')
            ->assertSee('ETB 85')
            ->assertSee('ETB 250.50')
            ->assertSee('House favourites');
    }

    public function test_each_branch_sees_only_its_own_categories_items_and_prices(): void
    {
        $pizza = MenuCategory::factory()->create(['name' => 'Pizza']);
        $traditional = MenuCategory::factory()->create(['name' => 'Traditional Food']);
        $drinks = MenuCategory::factory()->create(['name' => 'Drinks']);

        $this->serve(MenuItem::factory()->for($pizza, 'category')->create(['name' => 'Margherita']), 'atlas');
        $this->serve(MenuItem::factory()->for($traditional, 'category')->create(['name' => 'Shiro']), 'kebena');
        $juice = MenuItem::factory()->for($drinks, 'category')->create(['name' => 'Mango Juice', 'price' => 120]);
        $this->serve($juice, 'kebena');
        $this->serve($juice, 'atlas', price: 150);

        $this->get(route('qr-menu.branch', 'kebena'))->assertOk()
            ->assertSee('Shiro')->assertSee('Traditional Food')->assertSee('ETB 120')
            ->assertDontSee('Margherita')->assertDontSee('Pizza')->assertDontSee('ETB 150');

        $this->get(route('qr-menu.branch', 'atlas'))->assertOk()
            ->assertSee('Margherita')->assertSee('Pizza')->assertSee('ETB 150')
            ->assertDontSee('Shiro')->assertDontSee('Traditional Food')->assertDontSee('ETB 120');

        // A branch with nothing assigned shows nothing from the others.
        $this->get(route('qr-menu.branch', '4-kilo'))->assertOk()->assertSee('Our menu is being prepared')
            ->assertDontSee('Margherita')->assertDontSee('Shiro')->assertDontSee('Mango Juice');
    }

    public function test_availability_is_per_branch_and_unavailable_items_are_hidden(): void
    {
        $cake = MenuItem::factory()->featured()->create(['name' => 'Chocolate Cake']);
        $this->serve($cake, 'kebena');
        $this->serve($cake, 'atlas', available: false);
        $this->serve(MenuItem::factory()->for($cake->category, 'category')->create(['name' => 'Bread']), 'atlas');

        $this->get(route('qr-menu.branch', 'kebena'))->assertOk()->assertSee('Chocolate Cake')->assertSee('House favourites');
        $this->get(route('qr-menu.branch', 'atlas'))->assertOk()->assertDontSee('Chocolate Cake')->assertDontSee('House favourites')->assertSee('Bread');

        // Switched off everywhere: gone from every branch.
        $cake->update(['is_available' => false]);
        $this->get(route('qr-menu.branch', 'kebena'))->assertOk()->assertDontSee('Chocolate Cake');
    }

    public function test_categories_must_be_active_and_assigned_to_the_branch(): void
    {
        $hidden = MenuCategory::factory()->inactive()->create(['name' => 'Seasonal Specials']);
        $this->serve(MenuItem::factory()->for($hidden, 'category')->create(['name' => 'Secret Tart']), 'kebena');
        $this->serve(MenuItem::factory()->create(['name' => 'Visible Dish']), 'kebena');

        // Item assigned, but its category is not shown at this branch.
        $unassigned = MenuItem::factory()->create(['name' => 'Orphan Dish']);
        MenuItemBranch::create(['item_id' => $unassigned->id, 'branch_key' => 'kebena']);

        $this->get(route('qr-menu.branch', 'kebena'))->assertOk()
            ->assertDontSee('Seasonal Specials')->assertDontSee('Secret Tart')->assertDontSee('Orphan Dish')
            ->assertSee('Visible Dish');
    }

    public function test_qr_menu_pages_have_no_ordering(): void
    {
        $this->serve(MenuItem::factory()->create(), 'kebena');

        foreach ([route('qr-menu'), route('qr-menu.branch', 'kebena')] as $url) {
            $html = strtolower($this->get($url)->getContent());
            foreach (['add to cart', 'order now', 'checkout', 'data-cart', 'data-add-to-cart', 'type="submit"', '<form'] as $forbidden) {
                $this->assertStringNotContainsString($forbidden, $html, "The QR menu must not contain “{$forbidden}”.");
            }
        }
    }

    public function test_restaurant_and_branch_details_appear_on_the_menu(): void
    {
        RestaurantSetting::current()->update(['restaurant_name' => 'KOBA Bole', 'currency' => 'USD']);
        $this->serve(MenuItem::factory()->create(['price' => 4.5]), 'kebena');

        $this->get(route('qr-menu.branch', 'kebena'))->assertOk()
            ->assertSee('KOBA Bole')->assertSee('Sanford')->assertSee('tel:+251941000022', false)->assertSee('USD 4.50')
            ->assertSee('Visit our nearest location')->assertSee('href="'.route('locator').'"', false)
            ->assertDontSee('To order, please ask our team');
    }

    /* ---------- Access ---------- */

    public function test_menu_management_requires_a_super_admin(): void
    {
        $category = MenuCategory::factory()->create();
        $routes = [
            ['get', route('admin.digital-menu.items.index')],
            ['get', route('admin.digital-menu.categories.index')],
            ['get', route('admin.digital-menu.settings')],
            ['get', route('admin.digital-menu.qr')],
            ['get', route('admin.digital-menu.qr.svg')],
            ['get', route('admin.digital-menu.branches.index')],
            ['get', route('admin.digital-menu.branches.edit', 'kebena')],
            ['put', route('admin.digital-menu.branches.update', 'kebena')],
            ['post', route('admin.digital-menu.branches.copy', 'kebena')],
            ['post', route('admin.digital-menu.categories.store')],
            ['delete', route('admin.digital-menu.categories.destroy', $category)],
        ];

        foreach ($routes as [$method, $url]) {
            $this->{$method}($url)->assertRedirect(route('login'));
        }

        foreach ([$this->branchAdmin(), $this->customer()] as $user) {
            foreach ($routes as [$method, $url]) {
                $this->actingAs($user)->{$method}($url)->assertForbidden();
            }
        }

        $this->assertModelExists($category);
    }

    public function test_admin_screens_render(): void
    {
        $item = MenuItem::factory()->create();
        $admin = $this->superAdmin();

        foreach ([
            route('admin.digital-menu.items.index'),
            route('admin.digital-menu.items.create'),
            route('admin.digital-menu.items.edit', $item),
            route('admin.digital-menu.categories.index'),
            route('admin.digital-menu.categories.create'),
            route('admin.digital-menu.categories.edit', $item->category),
            route('admin.digital-menu.settings'),
            route('admin.digital-menu.qr'),
            route('admin.digital-menu.qr.print'),
            route('admin.digital-menu.qr.print', ['branch' => 'atlas']),
            route('admin.digital-menu.branches.index'),
            route('admin.digital-menu.branches.edit', 'kebena'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_empty_admin_lists_show_empty_states(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->get(route('admin.digital-menu.items.index'))->assertOk()->assertSee('No menu items yet');
        $this->actingAs($admin)->get(route('admin.digital-menu.categories.index'))->assertOk()->assertSee('No categories yet');
        // No category yet: adding an item sends the admin to add a category first.
        $this->actingAs($admin)->get(route('admin.digital-menu.items.create'))->assertRedirect(route('admin.digital-menu.categories.create'));
    }

    /* ---------- Categories ---------- */

    public function test_admin_can_create_update_and_delete_a_category_with_an_image(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->post(route('admin.digital-menu.categories.store'), [
            'name' => 'Breakfast', 'description' => 'Served until noon', 'status' => 'active', 'image' => $this->png(),
        ])->assertRedirect(route('admin.digital-menu.categories.index'))->assertSessionHasNoErrors();

        $category = MenuCategory::sole();
        $this->assertSame('Breakfast', $category->name);
        Storage::disk('public')->assertExists($category->image);
        $first = $category->image;

        // Replace the image; the old file is removed.
        $this->actingAs($admin)->put(route('admin.digital-menu.categories.update', $category), [
            'name' => 'All-day Breakfast', 'status' => 'inactive', 'image' => $this->png('new.png'),
        ])->assertSessionHasNoErrors();
        $category->refresh();
        $this->assertSame(['All-day Breakfast', 'inactive'], [$category->name, $category->status]);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($category->image);

        // Remove the image.
        $this->actingAs($admin)->put(route('admin.digital-menu.categories.update', $category), [
            'name' => 'All-day Breakfast', 'status' => 'active', 'remove_image' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertNull($category->refresh()->image);

        $this->actingAs($admin)->delete(route('admin.digital-menu.categories.destroy', $category))->assertRedirect();
        $this->assertModelMissing($category);
    }

    public function test_category_validation(): void
    {
        $this->actingAs($this->superAdmin())
            ->from(route('admin.digital-menu.categories.create'))
            ->post(route('admin.digital-menu.categories.store'), ['name' => '', 'status' => 'archived', 'image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')])
            ->assertRedirect(route('admin.digital-menu.categories.create'))
            ->assertSessionHasErrors(['name', 'status', 'image']);

        $this->assertDatabaseCount('menu_categories', 0);
    }

    public function test_a_category_with_items_cannot_be_deleted(): void
    {
        $item = MenuItem::factory()->create();

        $this->actingAs($this->superAdmin())->delete(route('admin.digital-menu.categories.destroy', $item->category))
            ->assertRedirect()->assertSessionHas('error');

        $this->assertModelExists($item->category);
    }

    public function test_admin_can_reorder_and_toggle_categories(): void
    {
        $admin = $this->superAdmin();
        $a = MenuCategory::factory()->create(['name' => 'A', 'sort_order' => 1]);
        $b = MenuCategory::factory()->create(['name' => 'B', 'sort_order' => 2]);
        $c = MenuCategory::factory()->create(['name' => 'C', 'sort_order' => 3]);

        $this->actingAs($admin)->patch(route('admin.digital-menu.categories.move', $c), ['direction' => 'up'])->assertRedirect();
        $this->assertSame(['A', 'C', 'B'], MenuCategory::ordered()->pluck('name')->all());

        $this->actingAs($admin)->patch(route('admin.digital-menu.categories.move', $a), ['direction' => 'up'])->assertRedirect(); // already first
        $this->actingAs($admin)->patch(route('admin.digital-menu.categories.move', $a), ['direction' => 'down'])->assertRedirect();
        $this->assertSame(['C', 'A', 'B'], MenuCategory::ordered()->pluck('name')->all());

        $this->actingAs($admin)->patch(route('admin.digital-menu.categories.toggle', $b))->assertRedirect();
        $this->assertSame('inactive', $b->refresh()->status);

        // New categories go to the end.
        $this->actingAs($admin)->post(route('admin.digital-menu.categories.store'), ['name' => 'D', 'status' => 'active']);
        $this->assertSame('D', MenuCategory::ordered()->get()->last()->name);
    }

    /* ---------- Items ---------- */

    public function test_admin_can_create_update_toggle_and_delete_an_item(): void
    {
        $admin = $this->superAdmin();
        $category = MenuCategory::factory()->create();
        $other = MenuCategory::factory()->create();

        $this->actingAs($admin)->post(route('admin.digital-menu.items.store'), [
            'name' => 'Shiro', 'category_id' => $category->id, 'description' => 'Chickpea stew', 'price' => '180.50',
            'is_available' => '1', 'is_featured' => '1', 'image' => $this->png(),
        ])->assertRedirect(route('admin.digital-menu.items.index'))->assertSessionHasNoErrors();

        $item = MenuItem::sole();
        $this->assertSame(['Shiro', '180.50', true, true], [$item->name, $item->price, $item->is_available, $item->is_featured]);
        Storage::disk('public')->assertExists($item->image);
        $photo = $item->image;

        // Unticked boxes are not sent: the item becomes unavailable and unfeatured. Moved to another category, photo replaced.
        $this->actingAs($admin)->put(route('admin.digital-menu.items.update', $item), [
            'name' => 'Shiro Tegabino', 'category_id' => $other->id, 'price' => '200', 'image' => $this->png('b.png'),
        ])->assertSessionHasNoErrors();
        $item->refresh();
        $this->assertSame(['Shiro Tegabino', $other->id, '200.00', false, false], [$item->name, $item->category_id, $item->price, $item->is_available, $item->is_featured]);
        Storage::disk('public')->assertMissing($photo);

        $this->actingAs($admin)->patch(route('admin.digital-menu.items.toggle', $item), ['field' => 'is_available'])->assertRedirect();
        $this->assertTrue($item->refresh()->is_available);
        $this->actingAs($admin)->patch(route('admin.digital-menu.items.toggle', $item), ['field' => 'is_featured'])->assertRedirect();
        $this->assertTrue($item->refresh()->is_featured);
        $this->actingAs($admin)->patch(route('admin.digital-menu.items.toggle', $item), ['field' => 'price'])->assertSessionHasErrors('field');

        $photo = $item->image;
        $this->actingAs($admin)->delete(route('admin.digital-menu.items.destroy', $item))->assertRedirect(route('admin.digital-menu.items.index'));
        $this->assertModelMissing($item);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_item_validation(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->post(route('admin.digital-menu.items.store'), ['name' => '', 'category_id' => 999, 'price' => '-5', 'image' => UploadedFile::fake()->create('big.png', 6000, 'image/png')])
            ->assertSessionHasErrors(['name', 'category_id', 'price', 'image']);

        $this->actingAs($admin)
            ->post(route('admin.digital-menu.items.store'), ['name' => 'Tea', 'category_id' => MenuCategory::factory()->create()->id, 'price' => '12.345'])
            ->assertSessionHasErrors('price');

        $this->assertDatabaseCount('menu_items', 0);
    }

    public function test_item_list_filters(): void
    {
        $drinks = MenuCategory::factory()->create(['name' => 'Drinks']);
        MenuItem::factory()->for($drinks, 'category')->create(['name' => 'Espresso']);
        MenuItem::factory()->unavailable()->create(['name' => 'Lasagna']);

        $admin = $this->superAdmin();
        $this->actingAs($admin)->get(route('admin.digital-menu.items.index', ['q' => 'espr']))->assertSee('Espresso')->assertDontSee('Lasagna');
        $this->actingAs($admin)->get(route('admin.digital-menu.items.index', ['show' => 'unavailable']))->assertSee('Lasagna')->assertDontSee('Espresso');
        $this->actingAs($admin)->get(route('admin.digital-menu.items.index', ['category' => $drinks->id]))->assertSee('Espresso')->assertDontSee('Lasagna');
    }

    /* ---------- Settings ---------- */

    public function test_admin_can_update_restaurant_settings_with_logo_and_banner(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->put(route('admin.digital-menu.settings.update'), [
            'restaurant_name' => 'KOBA Kazanchis', 'description' => 'Fresh every day', 'address' => 'Kazanchis', 'phone' => '+251 (0) 11-555 1234',
            'email' => 'hello@example.com', 'currency' => 'ETB', 'logo' => $this->png('logo.png'), 'banner_image' => $this->png('banner.png'),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $settings = RestaurantSetting::current();
        $this->assertSame('KOBA Kazanchis', $settings->restaurant_name);
        Storage::disk('public')->assertExists([$settings->logo, $settings->banner_image]);

        $this->actingAs($admin)->put(route('admin.digital-menu.settings.update'), [
            'restaurant_name' => 'KOBA Kazanchis', 'currency' => 'ETB', 'remove_logo' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertNull(RestaurantSetting::current()->logo);
        $this->assertNotNull(RestaurantSetting::current()->banner_image);

        $this->actingAs($admin)->put(route('admin.digital-menu.settings.update'), ['restaurant_name' => '', 'currency' => 'XYZ', 'phone' => 'call me', 'email' => 'nope'])
            ->assertSessionHasErrors(['restaurant_name', 'currency', 'phone', 'email']);
        $this->assertDatabaseCount('restaurant_settings', 1);
    }

    /* ---------- QR code ---------- */

    public function test_qr_code_points_at_the_permanent_menu_url(): void
    {
        $admin = $this->superAdmin();
        $url = route('qr-menu');

        $this->actingAs($admin)->get(route('admin.digital-menu.qr'))->assertOk()->assertSee($url)->assertSee('<svg', false)->assertSee('PNG');

        $svg = $this->actingAs($admin)->get(route('admin.digital-menu.qr.svg'))
            ->assertOk()->assertHeader('Content-Type', 'image/svg+xml')
            ->assertHeader('Content-Disposition', 'attachment; filename="koba-patisserie-bakery-menu-qr.svg"');
        $this->assertStringStartsWith('<?xml', $svg->getContent());

        $this->actingAs($admin)->get(route('admin.digital-menu.qr.print'))->assertOk()->assertSee('Scan to view')->assertSee($url);

        // Every branch has its own code, pointing at its own menu.
        $branch = route('qr-menu.branch', 'atlas');
        $this->actingAs($admin)->get(route('admin.digital-menu.qr'))->assertSee($branch)->assertSee(route('qr-menu.branch', 'peacock'));
        $this->actingAs($admin)->get(route('admin.digital-menu.qr.svg', ['branch' => 'atlas']))
            ->assertOk()->assertHeader('Content-Disposition', 'attachment; filename="koba-patisserie-bakery-atlas-menu-qr.svg"');
        $this->actingAs($admin)->get(route('admin.digital-menu.qr.print', ['branch' => 'atlas']))->assertOk()->assertSee($branch)->assertSee('Atlas');
        $this->actingAs($admin)->get(route('admin.digital-menu.qr.svg', ['branch' => 'nowhere']))->assertNotFound();
        $this->assertNotSame(MenuQrCode::svgDocument(), MenuQrCode::svgDocument($branch));

        // The code is the same before and after the menu changes.
        $before = MenuQrCode::svgDocument();
        MenuItem::factory()->count(3)->create();
        MenuCategory::query()->update(['name' => 'Renamed']);
        $this->assertSame($before, MenuQrCode::svgDocument());
    }

    /* ---------- Branch menus (admin) ---------- */

    public function test_admin_sets_a_branch_menu_with_its_own_prices_and_availability(): void
    {
        $admin = $this->superAdmin();
        $breakfast = MenuCategory::factory()->create(['name' => 'Breakfast']);
        $desserts = MenuCategory::factory()->create(['name' => 'Desserts']);
        $eggs = MenuItem::factory()->for($breakfast, 'category')->create(['name' => 'Eggs', 'price' => 200]);
        $toast = MenuItem::factory()->for($breakfast, 'category')->create(['name' => 'Toast', 'price' => 90]);
        $tart = MenuItem::factory()->for($desserts, 'category')->create(['name' => 'Tart', 'price' => 160]);
        $this->serve($tart, 'kebena');

        $this->actingAs($admin)->get(route('admin.digital-menu.branches.edit', 'kebena'))->assertOk()->assertSee('Sanford menu')->assertSee('Eggs')->assertSee('Usual price ETB 200');

        $this->actingAs($admin)->put(route('admin.digital-menu.branches.update', 'kebena'), [
            'categories' => [$breakfast->id],
            'items' => [
                $eggs->id => ['on' => '1', 'price' => '230', 'available' => '1'],
                $toast->id => ['on' => '1', 'price' => '', 'available' => '0'],
                $tart->id => ['on' => '0', 'price' => '', 'available' => '0'],
            ],
        ])->assertRedirect(route('admin.digital-menu.branches.edit', 'kebena'))->assertSessionHasNoErrors();

        $this->assertSame([$breakfast->id], MenuCategoryBranch::where('branch_key', 'kebena')->pluck('category_id')->all());
        $this->assertSame('230.00', MenuItemBranch::where(['branch_key' => 'kebena', 'item_id' => $eggs->id])->value('price'));
        $toastLink = MenuItemBranch::where(['branch_key' => 'kebena', 'item_id' => $toast->id])->sole();
        $this->assertSame([null, false], [$toastLink->price, $toastLink->is_available]);
        $this->assertFalse(MenuItemBranch::where(['branch_key' => 'kebena', 'item_id' => $tart->id])->exists());

        $this->get(route('qr-menu.branch', 'kebena'))->assertSee('Eggs')->assertSee('ETB 230')->assertDontSee('Toast')->assertDontSee('Tart');
        // Other branches are untouched.
        $this->assertSame(0, MenuItemBranch::where('branch_key', '!=', 'kebena')->count());

        $this->actingAs($admin)->put(route('admin.digital-menu.branches.update', 'kebena'), [
            'items' => [$eggs->id => ['on' => '1', 'price' => '-1']],
        ])->assertSessionHasErrors('items.'.$eggs->id.'.price');

        $this->actingAs($admin)->get(route('admin.digital-menu.branches.edit', 'nowhere'))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.digital-menu.branches.index'))->assertOk()->assertSee('Sanford')->assertSee('Peacock');
    }

    public function test_admin_can_copy_one_branch_menu_to_another(): void
    {
        $admin = $this->superAdmin();
        $item = $this->serve(MenuItem::factory()->create(['name' => 'Shiro']), 'kebena', price: 175, available: false);
        $this->serve(MenuItem::factory()->create(['name' => 'Old Dish']), 'atlas');

        $this->actingAs($admin)->post(route('admin.digital-menu.branches.copy', 'atlas'), ['from' => 'kebena'])
            ->assertRedirect(route('admin.digital-menu.branches.edit', 'atlas'))->assertSessionHasNoErrors();

        $copied = MenuItemBranch::where('branch_key', 'atlas')->sole();
        $this->assertSame([$item->id, '175.00', false], [$copied->item_id, $copied->price, $copied->is_available]);
        $this->assertSame([$item->category_id], MenuCategoryBranch::where('branch_key', 'atlas')->pluck('category_id')->all());

        $this->actingAs($admin)->post(route('admin.digital-menu.branches.copy', 'atlas'), ['from' => 'atlas'])->assertSessionHasErrors('from');
    }

    public function test_picker_offers_the_nearest_location(): void
    {
        $this->get('/qr-menu')->assertOk()
            ->assertSee('data-qm-nearby', false)
            ->assertSee('data-url="'.route('locator.nearest').'"', false)
            ->assertSee('name="csrf-token"', false)
            ->assertSee('data-key="kebena"', false)
            ->assertSee('data-lat="9.0377" data-lng="38.7739"', false);
    }

    public function test_a_cafe_chosen_in_the_locator_opens_its_menu(): void
    {
        $this->get(route('qr-menu', ['branch' => 'atlas']))->assertRedirect(route('qr-menu.branch', 'atlas'));
        $this->get(route('qr-menu', ['branch' => 'nowhere']))->assertOk()->assertSee('Where are you today?');

        $this->get('/qr-menu')->assertOk()
            ->assertDontSee('href="'.url('/order-a-cake'), false)
            ->assertDontSee('href="'.route('login').'"', false);
    }

    public function test_site_ordering_buttons_open_the_qr_menu(): void
    {
        $qr = 'href="'.route('qr-menu').'"';

        // Header "Order a Cake", the cart's checkout and the menu's product buttons.
        $menu = $this->get('/menu')->assertOk()
            ->assertSee('class="btn header__cta" '.$qr, false)
            ->assertSee('class="btn btn--sand cart__checkout" '.$qr, false)
            ->assertSee('View on our menu')
            ->assertDontSee('data-cart-add', false)
            ->assertDontSee('class="btn header__cta" href="'.route('order').'"', false);

        // Sign in is hidden for now.
        $menu->assertDontSee('class="header__account"', false)->assertDontSee('href="'.route('login').'"', false);

        // The homepage leads to the menus through the QR menu's location picker (in place of "A taste of KOBA").
        $this->get('/')->assertOk()->assertDontSee('data-cart-add', false)
            ->assertSee('Where are you today?')
            ->assertSee('href="'.route('qr-menu.branch', 'atlas').'"', false);
    }

    public function test_item_and_category_forms_assign_branches(): void
    {
        $admin = $this->superAdmin();

        // Ticked branches only.
        $this->actingAs($admin)->post(route('admin.digital-menu.categories.store'), [
            'name' => 'Pasta', 'status' => 'active', 'branches_sent' => '1', 'branches' => ['atlas', '4-kilo'],
        ])->assertSessionHasNoErrors();
        $category = MenuCategory::sole();
        $this->assertEqualsCanonicalizing(['atlas', '4-kilo'], $category->branchLinks()->pluck('branch_key')->all());

        $this->actingAs($admin)->post(route('admin.digital-menu.items.store'), [
            'name' => 'Carbonara', 'category_id' => $category->id, 'price' => '320', 'is_available' => '1', 'branches_sent' => '1', 'branches' => ['atlas'],
        ])->assertSessionHasNoErrors();
        $item = MenuItem::sole();
        $this->assertSame(['atlas'], $item->branchLinks()->pluck('branch_key')->all());

        // Editing keeps a branch's own price, adds the newly ticked branch and removes the unticked one.
        $item->branchLinks()->update(['price' => 340]);
        $this->actingAs($admin)->put(route('admin.digital-menu.items.update', $item), [
            'name' => 'Carbonara', 'category_id' => $category->id, 'price' => '320', 'is_available' => '1', 'branches_sent' => '1', 'branches' => ['atlas', '4-kilo'],
        ])->assertSessionHasNoErrors();
        $this->assertSame('340.00', $item->branchLinks()->where('branch_key', 'atlas')->value('price'));
        $this->assertTrue($item->branchLinks()->where('branch_key', '4-kilo')->exists());

        $this->actingAs($admin)->put(route('admin.digital-menu.items.update', $item), [
            'name' => 'Carbonara', 'category_id' => $category->id, 'price' => '320', 'branches_sent' => '1', 'branches' => ['4-kilo'],
        ])->assertSessionHasNoErrors();
        $this->assertSame(['4-kilo'], $item->branchLinks()->pluck('branch_key')->all());

        // Without the branch checkboxes, a new item goes to every branch.
        $this->actingAs($admin)->post(route('admin.digital-menu.items.store'), ['name' => 'Penne', 'category_id' => $category->id, 'price' => '280']);
        $this->assertSame(4, MenuItem::where('name', 'Penne')->sole()->branchLinks()->count());

        // Only real branches.
        $this->actingAs($admin)->post(route('admin.digital-menu.items.store'), [
            'name' => 'Fake', 'category_id' => $category->id, 'price' => '1', 'branches_sent' => '1', 'branches' => ['atlantis'],
        ])->assertSessionHasErrors('branches.0');
        $this->assertFalse(MenuItem::where('name', 'Fake')->exists());

        // Deleting an item removes its branch rows.
        $item->delete();
        $this->assertFalse(MenuItemBranch::where('item_id', $item->id)->exists());
    }

    public function test_photo_seeder_puts_every_photo_on_every_branch_menu(): void
    {
        $this->seed(\Database\Seeders\DigitalMenuPhotoSeeder::class);
        $this->seed(\Database\Seeders\DigitalMenuPhotoSeeder::class); // safe to run again

        $this->assertSame(88, MenuItem::count());
        $this->assertSame(6, MenuCategory::count());
        $this->assertSame(88 * 4, MenuItemBranch::count());
        Storage::disk('public')->assertExists('digital-menu/items/photo-black-forest.webp');

        foreach (['kebena', 'atlas', '4-kilo', 'peacock'] as $branch) {
            $this->get(route('qr-menu.branch', $branch))->assertOk()
                ->assertSee('Cakes &amp; Slices', false)->assertSee('Black Forest')->assertSee('Honey Bread')
                ->assertSee('storage/digital-menu/items/photo-red-velvet.webp', false)
                // Sample prices and descriptions, ready for the team to adjust.
                ->assertSee('ETB 320')->assertSee('Chocolate sponge layered with cream and cherries')
                // The second batch has no price yet, so those dishes ask for it.
                ->assertSee('Pecan Tart')->assertSee('Ask for the price');
        }

        // An admin's own price or text is never overwritten; only empty ones are filled.
        $item = MenuItem::firstWhere('name', 'Black Forest');
        $item->update(['price' => 410, 'description' => 'Our own words.']);
        MenuItem::firstWhere('name', 'Red Velvet')->update(['price' => null]);
        $this->seed(\Database\Seeders\DigitalMenuPhotoSeeder::class);
        $this->assertSame(['410.00', 'Our own words.'], [$item->fresh()->price, $item->fresh()->description]);
        $this->assertSame('290.00', MenuItem::firstWhere('name', 'Red Velvet')->price);
    }

    public function test_an_item_can_be_saved_without_a_price(): void
    {
        $admin = $this->superAdmin();
        $category = MenuCategory::create(['name' => 'Cakes']);
        \App\Support\DigitalMenu\BranchMenu::syncCategory($category, ['atlas', 'kebena']);

        $this->actingAs($admin)->post(route('admin.digital-menu.items.store'), [
            'category_id' => $category->id, 'name' => 'Russian Cake', 'price' => '', 'is_available' => '1',
        ])->assertSessionHasNoErrors();

        $item = MenuItem::firstWhere('name', 'Russian Cake');
        $this->assertNull($item->price);
        $this->actingAs($admin)->get(route('admin.digital-menu.items.index'))->assertOk()->assertSee('No price yet');

        // A branch price still wins.
        MenuItemBranch::where('item_id', $item->id)->where('branch_key', 'atlas')->update(['price' => 320]);
        $this->get(route('qr-menu.branch', 'atlas'))->assertSee('ETB 320');
        $this->get(route('qr-menu.branch', 'kebena'))->assertSee('Ask for the price');
    }

    public function test_branch_menu_seeder_serves_each_dish_at_its_own_branch(): void
    {
        // Earlier sample data: Cappuccino in Hot Drinks at every branch.
        $this->seed(\Database\Seeders\DigitalMenuPhotoSeeder::class);
        $hot = MenuCategory::create(['name' => 'Hot Drinks', 'sort_order' => 2]);
        $cappuccino = MenuItem::factory()->for($hot, 'category')->create(['name' => 'Cappuccino', 'price' => 95]);
        foreach (['kebena', 'atlas', '4-kilo', 'peacock'] as $branch) {
            $this->serve($cappuccino, $branch);
        }

        $this->seed(\Database\Seeders\BranchMenuSeeder::class);
        $count = [MenuItem::count(), MenuCategory::count(), MenuItemBranch::count()];
        $this->seed(\Database\Seeders\BranchMenuSeeder::class);
        $this->assertSame($count, [MenuItem::count(), MenuCategory::count(), MenuItemBranch::count()], 'Running it again adds nothing.');

        // No duplicates: the existing Cappuccino gets Atlas's price; its usual price stays.
        $this->assertSame(1, MenuItem::where('name', 'Cappuccino')->count());
        $this->assertSame('95.00', $cappuccino->fresh()->price);
        $this->assertSame('320.00', MenuItemBranch::where(['item_id' => $cappuccino->id, 'branch_key' => 'atlas'])->value('price'));
        // A dish both branches list is one item, priced at each.
        $ful = MenuItem::where('name', 'Ful Medames')->sole();
        $this->assertEqualsCanonicalizing(['atlas', 'peacock'], $ful->branchLinks()->pluck('branch_key')->all());
        // The sample cakes move after the food; the dietary marks are kept.
        $this->assertSame(['Breakfast', 'Starters & Sides'], MenuCategory::ordered()->limit(2)->pluck('name')->all());
        $this->assertSame(['fasting', 'vegetarian'], MenuItem::firstWhere('name', 'Avocado Toast')->dietary);

        $this->get(route('qr-menu.branch', 'atlas'))->assertOk()
            ->assertSee('Eggs Benedict')->assertSee('ETB 850')->assertSee('Iced Caramel Latte')->assertSee('Grilled Salmon with Pineapple Sauce')
            ->assertSee('Served daily from 7:00 am to 11:30 am.')->assertSee('class="qm-mark qm-mark--seafood"', false)
            ->assertSee('include 15% VAT and a 10% service charge')->assertDontSee('Oatmeal');
        $this->get(route('qr-menu.branch', 'peacock'))->assertOk()
            ->assertSee('Oatmeal')->assertSee('ETB 900')->assertSee('Lunch')->assertDontSee('Eggs Benedict')->assertDontSee('Iced Caramel Latte');
        // Branches without a printed menu are untouched.
        foreach (['kebena', '4-kilo'] as $branch) {
            $this->get(route('qr-menu.branch', $branch))->assertOk()->assertSee('Black Forest')->assertDontSee('Eggs Benedict')->assertDontSee('Oatmeal');
        }

        // The admin's own branch price, and a dish taken off a branch, survive another run.
        MenuItemBranch::where(['item_id' => $ful->id, 'branch_key' => 'atlas'])->update(['price' => 900]);
        $benedict = MenuItem::firstWhere('name', 'Eggs Benedict');
        MenuItemBranch::where(['item_id' => $benedict->id, 'branch_key' => 'atlas'])->update(['is_available' => false]);
        $this->seed(\Database\Seeders\BranchMenuSeeder::class);
        $this->assertSame('900.00', MenuItemBranch::where(['item_id' => $ful->id, 'branch_key' => 'atlas'])->value('price'));
        $this->assertFalse(MenuItemBranch::where(['item_id' => $benedict->id, 'branch_key' => 'atlas'])->value('is_available'));
    }

    public function test_admin_sets_an_items_dietary_marks(): void
    {
        $admin = $this->superAdmin();
        $category = MenuCategory::create(['name' => 'Salads']);
        \App\Support\DigitalMenu\BranchMenu::syncCategory($category, ['atlas']);

        $this->actingAs($admin)->get(route('admin.digital-menu.items.create'))->assertOk()->assertSee('Dietary marks');
        $this->actingAs($admin)->post(route('admin.digital-menu.items.store'), [
            'category_id' => $category->id, 'name' => 'Greek Salad', 'price' => '1200', 'is_available' => '1',
            'dietary' => ['vegetarian', 'dairy'],
        ])->assertSessionHasNoErrors();
        $item = MenuItem::firstWhere('name', 'Greek Salad');
        $this->assertSame(['dairy', 'vegetarian'], $item->dietary);
        $this->get(route('qr-menu.branch', 'atlas'))->assertSee('Dietary: Dairy, Vegetarian');

        $this->actingAs($admin)->post(route('admin.digital-menu.items.store'), [
            'category_id' => $category->id, 'name' => 'Odd Salad', 'dietary' => ['spicy'],
        ])->assertSessionHasErrors('dietary.0');
    }
}
