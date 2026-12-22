<?php

namespace Database\Factories;

use App\Models\MenuCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MenuCategory> */
class MenuCategoryFactory extends Factory
{
    protected $model = MenuCategory::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Breakfast', 'Appetizers', 'Main Courses', 'Traditional Food', 'Pizza', 'Burgers', 'Pasta', 'Desserts', 'Hot Drinks', 'Cold Drinks', 'Fresh Juices']),
            'description' => fake()->optional()->sentence(),
            'sort_order' => fake()->numberBetween(0, 20),
            'status' => MenuCategory::ACTIVE,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => MenuCategory::INACTIVE]);
    }
}
