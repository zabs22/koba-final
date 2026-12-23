<?php

namespace App\Models;

use App\Support\DigitalMenu\MenuImages;
use Illuminate\Database\Eloquent\Model;

/**
 * The restaurant's details on the QR digital menu. One row, created on first use.
 */
class RestaurantSetting extends Model
{
    /** Currencies offered in the settings form. */
    public const CURRENCIES = ['ETB' => 'ETB — Ethiopian Birr', 'USD' => 'USD — US Dollar', 'EUR' => 'EUR — Euro'];

    protected $fillable = ['restaurant_name', 'logo', 'description', 'address', 'phone', 'email', 'currency', 'banner_image'];

    public static function current(): self
    {
        return static::query()->oldest('id')->first()
            ?? static::create(['restaurant_name' => 'KOBA Patisserie & Bakery', 'currency' => 'ETB']);
    }

    /** "ETB 1,250" or "ETB 85.50". */
    /** Shown instead of a price when an item has none yet. */
    public const NO_PRICE = 'Ask for the price';

    public function formatPrice(float|string|null $amount): string
    {
        if ($amount === null || $amount === '') {
            return self::NO_PRICE;
        }
        $amount = (float) $amount;
        $decimals = fmod($amount, 1.0) == 0.0 ? 0 : 2;

        return $this->currency.' '.number_format($amount, $decimals);
    }

    public function logoUrl(): ?string
    {
        return MenuImages::url($this->logo);
    }

    public function bannerUrl(): ?string
    {
        return MenuImages::url($this->banner_image);
    }
}
