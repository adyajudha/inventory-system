<?php

namespace App\Filament\Resources\StockMovements\Pages;

use App\Enums\StockMovementType;
use App\Filament\Resources\StockMovements\StockMovementResource;
use App\Models\Item;
use Filament\Resources\Pages\CreateRecord;

class CreateStockMovement extends CreateRecord
{
    protected static string $resource = StockMovementResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = StockMovementType::In;
        $data['performed_by'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        Item::query()
            ->whereKey($this->record->item_id)
            ->increment('quantity', $this->record->quantity);
    }
}
