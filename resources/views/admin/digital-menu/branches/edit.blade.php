@extends('layouts.admin')

@section('title', $branch['short'].' menu')

@php
    $others = $branches->except($branch['key']);
    $onCount = $links->count();
@endphp

@section('content')
<x-dashboard.page-header :title="$branch['short'].' menu'"
    description="Tick what this branch serves. Leave a price empty to use the usual price. Guests see only ticked, available dishes in ticked categories."
    :breadcrumbs="['QR menu' => route('admin.digital-menu.items.index'), 'Branch menus' => route('admin.digital-menu.branches.index'), $branch['short'] => null]">
    <x-slot:actions>
        <label class="sr-only" for="b-switch">Another branch</label>
        <select id="b-switch" class="field w-auto" onchange="if (this.value) location.href = this.value">
            @foreach ($branches as $key => $b)
                <option value="{{ route('admin.digital-menu.branches.edit', $key) }}" @selected($key === $branch['key'])>{{ $b['short'] }}</option>
            @endforeach
        </select>
        <a href="{{ $branch['url'] }}" target="_blank" rel="noopener" class="btn-secondary"><x-dashboard.icon name="external-link" /> View menu</a>
        <a href="{{ route('admin.digital-menu.qr') }}#qr-{{ $branch['key'] }}" class="btn-secondary"><x-dashboard.icon name="qr-code" /> QR code</a>
    </x-slot:actions>
</x-dashboard.page-header>

@include('admin.digital-menu.partials.tabs')
@include('admin.digital-menu.partials.flash')

@if ($branch['status'] === 'closed')
    <div class="mb-5 flex max-w-5xl gap-2 rounded-lg bg-subtle px-4 py-3 text-[13px] text-ink-soft ring-1 ring-line" role="note">
        <x-dashboard.icon name="info" class="mt-0.5" />
        <p>{{ $branch['short'] }} is closed, so guests can't open its menu. You can still prepare it; it appears when the branch reopens in Branches.</p>
    </div>
@endif

@if ($categories->isEmpty())
    <x-dashboard.card class="max-w-5xl">
        <x-dashboard.empty-state icon="utensils" title="The menu has nothing in it yet" body="Add categories and dishes first; then choose here which of them {{ $branch['short'] }} serves.">
            <a href="{{ route('admin.digital-menu.categories.create') }}" class="btn-primary"><x-dashboard.icon name="plus" /> Add a category</a>
        </x-dashboard.empty-state>
    </x-dashboard.card>
@else
    @if ($others->isNotEmpty())
        <form method="POST" action="{{ route('admin.digital-menu.branches.copy', $branch['key']) }}" x-data x-ref="copy"
              class="mb-5 flex max-w-5xl flex-wrap items-end gap-2 rounded-xl bg-subtle px-4 py-3 ring-1 ring-line">
            @csrf
            <div class="min-w-0 flex-1">
                <label class="label" for="b-from">Start from another branch's menu</label>
                <select id="b-from" name="from" class="field" x-ref="from">
                    @foreach ($others as $key => $b)
                        <option value="{{ $key }}">{{ $b['short'] }}</option>
                    @endforeach
                </select>
                @error('from')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <button type="button" class="btn-secondary"
                    @click="$dispatch('confirm', { title: @js('Replace '.$branch['short'].'\'s menu?'), body: 'Its categories, dishes, prices and availability become a copy of ' + $refs.from.selectedOptions[0].text + '\'s. Unsaved changes below are lost.', confirm: 'Copy menu', danger: true, then: () => $refs.copy.submit() })">
                <x-dashboard.icon name="copy" /> Copy menu
            </button>
        </form>
    @endif

    <form method="POST" action="{{ route('admin.digital-menu.branches.update', $branch['key']) }}" novalidate
          x-data="{ saving: false }" @submit="saving = true" class="max-w-5xl space-y-5">
        @csrf @method('PUT')

        @if ($errors->has('items.*'))
            <div class="rounded-lg border border-danger/30 bg-danger-soft px-4 py-3 text-[13px] text-danger" role="alert">Some prices need checking: they are highlighted below.</div>
        @endif

        @foreach ($categories as $category)
            @php
                $shown = old() ? in_array($category->id, (array) old('categories', [])) : $shownCategories->has($category->id);
            @endphp
            <section class="card overflow-hidden" x-data="{ shown: @js((bool) $shown) }">
                <header class="flex flex-wrap items-center gap-3 border-b border-line px-5 py-3.5">
                    <label class="flex min-w-0 flex-1 items-center gap-3">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" x-model="shown" class="rounded border-line-strong text-accent focus:ring-accent/30">
                        <span class="min-w-0">
                            <span class="block font-display text-[15px] font-semibold text-ink">{{ $category->name }}</span>
                            <span class="block text-xs text-ink-faint" x-text="shown ? @js('Shown at '.$branch['short']) : @js('Not shown at '.$branch['short'].': its dishes stay hidden')">{{ $shown ? 'Shown at '.$branch['short'] : 'Not shown at '.$branch['short'] }}</span>
                        </span>
                    </label>
                    @unless ($category->isActive())
                        <span class="rounded-full bg-warning-soft px-2 py-0.5 text-xs font-medium text-warning">Inactive everywhere</span>
                    @endunless
                    <span class="text-xs tabular-nums text-ink-faint">{{ $category->items->count() }} {{ str('dish')->plural($category->items->count()) }}</span>
                </header>

                @if ($category->items->isEmpty())
                    <p class="px-5 py-4 text-[13px] text-ink-faint">No dishes in this category yet.</p>
                @else
                    <div class="overflow-x-auto" :class="shown || 'opacity-60'">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="w-24">On menu</th>
                                    <th>Dish</th>
                                    <th class="w-48">Price here</th>
                                    <th class="w-28">Available</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($category->items as $item)
                                    @php
                                        $link = $links->get($item->id);
                                        $on = old("items.{$item->id}.on", $link ? '1' : '0') === '1';
                                        $available = old("items.{$item->id}.available", ($link?->is_available ?? true) ? '1' : '0') === '1';
                                        $price = old("items.{$item->id}.price", $link?->price);
                                    @endphp
                                    <tr x-data="{ on: @js($on) }">
                                        <td>
                                            <input type="hidden" name="items[{{ $item->id }}][on]" value="0">
                                            <input type="checkbox" name="items[{{ $item->id }}][on]" value="1" x-model="on" @checked($on)
                                                   class="rounded border-line-strong text-accent focus:ring-accent/30" aria-label="Serve {{ $item->name }} at {{ $branch['short'] }}">
                                        </td>
                                        <td class="min-w-60">
                                            <div class="flex items-center gap-3" :class="on || 'opacity-50'">
                                                <span class="grid size-10 shrink-0 place-items-center overflow-hidden rounded-lg bg-subtle text-ink-faint ring-1 ring-line">
                                                    @if ($item->imageUrl())
                                                        <img src="{{ $item->imageUrl() }}" alt="" class="size-full object-cover" loading="lazy">
                                                    @else
                                                        <x-dashboard.icon name="image" />
                                                    @endif
                                                </span>
                                                <div class="min-w-0">
                                                    <a href="{{ route('admin.digital-menu.items.edit', $item) }}" class="font-medium text-ink hover:underline">{{ $item->name }}</a>
                                                    <p class="text-xs text-ink-faint">
                                                        @if ($item->price === null)<span class="text-warning">No usual price yet</span>@else Usual price {{ $settings->formatPrice($item->price) }}@endif
                                                        @unless ($item->is_available)<span class="ml-1 text-warning">· Off at every branch</span>@endunless
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="relative" :class="on || 'opacity-50'">
                                                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-medium text-ink-faint">{{ $settings->currency }}</span>
                                                <input name="items[{{ $item->id }}][price]" type="number" inputmode="decimal" min="0" step="0.01"
                                                       class="field pl-12 tabular-nums @error("items.{$item->id}.price") border-danger @enderror"
                                                       value="{{ $price }}" placeholder="{{ $item->price === null ? 'Not set' : rtrim(rtrim(number_format((float) $item->price, 2, '.', ''), '0'), '.') }}"
                                                       :disabled="!on" aria-label="Price of {{ $item->name }} at {{ $branch['short'] }}">
                                            </div>
                                            @error("items.{$item->id}.price")<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                                        </td>
                                        <td>
                                            <input type="hidden" name="items[{{ $item->id }}][available]" value="0">
                                            <label class="inline-flex items-center gap-2" :class="on || 'opacity-50'">
                                                <input type="checkbox" name="items[{{ $item->id }}][available]" value="1" @checked($available) :disabled="!on"
                                                       class="rounded border-line-strong text-accent focus:ring-accent/30">
                                                <span class="text-[13px] text-ink-soft">Today</span>
                                            </label>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endforeach

        <div class="sticky bottom-0 z-10 -mx-1 flex flex-wrap items-center justify-between gap-3 rounded-t-xl border-t border-line bg-panel/95 px-4 py-3 backdrop-blur">
            <p class="text-[13px] text-ink-soft">{{ $onCount }} {{ str('dish')->plural($onCount) }} on {{ $branch['short'] }}'s menu when this page opened.</p>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.digital-menu.branches.index') }}" class="btn-ghost">Cancel</a>
                @include('admin.digital-menu.partials.save-button', ['label' => 'Save '.$branch['short'].'\'s menu'])
            </div>
        </div>
    </form>
@endif
@endsection
