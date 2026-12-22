<?php

namespace App\Http\Controllers\Admin\DigitalMenu;

use App\Http\Controllers\Controller;
use App\Models\RestaurantSetting;
use App\Support\DigitalMenu\MenuImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** QR digital menu: the restaurant's name, logo, banner, contact details and currency. */
class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.digital-menu.settings', ['settings' => RestaurantSetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = RestaurantSetting::current();

        $data = $request->validate([
            'restaurant_name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-\s]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'currency' => ['required', Rule::in(array_keys(RestaurantSetting::CURRENCIES))],
            'logo' => MenuImages::RULES,
            'banner_image' => MenuImages::RULES,
            'remove_logo' => ['nullable', 'boolean'],
            'remove_banner_image' => ['nullable', 'boolean'],
        ], [
            'phone.regex' => 'The phone number may only contain digits, spaces, +, - and brackets.',
        ]);

        $data['logo'] = MenuImages::replace($request->file('logo'), $settings->logo, 'brand', $request->boolean('remove_logo'));
        $data['banner_image'] = MenuImages::replace($request->file('banner_image'), $settings->banner_image, 'brand', $request->boolean('remove_banner_image'));

        $settings->update(collect($data)->except(['remove_logo', 'remove_banner_image'])->all());

        return back()->with('status', 'Restaurant details saved.');
    }
}
