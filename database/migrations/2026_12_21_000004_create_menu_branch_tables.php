<?php

use App\Services\Demo\DemoDataService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Branch-specific QR menus. Categories and items stay shared records; these
 * tables say which branch serves what, and at which price and availability.
 *
 * Branches are not database rows (they come from DemoDataService: lang/en/koba.php
 * plus the dashboard's branch edits), so branch_key holds the branch's key
 * ("kebena", "4-kilo", ...) without a foreign key.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_category_branch', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('menu_categories')->cascadeOnDelete();
            $table->string('branch_key', 64);
            $table->timestamps();

            $table->unique(['category_id', 'branch_key']);
            $table->index('branch_key');
        });

        Schema::create('menu_item_branch', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('menu_items')->cascadeOnDelete();
            $table->string('branch_key', 64);
            // Null: the item's own (default) price.
            $table->decimal('price', 10, 2)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->unique(['item_id', 'branch_key']);
            $table->index(['branch_key', 'is_available']);
        });

        // Existing records keep appearing: assign them to every current branch.
        $branches = array_keys(app(DemoDataService::class)->branches());
        $now = now();

        foreach (DB::table('menu_categories')->pluck('id') as $id) {
            DB::table('menu_category_branch')->insert(array_map(fn ($key) => [
                'category_id' => $id, 'branch_key' => $key, 'created_at' => $now, 'updated_at' => $now,
            ], $branches));
        }
        foreach (DB::table('menu_items')->pluck('id') as $id) {
            DB::table('menu_item_branch')->insert(array_map(fn ($key) => [
                'item_id' => $id, 'branch_key' => $key, 'price' => null, 'is_available' => true, 'created_at' => $now, 'updated_at' => $now,
            ], $branches));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_item_branch');
        Schema::dropIfExists('menu_category_branch');
    }
};
