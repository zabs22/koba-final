<?php

namespace App\Models;

use App\Support\DigitalMenu\MenuImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A section of the QR digital menu (Breakfast, Hot Drinks, ...).
 * Inactive categories, and the items in them, are hidden from the public menu.
 * A branch shows the category only when it has a MenuCategoryBranch row.
 */
class MenuCategory extends Model
{
    use HasFactory;

    public const ACTIVE = 'active';

    public const INACTIVE = 'inactive';

    protected $fillable = ['name', 'description', 'image', 'sort_order', 'status'];

    protected $attributes = ['status' => self::ACTIVE, 'sort_order' => 0];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'category_id');
    }

    /** The branches that show this category. */
    public function branchLinks(): HasMany
    {
        return $this->hasMany(MenuCategoryBranch::class, 'category_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('menu_categories.status', self::ACTIVE);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('menu_categories.sort_order')->orderBy('menu_categories.id');
    }

    public function isActive(): bool
    {
        return $this->status === self::ACTIVE;
    }

    public function imageUrl(): ?string
    {
        return MenuImages::url($this->image);
    }

    /** The next place at the end of the menu. */
    public static function nextSortOrder(): int
    {
        return (int) static::max('sort_order') + 1;
    }
}
