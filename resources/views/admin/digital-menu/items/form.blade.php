@extends('layouts.admin')

@php($editing = $item->exists)
@section('title', $editing ? 'Edit '.$item->name : 'Add menu item')

@section('content')
<x-dashboard.page-header :title="$editing ? $item->name : 'Add menu item'"
    :breadcrumbs="['QR menu' => route('admin.digital-menu.items.index'), 'Menu items' => route('admin.digital-menu.items.index'), ($editing ? 'Edit' : 'Add') => null]" />

@include('admin.digital-menu.partials.flash')

<form method="POST" enctype="multipart/form-data" novalidate
      action="{{ $editing ? route('admin.digital-menu.items.update', $item) : route('admin.digital-menu.items.store') }}"
      x-data="{ saving: false }" @submit="saving = true" class="grid max-w-5xl gap-5 lg:grid-cols-[1fr_320px]">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="space-y-5">
        @if ($errors->any())
            <div class="rounded-lg border border-danger/30 bg-danger-soft px-4 py-3 text-[13px] text-danger" role="alert">
                Please check the highlighted fields.
            </div>
        @endif

        <x-dashboard.card title="Details">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="label" for="i-name">Name</label>
                    <input id="i-name" name="name" class="field @error('name') border-danger @enderror" value="{{ old('name', $item->name) }}" required maxlength="120" autofocus>
                    @error('name')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="i-category">Category</label>
                    <select id="i-category" name="category_id" class="field @error('category_id') border-danger @enderror" required>
                        <option value="" disabled @selected(! old('category_id', $item->category_id))>Choose a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }}{{ $category->isActive() ? '' : ' (hidden)' }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="i-price">Price <span class="font-normal text-ink-faint">(usual)</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-medium text-ink-faint">{{ $settings->currency }}</span>
                        <input id="i-price" name="price" type="number" inputmode="decimal" min="0" step="0.01" class="field pl-12 tabular-nums @error('price') border-danger @enderror"
                               value="{{ old('price', $item->price) }}" placeholder="0.00">
                    </div>
                    <p class="mt-1 text-xs text-ink-faint">Leave empty until it's set: guests see "Ask for the price".</p>
                    @error('price')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2" x-data="{ count: @js(mb_strlen((string) old('description', $item->description))) }">
                    <div class="flex items-baseline justify-between">
                        <label class="label" for="i-description">Description</label>
                        <span class="text-xs tabular-nums text-ink-faint"><span x-text="count"></span>/2000</span>
                    </div>
                    <textarea id="i-description" name="description" rows="5" maxlength="2000" class="field @error('description') border-danger @enderror"
                              placeholder="What's in it, how it's made. The first lines show on the menu card; guests see it all when they open the item."
                              @input="count = $event.target.value.length">{{ old('description', $item->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Photo" subtitle="Shown on the card and, larger, when a guest opens the item. Landscape photos (4:3) look best.">
            @include('admin.digital-menu.partials.image-field', ['name' => 'image', 'label' => 'Food photo', 'current' => $item->imageUrl(), 'remove' => 'remove_image', 'box' => 'aspect-[4/3] w-48'])
        </x-dashboard.card>
    </div>

    <div class="space-y-5">
        <x-dashboard.card title="On the menu">
            <div class="space-y-4">
                <label class="flex items-start gap-3">
                    <input type="checkbox" name="is_available" value="1" class="mt-0.5 rounded border-line-strong text-accent focus:ring-accent/30" @checked(old('is_available', $editing ? $item->is_available : true))>
                    <span><span class="block font-medium text-ink">Available</span><span class="text-xs text-ink-faint">Untick to take it off every branch's menu. For one branch only, use Branch menus.</span></span>
                </label>
                <label class="flex items-start gap-3">
                    <input type="checkbox" name="is_featured" value="1" class="mt-0.5 rounded border-line-strong text-accent focus:ring-accent/30" @checked(old('is_featured', $item->is_featured))>
                    <span><span class="block font-medium text-ink">Featured</span><span class="text-xs text-ink-faint">Shown among the highlights at the top of the menu.</span></span>
                </label>
                <fieldset>
                    <legend class="label">Dietary marks</legend>
                    <div class="flex flex-wrap gap-x-4 gap-y-2">
                        @foreach (\App\Models\MenuItem::MARKS as $key => $label)
                            <label class="inline-flex items-center gap-2 text-sm text-ink">
                                <input type="checkbox" name="dietary[]" value="{{ $key }}" class="rounded border-line-strong text-accent focus:ring-accent/30" @checked(in_array($key, old('dietary', $item->dietary ?? []), true))>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-1 text-xs text-ink-faint">Shown as small labels on the guest menu, as on the printed menus.</p>
                    @error('dietary.*')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </fieldset>
                <div>
                    <label class="label" for="i-sort">Position in its category</label>
                    <input id="i-sort" name="sort_order" type="number" min="0" max="65535" class="field w-28 @error('sort_order') border-danger @enderror" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                    <p class="mt-1 text-xs text-ink-faint">Lower numbers come first; equal numbers sort by name.</p>
                    @error('sort_order')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                </div>
            </div>
        </x-dashboard.card>

        @include('admin.digital-menu.partials.branch-checkboxes', ['model' => $item, 'hint' => 'Where it is served. It shows only where its category is shown too; set branch prices in Branch menus.'])

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('admin.digital-menu.items.index') }}" class="btn-ghost">Cancel</a>
            <button class="btn-primary" :disabled="saving">
                <span x-show="saving" x-cloak class="inline-flex"><x-dashboard.icon name="loader-circle" class="animate-spin" /></span>
                <span x-show="!saving" class="inline-flex"><x-dashboard.icon name="check" /></span>
                <span x-text="saving ? 'Saving…' : @js($editing ? 'Save changes' : 'Add item')">{{ $editing ? 'Save changes' : 'Add item' }}</span>
            </button>
        </div>
    </div>
</form>
@endsection
