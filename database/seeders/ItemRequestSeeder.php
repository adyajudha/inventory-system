<?php

namespace Database\Seeders;

use App\Actions\ApproveItemRequestAction;
use App\Enums\StockMovementType;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemRequestSeeder extends Seeder
{
    /**
     * Seed demo requests and stock movements so the dashboard charts have
     * real data to render during local testing.
     */
    public function run(): void
    {
        $employee = User::role('employee')->first();
        $admin = User::role('admin')->first();

        if (! $employee || ! $admin) {
            return;
        }

        // Exclude low-stock items so demo approvals never fail on insufficient stock.
        $items = Item::query()->where('quantity', '>', 5)->inRandomOrder()->limit(10)->get();

        if ($items->isEmpty()) {
            return;
        }

        $items->take(5)->each(function (Item $item) use ($admin) {
            $quantity = fake()->numberBetween(10, 30);

            StockMovement::create([
                'item_id' => $item->id,
                'type' => StockMovementType::In,
                'quantity' => $quantity,
                'performed_by' => $admin->id,
                'note' => 'Initial stock receipt',
                'moved_at' => now()->subDays(fake()->numberBetween(1, 20)),
            ]);

            $item->increment('quantity', $quantity);
        });

        for ($i = 0; $i < 4; $i++) {
            $itemRequest = ItemRequest::factory()->create([
                'user_id' => $employee->id,
                'department_id' => $employee->department_id,
            ]);

            ItemRequestLine::factory()->create([
                'item_request_id' => $itemRequest->id,
                'item_id' => $items->random()->id,
                'quantity' => fake()->numberBetween(1, 3),
            ]);

            app(ApproveItemRequestAction::class)->handle($itemRequest->fresh(), $admin);
        }

        ItemRequest::factory(2)
            ->create([
                'user_id' => $employee->id,
                'department_id' => $employee->department_id,
            ])
            ->each(function (ItemRequest $itemRequest) use ($items) {
                ItemRequestLine::factory()->create([
                    'item_request_id' => $itemRequest->id,
                    'item_id' => $items->random()->id,
                    'quantity' => fake()->numberBetween(1, 3),
                ]);
            });
    }
}
