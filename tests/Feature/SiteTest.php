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
        foreach (trans('koba.menu_page.sections.beverages.items') as $name) {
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
