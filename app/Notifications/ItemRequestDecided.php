<?php

namespace App\Notifications;

use App\Enums\ItemRequestStatus;
use App\Models\ItemRequest;
use Illuminate\Notifications\Notification;

/**
 * Tells the requester that their item request was approved or rejected.
 */
class ItemRequestDecided extends Notification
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
     * @return array{title: string, body: string, url: string}
     */
    public function toDatabase(object $notifiable): array
    {
        $isApproved = $this->itemRequest->status === ItemRequestStatus::Approved;
        $decider = $this->itemRequest->decidedBy?->name ?? 'an approver';

        $body = $isApproved
            ? "Request #{$this->itemRequest->id} was approved by {$decider}."
            : "Request #{$this->itemRequest->id} was rejected by {$decider}: {$this->itemRequest->decision_notes}";

        return [
            'title' => $isApproved ? 'Your item request was approved' : 'Your item request was rejected',
            'body' => $body,
            'url' => route('admin.item-requests.show', $this->itemRequest),
        ];
    }
}
