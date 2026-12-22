@extends('layouts.admin')

@section('title', 'Branch menus')

@section('content')
<x-dashboard.page-header eyebrow="QR menu" title="Branch menus" description="Each branch has its own QR menu: choose which categories and dishes it serves, and its prices and availability. Branches themselves are managed in Branches.">
    <x-slot:actions>
        <a href="{{ route('admin.branches') }}" class="btn-secondary"><x-dashboard.icon name="store" /> Manage branches</a>
    </x-slot:actions>
</x-dashboard.page-header>

@include('admin.digital-menu.partials.tabs')
@include('admin.digital-menu.partials.flash')

@if ($branches->isEmpty())
    <x-dashboard.card>
        <x-dashboard.empty-state icon="store" title="No branches yet" body="Add a branch in Branches, then give it a menu here.">
            <a href="{{ route('admin.branches') }}" class="btn-primary"><x-dashboard.icon name="plus" /> Add a branch</a>
        </x-dashboard.empty-state>
    </x-dashboard.card>
@else
    <ul class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($branches as $key => $b)
            @php
                $count = $counts[$key] ?? ['categories' => 0, 'items' => 0, 'available' => 0];
            @endphp
            <li class="card flex flex-col overflow-hidden">
                <div class="flex items-start gap-3 p-5 pb-4">
                    <span class="size-12 shrink-0 overflow-hidden rounded-lg bg-subtle ring-1 ring-line">
                        @if ($b['image'])<img src="{{ $b['image'] }}" alt="" class="size-full object-cover" loading="lazy">@endif
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <h2 class="truncate font-display text-[15px] font-semibold text-ink">{{ $b['short'] }}</h2>
                            <x-dashboard.status :value="$b['status']" />
                        </div>
                        <p class="truncate text-xs text-ink-faint">{{ $b['area'] }}</p>
                    </div>
                </div>
                <dl class="mx-5 grid grid-cols-3 gap-2 rounded-lg bg-subtle px-3 py-2.5 text-center">
                    <div><dt class="text-[11px] text-ink-faint">Categories</dt><dd class="font-display text-[15px] font-semibold tabular-nums text-ink">{{ $count['categories'] }}<span class="text-xs font-normal text-ink-faint">/{{ $totals['categories'] }}</span></dd></div>
                    <div><dt class="text-[11px] text-ink-faint">Dishes</dt><dd class="font-display text-[15px] font-semibold tabular-nums text-ink">{{ $count['items'] }}<span class="text-xs font-normal text-ink-faint">/{{ $totals['items'] }}</span></dd></div>
                    <div><dt class="text-[11px] text-ink-faint">Available</dt><dd class="font-display text-[15px] font-semibold tabular-nums text-ink">{{ $count['available'] }}</dd></div>
                </dl>
                @if ($b['status'] === 'closed')
                    <p class="mx-5 mt-3 text-xs text-ink-faint">Closed: guests can't open this menu until the branch reopens.</p>
                @elseif ($count['items'] === 0)
                    <p class="mx-5 mt-3 text-xs text-warning">No dishes yet: guests see "Our menu is being prepared".</p>
                @endif
                <div class="mt-auto flex flex-wrap items-center gap-2 p-5 pt-4">
                    <a href="{{ route('admin.digital-menu.branches.edit', $key) }}" class="btn-primary btn-sm"><x-dashboard.icon name="pencil" /> Edit menu</a>
                    <a href="{{ $b['url'] }}" target="_blank" rel="noopener" class="btn-secondary btn-sm"><x-dashboard.icon name="external-link" /> View</a>
                    <a href="{{ route('admin.digital-menu.qr') }}#qr-{{ $key }}" class="btn-ghost btn-sm"><x-dashboard.icon name="qr-code" /> QR code</a>
                </div>
            </li>
        @endforeach
    </ul>
@endif
@endsection
