{{--
    QR digital menu, choose a location (route: qr-menu). The general QR code opens this;
    each branch card leads to that branch's own menu (qr-menu.branch).
    Branches come from Admin → Branches (App\Support\DigitalMenu\MenuBranches); closed ones are left out.
    Display only: no ordering anywhere. Behaviour: resources/js/qr-menu.js · Styles: resources/css/qr-menu.css
--}}
@php
    $name = $settings->restaurant_name;
    $banner = $settings->bannerUrl() ?? asset('images/koba/almond-croissant-1600.webp');
    $description = 'Choose your location to see its menu and prices.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Menu · {{ $name }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#062e22">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($missing)<meta name="robots" content="noindex">@endif
    <link rel="canonical" href="{{ route('qr-menu') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Menu · {{ $name }}">
    <meta property="og:description" content="{{ $description }}">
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
    <a class="qm-skip" href="#locations">Skip to the locations</a>

    <header class="qm-hero qm-hero--short">
        <img class="qm-hero__bg" src="{{ $banner }}" alt="" fetchpriority="high">
        <div class="qm-hero__shade" aria-hidden="true"></div>
        <div class="qm-wrap qm-hero__inner">
            <div class="qm-hero__top">
                <div class="qm-brand">
                    @if ($settings->logoUrl())
                        <img class="qm-brand__logo" src="{{ $settings->logoUrl() }}" alt="{{ $name }}">
                    @else
                        <x-site.logo variant="light" class="qm-brand__mark" :title="$name" />
                    @endif
                </div>
            </div>
            <div class="qm-hero__copy">
                <p class="qm-eyebrow">Our menu</p>
                <h1 class="qm-hero__title">Welcome to <span>{{ $name }}</span></h1>
                <p class="qm-hero__text">Every location has its own kitchen and its own menu. {{ $description }}</p>
            </div>
        </div>
    </header>

    <main id="locations" class="qm-wrap qm-places" tabindex="-1">
        @if ($missing)
            <div class="qm-notice" role="alert">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
                <p><strong>That location's menu isn't available right now.</strong> {{ $branches->isNotEmpty() ? 'Please choose one of our other locations.' : 'Please ask a member of our team.' }}</p>
            </div>
        @endif

        @if ($branches->isEmpty())
            <div class="qm-empty qm-empty--page">
                <svg class="qm-empty__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.1-7-11.5A7 7 0 0 1 19 9.5C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                <h2>No locations are open right now</h2>
                <p>Our menus will be back here as soon as a location reopens. Thank you for your patience.</p>
            </div>
        @else
            <div class="qm-places__head">
                <div class="qm-head">
                    <p class="qm-eyebrow qm-eyebrow--dark">{{ $branches->count() }} {{ str('location')->plural($branches->count()) }}</p>
                    <h2 class="qm-head__title">Where are you today?</h2>
                </div>
                <div class="qm-search qm-search--places">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <label class="qm-sr" for="qm-place-search">Search locations by name or area</label>
                    <input id="qm-place-search" type="search" placeholder="Search by name or area" autocomplete="off" enterkeyhint="search" data-qm-place-search>
                    <button type="button" class="qm-search__clear" data-qm-place-clear hidden aria-label="Clear search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>
            <p class="qm-sr" role="status" aria-live="polite" data-qm-place-status></p>

            {{-- Nearest to you: the browser asks for the guest's location on arrival, and the café
                 locator (route: locator.nearest) ranks the branches by driving time. Falls back to
                 straight-line distance in the browser. The location is never stored. --}}
            <div class="qm-nearby" data-qm-nearby data-url="{{ route('locator.nearest') }}" hidden>
                <span class="qm-nearby__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3.2"/><circle cx="12" cy="12" r="7.5"/><path d="M12 1.8v3M12 19.2v3M1.8 12h3M19.2 12h3"/></svg>
                </span>
                <p class="qm-nearby__text" role="status" aria-live="polite" data-qm-nearby-text>Finding the location nearest to you…</p>
                <a class="qm-nearby__go" href="#" data-qm-nearby-go hidden>
                    View menu
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <button type="button" class="qm-nearby__retry" data-qm-nearby-retry hidden>Use my location</button>
            </div>

            <ul class="qm-places__list" role="list">
                @foreach ($branches as $branch)
                    <li class="qm-place" data-qm-item data-qm-place data-key="{{ $branch['key'] }}" data-short="{{ $branch['short'] }}" @if ($branch['coords']) data-lat="{{ $branch['coords'][0] }}" data-lng="{{ $branch['coords'][1] }}" @endif data-qm-text="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($branch['short'].' '.$branch['name'].' '.$branch['area'])) }}" style="--i: {{ $loop->index % 8 }}">
                        <a class="qm-place__link" href="{{ $branch['url'] }}">
                            <span class="qm-media qm-place__media">
                                @if ($branch['image'])
                                    <img src="{{ $branch['image'] }}" alt="" loading="{{ $loop->index < 2 ? 'eager' : 'lazy' }}" decoding="async">
                                @else
                                    <span class="qm-media__empty"><x-site.mark /></span>
                                @endif
                                @if ($branch['mood'])<span class="qm-place__mood">{{ $branch['mood'] }}</span>@endif
                                <span class="qm-place__nearest" data-qm-place-nearest hidden>Nearest to you</span>
                            </span>
                            <span class="qm-place__body">
                                <span class="qm-place__name">{{ $branch['short'] }}</span>
                                <span class="qm-place__full">{{ $branch['name'] }}</span>
                                <span class="qm-place__meta">
                                    @if ($branch['area'])
                                        <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.1-7-11.5A7 7 0 0 1 19 9.5C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>{{ $branch['area'] }}</span>
                                    @endif
                                    <span data-qm-place-away hidden><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3.2"/><circle cx="12" cy="12" r="7.5"/></svg><span data-qm-place-away-text></span></span>
                                    @if ($branch['today'])
                                        <span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Today {{ $branch['today'] }}</span>
                                    @endif
                                </span>
                                <span class="qm-place__cta">
                                    View menu
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="qm-empty" data-qm-place-none hidden>
                <svg class="qm-empty__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <h2>No location matches “<span data-qm-place-term></span>”</h2>
                <p>Try a neighbourhood, such as Bole, or the branch's name.</p>
                <button type="button" class="qm-button" data-qm-place-clear>Show all locations</button>
            </div>
        @endif
    </main>

    <footer class="qm-foot">
        <div class="qm-wrap qm-foot__inner">
            <div>
                <p class="qm-foot__name">{{ $name }}</p>
                <p class="qm-foot__note">This menu is for browsing: please order with our team.</p>
            </div>
            @if ($settings->phone || $settings->email)
                <ul class="qm-foot__contact" role="list">
                    @if ($settings->phone)<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a></li>@endif
                    @if ($settings->email)<li><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></li>@endif
                </ul>
            @endif
        </div>
    </footer>
</body>
</html>
