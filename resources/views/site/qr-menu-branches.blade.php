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

        @include('site.partials.qr-places')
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
