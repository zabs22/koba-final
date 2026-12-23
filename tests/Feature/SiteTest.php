<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function pages(): array
    {
        return [
            'home' => ['/'],
            'our story' => ['/our-story'],
            'menu' => ['/menu'],
            'cakes' => ['/cakes'],
            'experience' => ['/experience'],
            'locations' => ['/locations'],
            'contact' => ['/contact'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_pages_render(string $uri): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee('<h1', false)
            ->assertSee('application/ld+json', false);
    }

    public function test_home_has_brief_seo_metadata(): void
    {
        $this->get('/')
            ->assertSee('<title>KOBA Patisserie &amp; Bakery | Addis Ababa</title>', false)
            ->assertSee('property="og:image"', false);
    }

    public function test_menu_keeps_existing_products_and_cake_links(): void
    {
        $response = $this->get('/menu')->assertOk()
            ->assertSee('>Beverages</a>', false)
            ->assertDontSee('Bevarges')
            ->assertDontSee('Pasteries')
            ->assertSee('id="cakes" aria-labelledby="menu-cakes" data-menu-section >', false)
            ->assertSee('id="pastries" aria-labelledby="menu-pastries" data-menu-section  hidden', false)
            ->assertSee('id="chocolates" aria-labelledby="menu-chocolates" data-menu-section  hidden', false)
            ->assertDontSee('class="menu-product__vegan"', false);

        foreach (trans('koba.cakes') as $slug => $cake) {
            $response->assertSee(route('cakes').'#cake-'.$slug, false);
        }

        // Beverages are merged into the photo drinks list, so duplicates like "Tea" appear once by name.
        foreach (trans('koba.menu_page.sections.beverages')['items'] as $name) {
            $response->assertSee(e($name), false);
        }

        foreach (collect(trans('koba.menu_page.sections'))->except('beverages') as $section) {
            foreach ($section['items'] as $name) {
                $response->assertSee('id="dish-'.\Illuminate\Support\Str::slug($name).'"', false);
            }
        }
    }

    public function test_menu_category_links_work_without_javascript(): void
    {
        $this->get('/menu?category=pastries')->assertOk()
            ->assertSee('id="pastries" aria-labelledby="menu-pastries" data-menu-section >', false)
            ->assertSee('id="cakes" aria-labelledby="menu-cakes" data-menu-section  hidden', false);
        $this->get('/menu?category=unknown')->assertOk()
            ->assertSee('id="cakes" aria-labelledby="menu-cakes" data-menu-section >', false);
    }

    public function test_home_plays_the_kitchen_films(): void
    {
        $this->get('/')->assertOk()
            // Hero: the first film, with its poster and a pause button; the cake slider is gone.
            ->assertSee('videos/web/koba-hero-1.mp4', false)
            ->assertSee('videos/web/koba-hero-1-poster.webp', false)
            ->assertSee('data-video-toggle aria-controls="hero-film"', false)
            ->assertDontSee('data-hero-slider', false)
            // Further down: the second film, loaded only when it nears the screen.
            ->assertSee('videos/web/koba-hero-2.mp4', false)
            ->assertSee('data-video data-video-lazy', false)
            ->assertSee(trans('koba.film.eyebrow'));

        foreach (['koba-hero-1.mp4', 'koba-hero-1-wide.mp4', 'koba-hero-1-poster.webp', 'koba-hero-1-wide-poster.webp', 'koba-hero-2.mp4', 'koba-hero-2-wide.mp4', 'koba-hero-2-poster.webp', 'koba-hero-2-wide-poster.webp'] as $file) {
            $this->assertFileExists(public_path("videos/web/$file"));
        }
    }

    public function test_reviews_moved_from_home_to_the_experience_page(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('id="experience-title"', false)
            ->assertDontSee('id="voices-title"', false);

        $this->get('/experience')->assertOk()
            ->assertSeeInOrder(['id="xp-cater-title"', 'id="voices-title"', 'id="final-cta-title"'], false);
    }

    public function test_branch_names_read_sanford_and_ics(): void
    {
        $this->get('/locations')->assertOk()
            ->assertSee('Sanford')->assertSee('ICS')
            ->assertDontSee('Bisrate Gebriel');
    }

    public function test_menu_lists_the_branches_printed_menus(): void
    {
        $this->get('/menu?category=breakfast')->assertOk()
            ->assertSee('>Starters &amp; Salads</a>', false)->assertSee('>Main Dishes</a>', false)
            ->assertSee('id="breakfast-eggs-benedict"', false)->assertSee('Pasteurized poached eggs')
            // One card for a dish both cafés serve.
            ->assertSee('id="breakfast-ful-medames"', false)->assertSee('At Atlas &amp; Peacock', false)
            ->assertSee('id="sandwiches-cheese-steak-sandwich"', false)->assertSee('id="dishes-beef-bulgogi"', false)
            ->assertSee('class="menu-mark menu-mark--seafood"', false)
            ->assertSee('id="drink-iced-caramel-latte"', false)->assertSee('The full drinks list')
            ->assertDontSee('Fish Cakes');
    }

    public function test_menu_shows_the_new_photographs(): void
    {
        $menu = $this->get('/menu')->assertOk();
        foreach (config('koba.dish_images') as $slug => $image) {
            if (! str_starts_with($image, 'menu-')) {
                continue;
            }
            $this->assertFileExists(public_path("images/koba/$image-960.webp"));
            $menu->assertSee("images/koba/$image-480.webp", false);
        }
        // New cakes without a Cakes-page entry don't link to one.
        $menu->assertSee('Black Forest')->assertDontSee('#cake-black-forest', false);
    }

    public function test_sitemap_lists_public_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('qr-menu'), false)
            ->assertDontSee('order-a-cake');
    }

    public function test_the_retired_cake_order_form_opens_the_qr_menu(): void
    {
        $this->get('/order-a-cake')->assertRedirect(route('qr-menu'));
        $this->get('/order-a-cake?branch=atlas')->assertRedirect(route('qr-menu'));
    }

    public function test_public_pages_link_to_neither_the_cake_order_form_nor_sign_in(): void
    {
        foreach (['/', '/our-story', '/menu', '/cakes', '/experience', '/locations', '/contact', '/find-a-cafe'] as $uri) {
            $this->get($uri)->assertOk()
                ->assertDontSee('href="'.url('/order-a-cake'), false)
                ->assertDontSee('href="'.route('login').'"', false);
        }
    }

    public function test_cake_order_validates(): void
    {
        $this->postJson('/order-a-cake', [
            'phone' => '12',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'items', 'branch'])
            ->assertJsonPath('errors.name.0', 'Your name is required.');
    }

    public function test_custom_cake_requires_instructions(): void
    {
        $this->postJson('/order-a-cake', $this->order(['items' => [['slug' => 'custom', 'name' => 'Something else', 'qty' => 1, 'size' => 'advise']]]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['notes']);
    }

    public function test_cakes_in_an_order_need_a_size(): void
    {
        $this->postJson('/order-a-cake', $this->order(['items' => [['slug' => 'trio', 'name' => 'Trio', 'qty' => 1]]]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['items.0.size']);
    }

    public function test_cake_order_is_accepted(): void
    {
        $this->postJson('/order-a-cake', $this->order())
            ->assertOk()
            ->assertJson(['ok' => true]);
    }

    public function test_cake_order_works_without_javascript(): void
    {
        $response = $this->from('/order-a-cake')
            ->post('/order-a-cake', $this->order())
            ->assertSessionHas('status');

        // Straight to the confirmation page with the pickup code (signed link).
        $this->assertStringContainsString('/order-confirmed/ORD-', $response->headers->get('Location'));
        $this->get($response->headers->get('Location'))->assertOk()->assertSee('Order confirmed');
    }

    public function test_contact_message_is_accepted(): void
    {
        $this->postJson('/contact', [
            'name' => 'Abel',
            'email' => 'abel@example.com',
            'topic' => 'events',
            'message' => 'We would like to host a small gathering.',
        ])->assertOk();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function order(array $overrides = []): array
    {
        return [
            'name' => 'Abel',
            'phone' => '+251 911 000 000',
            'items' => [
                ['slug' => 'trio', 'name' => 'Trio', 'qty' => 1, 'size' => 'large'],
                ['slug' => 'koba-croissant', 'name' => 'KOBA Croissant', 'qty' => 4],
            ],
            'branch' => '4-kilo',
            ...$overrides,
        ];
    }
}
