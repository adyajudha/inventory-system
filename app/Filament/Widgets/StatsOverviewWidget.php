<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\ItemRequest;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        $isEmployee = $user->hasRole('employee');

        $pendingRequestsQuery = ItemRequest::query()->pending();

        if ($isEmployee) {
            $pendingRequestsQuery->where('user_id', $user->id);
        }

        $pendingRequestsCount = $pendingRequestsQuery->count();

        $stats = [];

        if (! $isEmployee) {
            $lowStockCount = Item::query()->lowStock()->count();

            $stats[] = Stat::make('Total items', Item::query()->count());
            $stats[] = Stat::make('Low stock items', $lowStockCount)
                ->color($lowStockCount > 0 ? 'danger' : 'success');
        }

        $stats[] = Stat::make($isEmployee ? 'My pending requests' : 'Pending requests', $pendingRequestsCount)
            ->color($pendingRequestsCount > 0 ? 'warning' : 'success');

        return $stats;
    }
}
