<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use App\Models\UnitOfMeasure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'unit_of_measure_id' => UnitOfMeasure::factory(),
            'name' => fake()->unique()->words(3, true),
            'sku' => fake()->unique()->bothify('SKU-#####'),
            'quantity' => fake()->numberBetween(0, 200),
            'minimum_quantity' => fake()->numberBetween(5, 20),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn () => [
            'quantity' => fake()->numberBetween(0, 4),
            'minimum_quantity' => 10,
        ]);
    }
}
