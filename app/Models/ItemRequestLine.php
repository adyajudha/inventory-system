<?php

namespace App\Models;

use Database\Factories\ItemRequestLineFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['item_request_id', 'item_id', 'quantity'])]
class ItemRequestLine extends Model
{
    /** @use HasFactory<ItemRequestLineFactory> */
    use HasFactory;

    public function itemRequest(): BelongsTo
    {
        return $this->belongsTo(ItemRequest::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
