<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The dietary marks the printed menus use (dairy, fasting, nuts, seafood, vegetarian),
 * shown as small labels on the QR menu. A list of keys from MenuItem::MARKS.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->json('dietary')->nullable()->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn('dietary');
        });
    }
};
