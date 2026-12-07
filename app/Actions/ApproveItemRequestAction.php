<?php

namespace App\Actions;

use App\Enums\ItemRequestStatus;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\ItemRequestAlreadyDecidedException;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ApproveItemRequestAction
{
    /**
     * Approve a pending request and deduct its stock in one transaction.
     *
     * The request row and every requested item row are locked first, so two
     * concurrent approvals cannot both pass the status or stock checks. Stock
     * is checked against the total requested per item, which covers requests
     * that list the same item on more than one line.
     *
     * @throws InsufficientStockException
     * @throws ItemRequestAlreadyDecidedException
     */
    public function handle(ItemRequest $itemRequest, User $approver): void
    {
        DB::transaction(function () use ($itemRequest, $approver): void {
            $lockedRequest = ItemRequest::query()->lockForUpdate()->findOrFail($itemRequest->id);

            if ($lockedRequest->status !== ItemRequestStatus::Pending) {
                throw new ItemRequestAlreadyDecidedException($lockedRequest);
            }

            $lines = $lockedRequest->lines()->get();
            $requestedPerItem = $lines->groupBy('item_id')->map->sum('quantity');

            $items = Item::query()
                ->whereKey($requestedPerItem->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requestedPerItem as $itemId => $requestedQuantity) {
                $item = $items[$itemId];

                if ($item->quantity < $requestedQuantity) {
                    throw new InsufficientStockException($item, $requestedQuantity);
                }
            }

            foreach ($lines as $line) {
                $items[$line->item_id]->decrement('quantity', $line->quantity);

                StockMovement::create([
                    'item_id' => $line->item_id,
                    'type' => StockMovementType::Out,
                    'quantity' => $line->quantity,
                    'item_request_id' => $lockedRequest->id,
                    'department_id' => $lockedRequest->department_id,
                    'performed_by' => $approver->id,
                    'note' => "Approved request #{$lockedRequest->id}",
                    'moved_at' => now(),
                ]);
            }

            $lockedRequest->update([
                'status' => ItemRequestStatus::Approved,
                'decided_by' => $approver->id,
                'decided_at' => now(),
            ]);
        });

        $itemRequest->refresh();
    }
}
