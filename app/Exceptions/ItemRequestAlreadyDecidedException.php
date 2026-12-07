<?php

namespace App\Exceptions;

use App\Models\ItemRequest;
use RuntimeException;

class ItemRequestAlreadyDecidedException extends RuntimeException
{
    public function __construct(public readonly ItemRequest $itemRequest)
    {
        parent::__construct("Item request #{$itemRequest->id} has already been decided.");
    }
}
