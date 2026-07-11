<?php

namespace App\Filament\Resources\ItemRequests\Pages;

use App\Enums\ItemRequestStatus;
use App\Filament\Resources\ItemRequests\ItemRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateItemRequest extends CreateRecord
{
    protected static string $resource = ItemRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['department_id'] = auth()->user()->department_id;
        $data['status'] = ItemRequestStatus::Pending;
        $data['requested_at'] = now();

        return $data;
    }
}
