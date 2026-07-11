<?php

namespace Database\Factories;

use App\Enums\ItemRequestStatus;
use App\Models\Department;
use App\Models\ItemRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemRequest>
 */
class ItemRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'department_id' => Department::factory(),
            'status' => ItemRequestStatus::Pending,
            'requested_at' => now(),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => ItemRequestStatus::Approved,
            'decided_by' => User::factory(),
            'decided_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => ItemRequestStatus::Rejected,
            'decided_by' => User::factory(),
            'decided_at' => now(),
            'decision_notes' => fake()->sentence(),
        ]);
    }
}
