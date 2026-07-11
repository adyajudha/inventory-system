<?php

namespace App\Observers;

use App\Filament\Resources\ItemRequests\ItemRequestResource;
use App\Models\ItemRequest;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Spatie\Permission\Models\Permission;

class ItemRequestObserver
{
    /**
     * Handle the ItemRequest "created" event.
     */
    public function created(ItemRequest $itemRequest): void
    {
        if (! Permission::where('name', 'Approve:ItemRequest')->exists()) {
            return;
        }

        $recipients = User::permission('Approve:ItemRequest')->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::make()
            ->title('New item request submitted')
            ->body("{$itemRequest->user->name} submitted request #{$itemRequest->id}")
            ->icon('heroicon-o-inbox-arrow-down')
            ->actions([
                Action::make('view')
                    ->button()
                    ->url(ItemRequestResource::getUrl('view', ['record' => $itemRequest]))
                    ->markAsRead(),
            ])
            ->sendToDatabase($recipients);
    }
}
