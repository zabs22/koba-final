@php
    $sections = trans('koba.menu_page.sections');
    $categories = ['cakes' => $sections['cakes'], 'pastries' => $sections['pastries'],
        'drinks' => ['label' => 'Beverages', 'line' => __('koba.menu_page.drinks_line')],
        'chocolates' => $sections['chocolates']];
    // One Beverages tab: the 'beverages' text list is folded into 'drinks' below.
    $categories += collect($sections)->except(['cakes', 'pastries', 'beverages'])->all();
    $requested = request('category', 'cakes') === 'beverages' ? 'drinks' : request('category', 'cakes');
    $selected = array_key_exists($requested, $categories) ? $requested : 'cakes';
    $cakes = trans('koba.cakes');
    $dishImages = config('koba.dish_images');

    // The branches' printed menus (config/branch_menus.php): one row per dish per branch.
    $printedMenus = config('branch_menus');
    $markLabels = \App\Models\MenuItem::MARKS;
    $printedRows = collect($printedMenus['branches'])->flatMap(fn ($menu, $branch) => collect($menu)->flatMap(
        fn ($rows, $category) => collect($rows)->map(fn ($row) => [
            'branch' => $branch, 'category' => $category, 'site' => $printedMenus['categories'][$category]['site'],
            'name' => $row[0], 'marks' => $row[2], 'line' => $row[3], 'slug' => \Illuminate\Support\Str::slug($row[0]),
        ])
    ));
    $placesFor = fn ($rows) => __('koba.menu_page.served_at', ['places' => collect($rows)->pluck('branch')->unique()
        ->map(fn ($key) => trans("koba.locations.branches.$key.short"))->join(', ', ' & ')]);
    $marksFor = fn (string $letters) => collect(str_split($letters))->filter()
        ->map(fn ($letter) => $markLabels[$printedMenus['marks'][$letter]] ?? null)->filter()->unique()->values()->all();
    // A dish listed by several branches is one card, with every café that serves it.
    $printedFor = fn (string $site, string $tab) => $printedRows->where('site', $site)->groupBy('slug')->map(function ($rows) use ($dishImages, $placesFor, $marksFor, $tab) {
        $first = $rows->first();
        return ['name' => $first['name'], 'slug' => $first['slug'], 'image' => $dishImages[$first['slug']] ?? null, 'printed' => true,
            // The small label: the dish's own section, unless it only repeats the tab's name.
            'kind' => $first['category'] === $tab ? null : $first['category'], 'line' => $first['line'] ?? $rows->pluck('line')->filter()->first(),
            'marks' => $marksFor($first['marks']), 'where' => $placesFor($rows)];
    })->values();
    $printedSites = collect($printedMenus['categories'])->pluck('site')->unique()->reject(fn ($site) => $site === 'drinks')->all();
    // The drinks list, grouped as on the printed menu.
    $drinkRows = $printedRows->where('site', 'drinks');
    $drinkGroups = $drinkRows->groupBy('category')->map(fn ($rows) => $rows->groupBy('slug')->map(fn ($same) => $same->first())->values());
@endphp

<x-site.layout page="menu" :title="__('koba.meta.pages.menu')" :description="__('koba.menu_page.lede')" image="almond-croissant">
    @include('site.partials.page-hero', [
        'eyebrow' => __('koba.menu_page.eyebrow'),
        'title' => __('koba.menu_page.title'),
        'lede' => __('koba.menu_page.lede'),
        'slides' => [['almond-croissant', '50% 48%'], ['drink-flat-white', '50% 55%'], ['bomboloni', '50% 48%'], ['croissant', '50% 55%']],
    ])

    <div class="menu-bar" data-menu-bar>
        <div class="wrap menu-bar__inner">
            <nav class="menu-bar__nav" aria-label="{{ __('koba.menu_page.eyebrow') }}">
                <ul class="list-reset">
                    @foreach ($categories as $key => $category)
                        <li><a class="menu-bar__link {{ $selected === $key ? 'is-active' : '' }}"
                            href="{{ route('menu', ['category' => $key]) }}#{{ $key }}"
                            data-menu-category="{{ $key }}" @if ($selected === $key) aria-current="true" @endif>{{ $category['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="menu-search" data-menu-search data-msg-results="{{ __('koba.menu_page.results') }}">
                <label class="sr-only" for="menu-search">{{ __('koba.menu_page.search') }}</label>
                <input id="menu-search" type="search" placeholder="{{ __('koba.menu_page.search') }}" autocomplete="off" data-menu-input>
            </div>
        </div>
    </div>

    <p class="sr-only" role="status" aria-live="polite" data-menu-status></p>
    <div class="menu-catalogue wrap">
        @foreach ($categories as $key => $category)
            @php
                $products = match ($key) {
                    'cakes' => collect($sections['cakes']['items'])->map(function ($name) use ($cakes, $dishImages) {
                        $slug = \Illuminate\Support\Str::slug($name);
                        $cake = $cakes[$slug] ?? ['name' => $name];
                        // The kitchen's newer photograph when there is one; only signature cakes have a Cakes-page entry to link to.
                        $image = $dishImages[$slug] ?? $cake['image'] ?? null;
                        return array_merge($cake, ['slug' => $slug, 'image' => $image, 'href' => isset($cakes[$slug]) ? route('cakes').'#cake-'.$slug : null]);
                    }),
                    'drinks' => (function () use ($sections) {
                        $photos = collect(trans('koba.menu_page.drinks'))->map(fn ($drink) => ['name' => $drink['label'], 'image' => $drink['image'], 'slug' => \Illuminate\Support\Str::slug($drink['label'])]);
                        // Add text-only beverages that aren't already shown (e.g. 'Tea' vs 'Tea, poured to order').
                        $extra = collect($sections['beverages']['items'] ?? [])
                            ->map(fn ($name) => ['name' => $name, 'image' => null, 'slug' => \Illuminate\Support\Str::slug($name)])
                            ->reject(fn ($item) => $photos->contains(fn ($photo) => str_starts_with($photo['slug'], $item['slug'])));
                        return $photos->concat($extra)->values();
                    })(),
                    default => collect($category['items'])->map(function ($name) use ($dishImages) {
                        $slug = \Illuminate\Support\Str::slug($name);
                        return ['name' => $name, 'slug' => $slug, 'image' => $dishImages[$slug] ?? null];
                    })->concat(in_array($key, $printedSites, true) ? $printedFor($key, $category['label']) : []),
                };
            @endphp
            <section class="menu-category" id="{{ $key }}" aria-labelledby="menu-{{ $key }}" data-menu-section @if ($selected !== $key) hidden @endif>
                <header class="menu-category__head">
                    <h2 id="menu-{{ $key }}" class="display display--m">{{ $category['label'] }}</h2>
                    @if ($category['line']) <p class="body-copy">{{ $category['line'] }}</p> @endif
                </header>
                <x-site.menu-products :products="$products" :category="$key" :id-prefix="in_array($key, $printedSites, true) ? $key.'-' : 'dish-'" />
                @if (in_array($key, $printedSites, true))
                    <p class="menu-category__note">{{ __('koba.menu_page.prices_note') }}</p>
                @endif
                @if ($key === 'drinks' && $drinkGroups->isNotEmpty())
                    <div class="menu-drinks">
                        <header class="menu-drinks__head">
                            <h3 class="menu-drinks__title">{{ __('koba.menu_page.drinks_list') }}</h3>
                            <p class="menu-drinks__where">{{ $placesFor($drinkRows) }} · {{ __('koba.menu_page.prices_note') }}</p>
                        </header>
                        <div class="menu-drinks__groups">
                            @foreach ($drinkGroups as $group => $drinks)
                                <section class="menu-drinks__group" aria-label="{{ $group }}">
                                    <h4 class="menu-drinks__group-title">{{ $group }}</h4>
                                    @if ($groupNote = $printedMenus['categories'][$group]['description'] ?? null)<p class="menu-drinks__note">{{ $groupNote }}</p>@endif
                                    <ul class="list-reset">
                                        @foreach ($drinks as $drink)
                                            <li class="menu-drinks__item" id="drink-{{ $drink['slug'] }}" data-menu-item data-name="{{ $drink['name'] }} {{ $group }}">{{ $drink['name'] }}</li>
                                        @endforeach
                                    </ul>
                                </section>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        @endforeach
        <p class="menu-empty" hidden data-menu-empty>{{ __('koba.menu_page.empty') }}</p>
    </div>

    <section class="band is-sand" aria-label="{{ __('koba.menu_page.cake_cta_title') }}">
        <div class="wrap band__inner">
            <p class="display display--m" data-reveal>{{ __('koba.menu_page.cake_cta_title') }}</p>
            <a class="btn" href="{{ route('qr-menu') }}" data-reveal>{{ __('koba.menu_page.cake_cta') }} <x-site.arrow /></a>
        </div>
    </section>
</x-site.layout>
