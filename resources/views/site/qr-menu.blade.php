{{--
    QR digital menu, one branch (route: qr-menu.branch). Everything here is that
    branch's: its categories, items and prices (App\Support\DigitalMenu\BranchMenu).
    Display only. There is deliberately no cart, no "order" button and no checkout here.
    Behaviour: resources/js/qr-menu.js · Styles: resources/css/qr-menu.css
--}}
@php
    $name = $settings->restaurant_name;
    $banner = $settings->bannerUrl() ?? $branch['photo'] ?? asset('images/koba/almond-croissant-1600.webp');
    $phone = $branch['phone'] ?: $settings->phone;
    $items = $categories->flatMap->items;
    // What the item dialog needs, keyed by id (read by qr-menu.js).
    $details = $items->mapWithKeys(fn ($item) => [$item->id => [
        'name' => $item->name,
        'description' => $item->description,
        'price' => $settings->formatPrice($item->displayPrice()),
        'image' => $item->imageUrl(),
        'featured' => $item->is_featured,
        'ask' => $item->displayPrice() === null,
        'dietary' => $item->dietaryLabels(),
        'category' => $categories->firstWhere('id', $item->category_id)?->name,
    ]]);
    $description = $settings->description ?: 'Browse our menu and prices. When you are ready, our team will take your order at the table.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Menu · {{ $name }} · {{ $branch['short'] }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($description, 155) }}">
    <meta name="theme-color" content="#062e22">
    <link rel="canonical" href="{{ $branch['url'] }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Menu · {{ $name }} · {{ $branch['short'] }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($description, 155) }}">
    <meta property="og:image" content="{{ $banner }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400..700&family=Montserrat:wght@500..800&family=Noto+Sans+Ethiopic:wght@400..600&display=swap">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    @vite(['resources/css/qr-menu.css', 'resources/js/qr-menu.js'])
</head>
<body class="qm">
    <a class="qm-skip" href="#menu">Skip to the menu</a>

    {{-- Welcome --}}
    <header class="qm-hero">
        <img class="qm-hero__bg" src="{{ $banner }}" alt="" fetchpriority="high">
        <div class="qm-hero__shade" aria-hidden="true"></div>
        <div class="qm-wrap qm-hero__inner">
            <div class="qm-hero__top">
                <a class="qm-brand" href="{{ route('qr-menu') }}" aria-label="{{ $name }}: all locations">
                    @if ($settings->logoUrl())
                        <img class="qm-brand__logo" src="{{ $settings->logoUrl() }}" alt="{{ $name }}">
                    @else
                        <x-site.logo variant="light" class="qm-brand__mark" :title="$name" />
                    @endif
                </a>
                @if ($hasOthers)
                    <a class="qm-change" href="{{ route('qr-menu') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.1-7-11.5A7 7 0 0 1 19 9.5C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        Change location
                    </a>
                @endif
            </div>
            <div class="qm-hero__copy">
                <p class="qm-eyebrow">Our menu</p>
                <h1 class="qm-hero__title">{{ $name }} <span>{{ $branch['short'] }}</span></h1>
                <p class="qm-hero__text">{{ $description }}</p>
                <ul class="qm-hero__meta">
                    @if ($branch['area'])
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.1-7-11.5A7 7 0 0 1 19 9.5C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                            @if ($branch['maps'])<a href="{{ $branch['maps'] }}" target="_blank" rel="noopener">{{ $branch['area'] }}</a>@else{{ $branch['area'] }}@endif
                        </li>
                    @endif
                    @if ($branch['today'])
                        <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Today {{ $branch['today'] }}</li>
                    @endif
                    @if ($phone)
                        <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </header>

    @if ($categories->isEmpty())
        {{-- Nothing published yet --}}
        <main id="menu" class="qm-wrap qm-empty qm-empty--page">
            <svg class="qm-empty__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2V2M6 2v20M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/></svg>
            <h2>Our menu is being prepared</h2>
            <p>Please ask a member of our team at {{ $branch['short'] }} for today's menu. Thank you for your patience.</p>
            @if ($hasOthers)<a class="qm-button" href="{{ route('qr-menu') }}">See other locations</a>@endif
        </main>
    @else
        {{-- Inside a category: a sticky bar back to the categories. Shown by qr-menu.js. --}}
        <div class="qm-sentinel" data-qm-sentinel aria-hidden="true"></div>
        <nav class="qm-bar" aria-label="Menu navigation" data-qm-bar hidden>
            <div class="qm-wrap qm-bar__inner">
                <button type="button" class="qm-back" data-qm-back>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                    <span data-qm-back-label>All categories</span>
                </button>
                <p class="qm-bar__title" aria-live="polite"><span data-qm-current></span> <span class="qm-bar__count" data-qm-current-count></span></p>
            </div>
        </nav>

        <main id="menu" class="qm-main" tabindex="-1" data-qm-main>
            <p class="qm-sr" role="status" aria-live="polite" data-qm-status></p>

            {{-- Choose a category: cards in the same style as the locations. Each opens that
                 category's dishes; without JavaScript they are plain links to the sections below. --}}
            <section class="qm-pick" aria-labelledby="qm-pick-title" data-qm-pick>
                <div class="qm-wrap">
                    <div class="qm-places__head">
                        <div class="qm-head">
                            <p class="qm-eyebrow qm-eyebrow--dark">{{ $categories->count() }} {{ str('category')->plural($categories->count()) }} · {{ $items->count() }} {{ str('dish')->plural($items->count()) }}</p>
                            <h2 id="qm-pick-title" class="qm-head__title">What would you like?</h2>
                        </div>
                        <div class="qm-search qm-search--places" data-qm-search-wrap>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <label class="qm-sr" for="qm-search">Search the menu</label>
                            <input id="qm-search" type="search" placeholder="Search all dishes" autocomplete="off" enterkeyhint="search" data-qm-search>
                            <button type="button" class="qm-search__clear" data-qm-clear hidden aria-label="Clear search">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <ul class="qm-pick__list" role="list" data-qm-picks>
                        @foreach ($categories as $category)
                            @php($cover = $category->imageUrl() ?? $category->items->first(fn ($item) => $item->imageUrl())?->imageUrl())
                            <li class="qm-pick__item" data-qm-item style="--i: {{ $loop->index % 8 }}">
                                <a class="qm-place__link qm-pick__link" href="#cat-{{ $category->id }}" data-qm-cat="{{ $category->id }}">
                                    <span class="qm-media qm-pick__media {{ $cover ? '' : 'is-plain' }}">
                                        @if ($cover)
                                            <img src="{{ $cover }}" alt="" loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}" decoding="async">
                                        @else
                                            <span class="qm-media__empty qm-pick__empty"><x-site.mark /></span>
                                        @endif
                                        <span class="qm-place__mood">{{ $category->items->count() }} {{ str('item')->plural($category->items->count()) }}</span>
                                    </span>
                                    <span class="qm-place__body qm-pick__body">
                                        <span class="qm-place__name qm-pick__name">{{ $category->name }}</span>
                                        @if ($category->description)<span class="qm-place__full qm-pick__text">{{ $category->description }}</span>@endif
                                        <span class="qm-place__cta">
                                            View items
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                        </span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            {{-- Highlights --}}
            @if ($featured->isNotEmpty())
                <section class="qm-featured" aria-labelledby="qm-featured-title" data-qm-featured>
                    <div class="qm-wrap">
                        <div class="qm-head">
                            <p class="qm-eyebrow qm-eyebrow--dark">Recommended</p>
                            <h2 id="qm-featured-title" class="qm-head__title">House favourites</h2>
                        </div>
                    </div>
                    <ul class="qm-featured__list" role="list">
                        @foreach ($featured as $item)
                            <li>
                                <button type="button" class="qm-feature" data-qm-open="{{ $item->id }}" aria-haspopup="dialog">
                                    <span class="qm-media qm-feature__media">
                                        @if ($item->imageUrl())
                                            <img src="{{ $item->imageUrl() }}" alt="" loading="lazy" decoding="async">
                                        @else
                                            <span class="qm-media__empty"><x-site.mark /></span>
                                        @endif
                                    </span>
                                    <span class="qm-feature__body">
                                        <span class="qm-feature__name">{{ $item->name }}</span>
                                        <span class="qm-feature__price @if ($item->displayPrice() === null) is-ask @endif">{{ $settings->formatPrice($item->displayPrice()) }}</span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- The menu, one section per category --}}
            <div class="qm-wrap">
                @foreach ($categories as $category)
                    <section class="qm-section" id="cat-{{ $category->id }}" data-qm-section="{{ $category->id }}" aria-labelledby="cat-{{ $category->id }}-title">
                        <div class="qm-head">
                            <h2 id="cat-{{ $category->id }}-title" class="qm-head__title">{{ $category->name }}</h2>
                            <span class="qm-head__count">{{ $category->items->count() }} {{ str('item')->plural($category->items->count()) }}</span>
                            @if ($category->description)<p class="qm-head__text">{{ $category->description }}</p>@endif
                        </div>
                        <ul class="qm-grid" role="list">
                            @foreach ($category->items as $item)
                                <li class="qm-card" data-qm-item data-qm-text="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($item->name.' '.$item->description)) }}" style="--i: {{ $loop->index % 8 }}">
                                    <button type="button" class="qm-card__open" data-qm-open="{{ $item->id }}" aria-haspopup="dialog">
                                        <span class="qm-media qm-card__media">
                                            @if ($item->imageUrl())
                                                <img src="{{ $item->imageUrl() }}" alt="" loading="lazy" decoding="async">
                                            @else
                                                <span class="qm-media__empty"><x-site.mark /></span>
                                            @endif
                                            @if ($item->is_featured)
                                                <span class="qm-badge"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/></svg>Favourite</span>
                                            @endif
                                        </span>
                                        <span class="qm-card__body">
                                            <span class="qm-card__top">
                                                <span class="qm-card__name">{{ $item->name }}</span>
                                                <span class="qm-card__price @if ($item->displayPrice() === null) is-ask @endif">{{ $settings->formatPrice($item->displayPrice()) }}</span>
                                            </span>
                                            @if ($item->description)<span class="qm-card__text">{{ $item->description }}</span>@endif
                                            @if ($item->dietaryLabels())
                                                <span class="qm-marks" aria-label="Dietary: {{ implode(', ', $item->dietaryLabels()) }}">
                                                    @foreach ($item->dietaryLabels() as $mark)<span class="qm-mark qm-mark--{{ \Illuminate\Support\Str::slug($mark) }}">{{ $mark }}</span>@endforeach
                                                </span>
                                            @endif
                                            <span class="qm-status is-on">Available today</span>
                                        </span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                <div class="qm-empty" data-qm-noresults hidden>
                    <svg class="qm-empty__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <h2>No dishes match “<span data-qm-term></span>”</h2>
                    <p>Try another name, or browse the categories.</p>
                    <button type="button" class="qm-button" data-qm-clear>Clear search</button>
                </div>
            </div>
        </main>
    @endif

    <footer class="qm-foot">
        <div class="qm-wrap qm-foot__inner">
            <div>
                <p class="qm-foot__name">{{ $name }} · {{ $branch['short'] }}</p>
                <p class="qm-foot__note">Prices are in {{ $settings->currency }} and include 15% VAT and a 10% service charge. This menu is for browsing: please order with our team.</p>
                <p class="qm-foot__note">Allergy notice: food may contain dairy, gluten, soybeans, nuts, shellfish or alcohol. Please ask your waiter.</p>
            </div>
            <ul class="qm-foot__contact" role="list">
                @if ($branch['area'])<li>{{ $branch['area'] }}</li>@endif
                @if ($phone)<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>@endif
                @if ($settings->email)<li><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></li>@endif
                @if ($hasOthers)<li><a href="{{ route('qr-menu') }}">Other locations</a></li>@endif
            </ul>
        </div>
    </footer>

    {{-- One item, larger: photo, the full description and the way to the nearest café.
         Phones: a sheet from the bottom (swipe down to close). Wider screens: a split card. --}}
    @if ($items->isNotEmpty())
        <dialog class="qm-dialog" data-qm-dialog aria-labelledby="qm-dialog-title">
            <div class="qm-dialog__shell" data-qm-d-shell>
                <span class="qm-dialog__handle" aria-hidden="true"></span>
                <button type="button" class="qm-dialog__close" data-qm-close aria-label="Close">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
                <div class="qm-dialog__panel" data-qm-d-panel>
                    <figure class="qm-dialog__frame">
                        <div class="qm-media qm-dialog__media" data-qm-d-media>
                            <img alt="" data-qm-d-image>
                            <span class="qm-media__empty" data-qm-d-empty><x-site.mark /></span>
                        </div>
                        <span class="qm-badge qm-dialog__badge" data-qm-d-badge hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/></svg>House favourite</span>
                    </figure>
                    <div class="qm-dialog__body">
                        <div class="qm-dialog__copy">
                            <p class="qm-dialog__tag" data-qm-d-category></p>
                            <h2 id="qm-dialog-title" class="qm-dialog__title" data-qm-d-name></h2>
                            <p class="qm-dialog__text" data-qm-d-text></p>
                            <p class="qm-marks qm-dialog__marks" data-qm-d-marks hidden></p>
                            <dl class="qm-dialog__facts">
                                <div class="qm-dialog__fact">
                                    <dt>Price</dt>
                                    <dd class="qm-dialog__price" data-qm-d-price></dd>
                                </div>
                                <div class="qm-dialog__fact">
                                    <dt>Today at {{ $branch['short'] }}</dt>
                                    <dd><span class="qm-status is-on">Available</span></dd>
                                </div>
                            </dl>
                        </div>
                        <div class="qm-dialog__foot">
                            <a class="qm-cta" href="{{ route('locator') }}">
                                <span>Visit our nearest location</span>
                                <span class="qm-cta__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8"/></svg></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </dialog>
        <script type="application/json" id="qm-items">@json($details)</script>
    @endif
</body>
</html>
