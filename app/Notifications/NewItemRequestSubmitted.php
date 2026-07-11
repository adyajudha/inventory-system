<?php

namespace App\Notifications;

use App\Models\ItemRequest;
use Illuminate\Notifications\Notification;

class NewItemRequestSubmitted extends Notification
{
    public function __construct(private readonly ItemRequest $itemRequest) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'New item request submitted',
            'body' => "{$this->itemRequest->user->name} submitted request #{$this->itemRequest->id}",
            'url' => route('admin.item-requests.show', $this->itemRequest),
        ];
    }
}
