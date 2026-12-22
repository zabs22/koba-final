<?php

namespace Database\Factories;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MenuItem> */
class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    public function definition(): array
    {
        return [
            'category_id' => MenuCategory::factory(),
            'name' => ucfirst(fake()->words(2, true)),
            'description' => fake()->sentence(12),
            'price' => fake()->randomFloat(2, 40, 900),
            'is_available' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }

    public function unavailable(): static
    {
        return $this->state(['is_available' => false]);
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }
}
