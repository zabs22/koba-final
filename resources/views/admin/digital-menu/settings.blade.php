@extends('layouts.admin')

@section('title', 'Restaurant info')

@section('content')
<x-dashboard.page-header eyebrow="QR menu" title="Restaurant info" description="The name, logo, banner and contact details at the top and bottom of the QR menu, and the currency prices are shown in.">
    <x-slot:actions>
        <a href="{{ route('qr-menu') }}" target="_blank" rel="noopener" class="btn-secondary"><x-dashboard.icon name="external-link" /> View menu</a>
    </x-slot:actions>
</x-dashboard.page-header>

@include('admin.digital-menu.partials.tabs')
@include('admin.digital-menu.partials.flash')

<form method="POST" action="{{ route('admin.digital-menu.settings.update') }}" enctype="multipart/form-data" novalidate
      x-data="{ saving: false }" @submit="saving = true" class="max-w-3xl space-y-5">
    @csrf @method('PUT')

    @if ($errors->any())
        <div class="rounded-lg border border-danger/30 bg-danger-soft px-4 py-3 text-[13px] text-danger" role="alert">Please check the highlighted fields.</div>
    @endif

    <x-dashboard.card title="Restaurant">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="r-name">Restaurant name</label>
                <input id="r-name" name="restaurant_name" class="field @error('restaurant_name') border-danger @enderror" value="{{ old('restaurant_name', $settings->restaurant_name) }}" required maxlength="120">
                @error('restaurant_name')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="r-currency">Currency</label>
                <select id="r-currency" name="currency" class="field @error('currency') border-danger @enderror">
                    @foreach (\App\Models\RestaurantSetting::CURRENCIES as $code => $label)
                        <option value="{{ $code }}" @selected(old('currency', $settings->currency) === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('currency')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="r-description">Welcome text</label>
                <textarea id="r-description" name="description" rows="3" maxlength="1000" class="field @error('description') border-danger @enderror"
                          placeholder="A short introduction shown under the welcome heading.">{{ old('description', $settings->description) }}</textarea>
                @error('description')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
        </div>
    </x-dashboard.card>

    <x-dashboard.card title="Contact" subtitle="Shown at the foot of the menu. Leave blank to hide.">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="label" for="r-address">Address</label>
                <input id="r-address" name="address" class="field @error('address') border-danger @enderror" value="{{ old('address', $settings->address) }}" maxlength="255" placeholder="Bole Road, Addis Ababa">
                @error('address')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="r-phone">Phone</label>
                <input id="r-phone" name="phone" type="tel" class="field @error('phone') border-danger @enderror" value="{{ old('phone', $settings->phone) }}" maxlength="40" placeholder="+251 ...">
                @error('phone')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="r-email">Email</label>
                <input id="r-email" name="email" type="email" class="field @error('email') border-danger @enderror" value="{{ old('email', $settings->email) }}" maxlength="255">
                @error('email')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
        </div>
    </x-dashboard.card>

    <x-dashboard.card title="Logo and banner">
        <div class="grid gap-6">
            @include('admin.digital-menu.partials.image-field', ['name' => 'logo', 'label' => 'Logo', 'current' => $settings->logoUrl(), 'remove' => 'remove_logo', 'box' => 'aspect-square w-24 bg-white', 'fit' => 'object-contain p-2', 'help' => 'Square PNG with a transparent background works best. Without one, the KOBA logo is used.'])
            @include('admin.digital-menu.partials.image-field', ['name' => 'banner_image', 'label' => 'Menu banner', 'current' => $settings->bannerUrl(), 'remove' => 'remove_banner_image', 'box' => 'aspect-[16/7] w-64', 'help' => 'A wide food photograph behind the welcome heading (at least 1600 px wide). JPG, PNG or WebP, up to 5 MB.'])
        </div>
    </x-dashboard.card>

    <div class="flex items-center justify-end gap-2">
        @include('admin.digital-menu.partials.save-button', ['label' => 'Save details'])
    </div>
</form>
@endsection
