<?php

namespace App\Exceptions;

use App\Models\Item;
use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(public readonly Item $item, public readonly int $requestedQuantity)
    {
        parent::__construct(
            "Insufficient stock for \"{$item->name}\": requested {$requestedQuantity}, available {$item->quantity}."
        );
    }
}
