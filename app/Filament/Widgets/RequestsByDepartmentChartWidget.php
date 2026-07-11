<?php

namespace App\Filament\Widgets;

use App\Enums\StockMovementType;
use App\Models\StockMovement;
use Filament\Widgets\ChartWidget;

class RequestsByDepartmentChartWidget extends ChartWidget
{
    protected ?string $heading = 'Quantity Issued by Department';

    public static function canView(): bool
    {
        return auth()->user()->can('ViewAny:StockMovement');
    }

    protected function getData(): array
    {
        $totals = StockMovement::query()
            ->join('departments', 'departments.id', '=', 'stock_movements.department_id')
            ->where('stock_movements.type', StockMovementType::Out->value)
            ->selectRaw('departments.name as department, SUM(stock_movements.quantity) as total')
            ->groupBy('departments.name')
            ->orderByDesc('total')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Quantity issued',
                    'data' => $totals->pluck('total'),
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => $totals->pluck('department'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
