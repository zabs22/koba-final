<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A menu item served at one branch, with that branch's price (null: the item's
 * own price) and availability. branch_key is a DemoDataService branch key.
 */
class MenuItemBranch extends Model
{
    protected $table = 'menu_item_branch';

    protected $fillable = ['item_id', 'branch_key', 'price', 'is_available'];

    protected $attributes = ['is_available' => true];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'is_available' => 'boolean'];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'item_id');
    }
}
