<?php

namespace Database\Factories;

use App\Enums\StockMovementType;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'type' => StockMovementType::In,
            'quantity' => fake()->numberBetween(1, 50),
            'performed_by' => User::factory(),
            'note' => fake()->optional()->sentence(),
            'moved_at' => now(),
        ];
    }
}
