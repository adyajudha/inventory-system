<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemRequestLine>
 */
class ItemRequestLineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_request_id' => ItemRequest::factory(),
            'item_id' => Item::factory(),
            'quantity' => fake()->numberBetween(1, 10),
        ];
    }
}
