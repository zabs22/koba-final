{{-- The QR menu's screens, one row of tabs. --}}
@php
    $tabs = [
        ['Menu items', 'admin.digital-menu.items.index', 'admin.digital-menu.items.*', 'utensils'],
        ['Categories', 'admin.digital-menu.categories.index', 'admin.digital-menu.categories.*', 'layout-grid'],
        ['Branch menus', 'admin.digital-menu.branches.index', 'admin.digital-menu.branches.*', 'store'],
        ['Restaurant info', 'admin.digital-menu.settings', 'admin.digital-menu.settings*', 'sliders-horizontal'],
        ['QR code', 'admin.digital-menu.qr', 'admin.digital-menu.qr*', 'qr-code'],
    ];
@endphp
<nav aria-label="QR menu" class="-mx-1 mb-6 overflow-x-auto px-1">
    <ul class="flex min-w-max gap-1 border-b border-line">
        @foreach ($tabs as [$label, $route, $pattern, $icon])
            @php($active = request()->routeIs($pattern))
            <li>
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                   @class([
                       '-mb-px flex items-center gap-2 border-b-2 px-3 py-2.5 text-[13.5px] font-medium transition-colors',
                       'border-accent text-ink' => $active,
                       'border-transparent text-ink-soft hover:text-ink' => ! $active,
                   ])>
                    <x-dashboard.icon :name="$icon" class="size-4" /> {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
