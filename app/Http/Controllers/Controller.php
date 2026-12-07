<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests;

    /**
     * Resolve the `sort` and `direction` query parameters against an allow-list,
     * falling back to the defaults when either value is missing or not allowed.
     *
     * @param  array<int, string>  $sortableColumns
     * @return array{0: string, 1: 'asc'|'desc'}
     */
    protected function resolveSort(array $sortableColumns, string $defaultColumn, string $defaultDirection = 'asc'): array
    {
        $column = request()->query('sort');
        $direction = strtolower((string) request()->query('direction'));

        return [
            in_array($column, $sortableColumns, true) ? $column : $defaultColumn,
            in_array($direction, ['asc', 'desc'], true) ? $direction : $defaultDirection,
        ];
    }
}
