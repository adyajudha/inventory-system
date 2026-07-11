<?php

namespace App\Filament\Widgets;

use App\Enums\StockMovementType;
use App\Models\StockMovement;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class StockMovementChartWidget extends ChartWidget
{
    protected ?string $heading = 'Stock In/Out (last 30 days)';

    public static function canView(): bool
    {
        return auth()->user()->can('ViewAny:StockMovement');
    }

    protected function getData(): array
    {
        $days = collect(range(0, 29))
            ->map(fn (int $daysAgo) => now()->subDays($daysAgo)->toDateString())
            ->reverse()
            ->values();

        $movements = StockMovement::query()
            ->selectRaw('DATE(moved_at) as day, type, SUM(quantity) as total')
            ->where('moved_at', '>=', now()->subDays(30)->startOfDay())
            ->groupBy('day', 'type')
            ->get()
            ->groupBy(fn (StockMovement $row) => $row->type instanceof StockMovementType ? $row->type->value : $row->type);

        $seriesFor = fn (StockMovementType $type) => $days->map(
            fn (string $day) => (int) $movements->get($type->value, collect())
                ->firstWhere('day', $day)
                ?->total ?? 0
        );

        return [
            'datasets' => [
                [
                    'label' => 'In',
                    'data' => $seriesFor(StockMovementType::In),
                    'borderColor' => '#22c55e',
                ],
                [
                    'label' => 'Out',
                    'data' => $seriesFor(StockMovementType::Out),
                    'borderColor' => '#ef4444',
                ],
            ],
            'labels' => $days->map(fn (string $day) => Carbon::parse($day)->format('M j'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
