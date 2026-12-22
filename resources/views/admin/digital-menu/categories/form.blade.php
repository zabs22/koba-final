@extends('layouts.admin')

@php($editing = $category->exists)
@section('title', $editing ? 'Edit '.$category->name : 'Add category')

@section('content')
<x-dashboard.page-header :title="$editing ? $category->name : 'Add category'"
    :breadcrumbs="['QR menu' => route('admin.digital-menu.items.index'), 'Categories' => route('admin.digital-menu.categories.index'), ($editing ? 'Edit' : 'Add') => null]" />

@include('admin.digital-menu.partials.flash')

<form method="POST" enctype="multipart/form-data" novalidate
      action="{{ $editing ? route('admin.digital-menu.categories.update', $category) : route('admin.digital-menu.categories.store') }}"
      x-data="{ saving: false }" @submit="saving = true" class="max-w-3xl space-y-5">
    @csrf
    @if ($editing) @method('PUT') @endif

    @if ($errors->any())
        <div class="rounded-lg border border-danger/30 bg-danger-soft px-4 py-3 text-[13px] text-danger" role="alert">Please check the highlighted fields.</div>
    @endif

    <x-dashboard.card title="Category">
        <div class="grid gap-4">
            <div>
                <label class="label" for="c-name">Name</label>
                <input id="c-name" name="name" class="field @error('name') border-danger @enderror" value="{{ old('name', $category->name) }}" required maxlength="80" placeholder="e.g. Breakfast" autofocus>
                @error('name')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="c-description">Description <span class="font-normal text-ink-faint">(optional)</span></label>
                <textarea id="c-description" name="description" rows="3" maxlength="500" class="field @error('description') border-danger @enderror"
                          placeholder="A line shown under the category heading on the menu.">{{ old('description', $category->description) }}</textarea>
                @error('description')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <fieldset>
                <legend class="label">Visibility</legend>
                <div class="flex flex-wrap gap-4">
                    @foreach ([\App\Models\MenuCategory::ACTIVE => ['Active', 'Shown on the menu'], \App\Models\MenuCategory::INACTIVE => ['Inactive', 'Hidden, with its items']] as $value => [$label, $hint])
                        <label class="flex items-start gap-2">
                            <input type="radio" name="status" value="{{ $value }}" class="mt-0.5 border-line-strong text-accent focus:ring-accent/30" @checked(old('status', $category->status ?? 'active') === $value)>
                            <span><span class="block text-[13.5px] font-medium text-ink">{{ $label }}</span><span class="text-xs text-ink-faint">{{ $hint }}</span></span>
                        </label>
                    @endforeach
                </div>
                @error('status')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </fieldset>
        </div>
    </x-dashboard.card>

    <x-dashboard.card title="Image" subtitle="Optional. Shown as the category's small picture in the menu's category bar.">
        @include('admin.digital-menu.partials.image-field', ['name' => 'image', 'label' => 'Category image', 'current' => $category->imageUrl(), 'remove' => 'remove_image', 'box' => 'aspect-square w-28'])
    </x-dashboard.card>

    @include('admin.digital-menu.partials.branch-checkboxes', ['model' => $category, 'hint' => 'The branches whose menu shows this category.'])

    <div class="flex items-center justify-end gap-2">
        <a href="{{ route('admin.digital-menu.categories.index') }}" class="btn-ghost">Cancel</a>
        @include('admin.digital-menu.partials.save-button', ['label' => $editing ? 'Save changes' : 'Add category'])
    </div>
</form>
@endsection
