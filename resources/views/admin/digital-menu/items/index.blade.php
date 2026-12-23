@extends('layouts.admin')

@section('title', 'Menu items')

@section('content')
<x-dashboard.page-header eyebrow="QR menu" title="Menu items" description="The dishes and drinks guests see after scanning the table QR code. Display only: guests cannot order from it.">
    <x-slot:actions>
        <a href="{{ route('qr-menu') }}" target="_blank" rel="noopener" class="btn-secondary"><x-dashboard.icon name="external-link" /> View menu</a>
        <a href="{{ route('admin.digital-menu.items.create') }}" class="btn-primary"><x-dashboard.icon name="plus" /> Add item</a>
    </x-slot:actions>
</x-dashboard.page-header>

@include('admin.digital-menu.partials.tabs')
@include('admin.digital-menu.partials.flash')

<div class="mb-5 grid gap-3 sm:grid-cols-3">
    @foreach ([['Items', $totals['all'], 'utensils'], ['Available now', $totals['available'], 'circle-check'], ['Featured', $totals['featured'], 'star']] as [$label, $value, $icon])
        <div class="card flex items-center gap-3 px-4 py-3">
            <span class="grid size-9 place-items-center rounded-lg bg-accent-soft text-accent"><x-dashboard.icon :name="$icon" /></span>
            <div><p class="text-xs text-ink-faint">{{ $label }}</p><p class="font-display text-lg font-semibold tabular-nums">{{ $value }}</p></div>
        </div>
    @endforeach
</div>

<x-dashboard.card :padded="false">
    @if ($totals['all'] === 0)
        <x-dashboard.empty-state icon="utensils" title="No menu items yet"
            :body="$categories->isEmpty() ? 'Start with a category (Breakfast, Hot Drinks, ...), then add the dishes in it.' : 'Add your first dish or drink. It appears on the QR menu straight away.'">
            @if ($categories->isEmpty())
                <a href="{{ route('admin.digital-menu.categories.create') }}" class="btn-primary"><x-dashboard.icon name="plus" /> Add a category</a>
            @else
                <a href="{{ route('admin.digital-menu.items.create') }}" class="btn-primary"><x-dashboard.icon name="plus" /> Add item</a>
            @endif
        </x-dashboard.empty-state>
    @else
        <form method="GET" class="flex flex-wrap items-end gap-3 border-b border-line p-4" x-data @change="$el.requestSubmit()">
            <div class="min-w-48 flex-1">
                <label class="label" for="f-q">Search</label>
                <input id="f-q" name="q" type="search" class="field" placeholder="Item name" value="{{ $filters['q'] ?? '' }}" @change.stop>
            </div>
            <div class="w-full sm:w-52">
                <label class="label" for="f-category">Category</label>
                <select id="f-category" name="category" class="field">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-44">
                <label class="label" for="f-show">Show</label>
                <select id="f-show" name="show" class="field">
                    @foreach (['all' => 'Everything', 'available' => 'Available', 'unavailable' => 'Unavailable', 'featured' => 'Featured'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['show'] ?? 'all') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn-secondary"><x-dashboard.icon name="search" /> Filter</button>
            @if (array_filter($filters))
                <a href="{{ route('admin.digital-menu.items.index') }}" class="btn-ghost">Clear</a>
            @endif
        </form>

        @if ($items->isEmpty())
            <x-dashboard.empty-state icon="search" title="Nothing matches" body="No items match these filters. Try another name or category." />
        @else
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th class="text-right">Price</th>
                            <th>Available</th>
                            <th>Featured</th>
                            <th><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td class="min-w-64">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-lg bg-subtle text-ink-faint ring-1 ring-line">
                                            @if ($item->imageUrl())
                                                <img src="{{ $item->imageUrl() }}" alt="" class="size-full object-cover" loading="lazy">
                                            @else
                                                <x-dashboard.icon name="image" />
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.digital-menu.items.edit', $item) }}" class="font-medium text-ink hover:underline">{{ $item->name }}</a>
                                            <p class="max-w-sm truncate text-xs text-ink-faint">{{ $item->description ?: 'No description' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap text-ink-soft">
                                    {{ $item->category->name }}
                                    @unless ($item->category->isActive())<span class="ml-1 text-xs text-warning">(hidden)</span>@endunless
                                </td>
                                <td class="whitespace-nowrap text-right font-medium tabular-nums">@if ($item->price === null)<span class="text-warning">No price yet</span>@else{{ $settings->formatPrice($item->price) }}@endif</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.digital-menu.items.toggle', $item) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="field" value="is_available">
                                        <button class="group inline-flex items-center gap-2" aria-label="{{ $item->is_available ? 'Mark '.$item->name.' unavailable' : 'Mark '.$item->name.' available' }}">
                                            <span @class(['relative inline-flex h-5 w-9 items-center rounded-full transition-colors', 'bg-accent' => $item->is_available, 'bg-ink/15' => ! $item->is_available])>
                                                <span @class(['inline-block size-4 rounded-full bg-white shadow transition-transform dark:bg-panel', 'translate-x-[18px]' => $item->is_available, 'translate-x-0.5' => ! $item->is_available])></span>
                                            </span>
                                            <span class="text-xs {{ $item->is_available ? 'text-success' : 'text-ink-faint' }}">{{ $item->is_available ? 'Yes' : 'No' }}</span>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.digital-menu.items.toggle', $item) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="field" value="is_featured">
                                        <button @class(['btn-icon btn-sm', 'text-sand-500 dark:text-sand-400' => $item->is_featured])
                                                aria-pressed="{{ $item->is_featured ? 'true' : 'false' }}" aria-label="Feature {{ $item->name }}" title="{{ $item->is_featured ? 'Featured: click to unfeature' : 'Click to feature' }}">
                                            <x-dashboard.icon name="star" @class(['fill-current' => $item->is_featured]) />
                                        </button>
                                    </form>
                                </td>
                                <td class="whitespace-nowrap text-right">
                                    <a href="{{ route('admin.digital-menu.items.edit', $item) }}" class="btn-icon btn-sm" aria-label="Edit {{ $item->name }}"><x-dashboard.icon name="pencil" /></a>
                                    <form method="POST" action="{{ route('admin.digital-menu.items.destroy', $item) }}" class="inline" x-data x-ref="form">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn-icon btn-sm hover:text-danger" aria-label="Delete {{ $item->name }}"
                                                @click="$dispatch('confirm', { title: @js('Delete '.$item->name.'?'), body: 'It disappears from the QR menu and its photo is deleted. This cannot be undone.', confirm: 'Delete', danger: true, then: () => $refs.form.submit() })">
                                            <x-dashboard.icon name="trash-2" />
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($items->hasPages())
                <div class="border-t border-line px-4 py-3">{{ $items->links() }}</div>
            @endif
        @endif
    @endif
</x-dashboard.card>
@endsection
