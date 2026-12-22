@extends('layouts.admin')

@section('title', 'Menu categories')

@section('content')
<x-dashboard.page-header eyebrow="QR menu" title="Menu categories" description="The sections of the menu, in the order guests see them along the top of the QR menu.">
    <x-slot:actions>
        <a href="{{ route('admin.digital-menu.categories.create') }}" class="btn-primary"><x-dashboard.icon name="plus" /> Add category</a>
    </x-slot:actions>
</x-dashboard.page-header>

@include('admin.digital-menu.partials.tabs')
@include('admin.digital-menu.partials.flash')

<x-dashboard.card :padded="false">
    @if ($categories->isEmpty())
        <x-dashboard.empty-state icon="layout-grid" title="No categories yet" body="Categories group the menu: Breakfast, Main Courses, Hot Drinks, ... Add one, then put items in it.">
            <a href="{{ route('admin.digital-menu.categories.create') }}" class="btn-primary"><x-dashboard.icon name="plus" /> Add category</a>
        </x-dashboard.empty-state>
    @else
        <ol class="divide-y divide-line">
            @foreach ($categories as $category)
                <li class="flex flex-wrap items-center gap-x-4 gap-y-3 px-4 py-3 sm:flex-nowrap">
                    {{-- Order --}}
                    <div class="flex shrink-0 flex-col">
                        @foreach (['up' => 'arrow-up', 'down' => 'arrow-down'] as $direction => $icon)
                            <form method="POST" action="{{ route('admin.digital-menu.categories.move', $category) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="direction" value="{{ $direction }}">
                                <button class="grid size-6 place-items-center rounded text-ink-faint hover:bg-subtle hover:text-ink disabled:opacity-30"
                                        @disabled(($direction === 'up' && $loop->parent->first) || ($direction === 'down' && $loop->parent->last))
                                        aria-label="Move {{ $category->name }} {{ $direction }}"><x-dashboard.icon :name="$icon" class="size-3.5" /></button>
                            </form>
                        @endforeach
                    </div>
                    <span class="w-6 shrink-0 text-center text-xs tabular-nums text-ink-faint">{{ $loop->iteration }}</span>

                    <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-lg bg-subtle text-ink-faint ring-1 ring-line">
                        @if ($category->imageUrl())
                            <img src="{{ $category->imageUrl() }}" alt="" class="size-full object-cover" loading="lazy">
                        @else
                            <x-dashboard.icon name="image" />
                        @endif
                    </span>

                    <div class="min-w-0 flex-1 basis-48">
                        <a href="{{ route('admin.digital-menu.categories.edit', $category) }}" class="font-medium text-ink hover:underline">{{ $category->name }}</a>
                        <p class="truncate text-xs text-ink-faint">{{ $category->description ?: 'No description' }}</p>
                    </div>

                    <a href="{{ route('admin.digital-menu.items.index', ['category' => $category->id]) }}" class="shrink-0 text-xs text-ink-soft hover:text-ink hover:underline">
                        {{ $category->items_count }} {{ str('item')->plural($category->items_count) }}
                    </a>

                    <form method="POST" action="{{ route('admin.digital-menu.categories.toggle', $category) }}" class="shrink-0">
                        @csrf @method('PATCH')
                        <button class="inline-flex items-center gap-2" aria-label="{{ $category->isActive() ? 'Hide '.$category->name.' from the menu' : 'Show '.$category->name.' on the menu' }}">
                            <span @class(['relative inline-flex h-5 w-9 items-center rounded-full transition-colors', 'bg-accent' => $category->isActive(), 'bg-ink/15' => ! $category->isActive()])>
                                <span @class(['inline-block size-4 rounded-full bg-white shadow transition-transform dark:bg-panel', 'translate-x-[18px]' => $category->isActive(), 'translate-x-0.5' => ! $category->isActive()])></span>
                            </span>
                            <x-dashboard.status :value="$category->isActive() ? 'open' : 'closed'" :label="$category->isActive() ? 'Active' : 'Inactive'" />
                        </button>
                    </form>

                    <div class="flex shrink-0 items-center">
                        <a href="{{ route('admin.digital-menu.items.create', ['category' => $category->id]) }}" class="btn-icon btn-sm" aria-label="Add an item to {{ $category->name }}" title="Add an item"><x-dashboard.icon name="plus" /></a>
                        <a href="{{ route('admin.digital-menu.categories.edit', $category) }}" class="btn-icon btn-sm" aria-label="Edit {{ $category->name }}"><x-dashboard.icon name="pencil" /></a>
                        <form method="POST" action="{{ route('admin.digital-menu.categories.destroy', $category) }}" x-data x-ref="form">
                            @csrf @method('DELETE')
                            @if ($category->items_count > 0)
                                <button type="button" class="btn-icon btn-sm opacity-40" aria-label="Delete {{ $category->name }}"
                                        @click="$dispatch('toast', { type: 'info', message: @js($category->name.' still has '.$category->items_count.' '.str('item')->plural($category->items_count).'.'), detail: 'Move or delete them first.' })">
                                    <x-dashboard.icon name="trash-2" />
                                </button>
                            @else
                                <button type="button" class="btn-icon btn-sm hover:text-danger" aria-label="Delete {{ $category->name }}"
                                        @click="$dispatch('confirm', { title: @js('Delete '.$category->name.'?'), body: 'The category is empty. It and its image are deleted. This cannot be undone.', confirm: 'Delete', danger: true, then: () => $refs.form.submit() })">
                                    <x-dashboard.icon name="trash-2" />
                                </button>
                            @endif
                        </form>
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</x-dashboard.card>
<p class="mt-3 text-xs text-ink-faint">Inactive categories, and every item in them, are hidden from guests. Categories with no items are not shown on the menu.</p>
@endsection
