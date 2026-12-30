{{--
    Homepage: choose a location to see its menu (the QR menu's picker, in place of "A taste of KOBA").
    Each card opens that branch's QR menu (qr-menu.branch). The nearest café is found once this
    section scrolls into view, so visitors aren't asked for their location as the page opens.
    Backdrop: KOBA green with a sand glow, a darker koba leaf and the lines of a city map, fading out behind the cards.
    Markup: site/partials/qr-places · Behaviour: resources/js/qr-menu.js · Styles: resources/css/site/qr-places.css
--}}
@php($branches = app(\App\Support\DigitalMenu\MenuBranches::class)->listed()->values())

<section id="menu-locations" class="home-places section" data-chapter-tone="dark" data-chapter="{{ __('koba.chapters.menu') }}">
    <div class="home-places__bg" aria-hidden="true">
        {{-- A quiet street map: a ring road, avenues out of the centre, a few side streets. --}}
        <svg class="home-places__map" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice" focusable="false">
            <g class="home-places__streets">
                <path d="M-40 520C180 470 320 520 520 470S860 330 1080 360 1380 300 1500 250" />
                <path d="M-40 210C160 250 300 190 470 230S760 330 940 280 1260 140 1500 170" />
                <path d="M260 -40C300 140 250 300 320 460S420 700 380 860" />
                <path d="M1120 -40C1080 120 1150 260 1100 420S1020 680 1080 860" />
                <path d="M640 -40C660 120 610 250 680 400S760 640 720 860" />
                <path d="M-40 680C220 640 460 700 700 650S1120 560 1500 610" />
                <path d="M120 -40C180 160 120 360 200 560" />
                <path d="M1320 -40C1280 200 1360 420 1300 860" />
                <path d="M860 -40C900 100 860 220 900 330" />
                <path d="M420 860C470 760 440 680 500 600" />
            </g>
            <ellipse class="home-places__ring" cx="700" cy="400" rx="520" ry="300" transform="rotate(-8 700 400)" />
        </svg>
        <x-site.leaf class="home-places__leaf" />
    </div>

    <div class="wrap">
        @include('site.partials.qr-places', ['askInView' => true])
    </div>
</section>
