<?php

namespace App\Actions;

use App\Enums\ItemRequestStatus;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\ItemRequest;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ApproveItemRequestAction
{
    /**
     * @throws InsufficientStockException
     */
    public function handle(ItemRequest $itemRequest, User $approver): void
    {
        DB::transaction(function () use ($itemRequest, $approver): void {
            $itemRequest->load('lines.item');

            foreach ($itemRequest->lines as $line) {
                $item = $line->item;

                if ($item->quantity < $line->quantity) {
                    throw new InsufficientStockException($item, $line->quantity);
                }

                $item->decrement('quantity', $line->quantity);

                StockMovement::create([
                    'item_id' => $item->id,
                    'type' => StockMovementType::Out,
                    'quantity' => $line->quantity,
                    'item_request_id' => $itemRequest->id,
                    'department_id' => $itemRequest->department_id,
                    'performed_by' => $approver->id,
                    'note' => "Approved request #{$itemRequest->id}",
                    'moved_at' => now(),
                ]);
            }

            $itemRequest->update([
                'status' => ItemRequestStatus::Approved,
                'decided_by' => $approver->id,
                'decided_at' => now(),
            ]);
        });
    }
}
