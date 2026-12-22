<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A menu category shown at one branch. branch_key is a DemoDataService branch key. */
class MenuCategoryBranch extends Model
{
    protected $table = 'menu_category_branch';

    protected $fillable = ['category_id', 'branch_key'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }
}
