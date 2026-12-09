<?php

namespace App\Observers;

use App\Models\ItemRequest;
use App\Models\User;
use App\Notifications\NewItemRequestSubmitted;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Permission;

class ItemRequestObserver
{
    /**
     * Handle the ItemRequest "created" event.
     */
    public function created(ItemRequest $itemRequest): void
    {
        if (! config('features.notifications')) {
            return;
        }

        if (! Permission::where('name', 'Approve:ItemRequest')->exists()) {
            return;
        }

        $recipients = User::permission('Approve:ItemRequest')->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new NewItemRequestSubmitted($itemRequest));
    }
}
