<?php

namespace App\Models;

use App\Support\DigitalMenu\MenuImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A dish or drink on the QR digital menu. Display only: never orderable.
 * One shared record; each branch that serves it has a MenuItemBranch row with
 * its own price and availability. is_available here switches it off everywhere.
 */
class MenuItem extends Model
{
    use HasFactory;

    /** Dietary marks, as the printed menus use them: key => label. */
    public const MARKS = ['dairy' => 'Dairy', 'fasting' => 'Fasting', 'nuts' => 'Nuts', 'seafood' => 'Seafood', 'vegetarian' => 'Vegetarian'];

    protected $fillable = ['category_id', 'name', 'description', 'price', 'dietary', 'image', 'is_available', 'is_featured', 'sort_order'];

    protected $attributes = ['is_available' => true, 'is_featured' => false, 'sort_order' => 0];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'dietary' => 'array',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    /** The branches that serve this item, with their price and availability. */
    public function branchLinks(): HasMany
    {
        return $this->hasMany(MenuItemBranch::class, 'item_id');
    }

    /**
     * The price at the branch the item was loaded for (BranchMenu adds branch_price),
     * otherwise the item's own price; null when neither is set yet.
     */
    public function displayPrice(): ?string
    {
        $price = $this->getAttribute('branch_price') ?? $this->price;

        return $price === null ? null : (string) $price;
    }

    /** The item's dietary marks as labels, in the menus' order. */
    public function dietaryLabels(): array
    {
        $have = $this->dietary ?? [];

        return array_values(array_filter(self::MARKS, fn ($key) => in_array($key, $have, true), ARRAY_FILTER_USE_KEY));
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('menu_items.sort_order')->orderBy('menu_items.name');
    }

    public function imageUrl(): ?string
    {
        return MenuImages::url($this->image);
    }
}
