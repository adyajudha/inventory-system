<?php

namespace App\Filament\Resources\Items\Pages;

use App\Filament\Resources\Items\ItemResource;
use App\Models\Item;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListItems extends ListRecords
{
    protected static string $resource = ItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function mount(): void
    {
        parent::mount();

        $lowStockCount = Item::query()->lowStock()->count();

        if ($lowStockCount > 0) {
            Notification::make()
                ->warning()
                ->title("{$lowStockCount} item(s) at or below minimum stock")
                ->send();
        }
    }
}
