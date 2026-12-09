<?php

namespace App\Http\Controllers;

use App\Enums\StockMovementType;
use App\Models\ContentBlock;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockMovement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $isEmployee = $user->hasRole('employee');
        $canViewStockMovements = $user->can('viewAny', StockMovement::class);

        $pendingRequestsQuery = ItemRequest::query()->pending();

        if ($isEmployee) {
            $pendingRequestsQuery->where('user_id', $user->id);
        }

        $stats = [
            'pendingRequestsLabel' => $isEmployee ? 'My pending requests' : 'Pending requests',
            'pendingRequestsCount' => $pendingRequestsQuery->count(),
        ];

        if (! $isEmployee) {
            $stats['totalItems'] = Item::query()->count();
            $stats['lowStockItems'] = Item::query()->lowStock()->count();
        }

        return view('dashboard', [
            'bannerBlock' => config('features.content_blocks') ? ContentBlock::findByKey('dashboard-banner') : null,
            'canViewReports' => $user->can('View:Report'),
            'isEmployee' => $isEmployee,
            'canViewStockMovements' => $canViewStockMovements,
            'stats' => $stats,
            'myRequests' => $isEmployee
                ? ItemRequest::query()->where('user_id', $user->id)->latest('requested_at')->latest('id')->limit(5)->get()
                : collect(),
            'requestsByDepartment' => $canViewStockMovements ? $this->requestsByDepartment() : collect(),
            'stockMovementSeries' => $canViewStockMovements ? $this->stockMovementSeries() : null,
        ]);
    }

    private function requestsByDepartment(): Collection
    {
        return StockMovement::query()
            ->join('departments', 'departments.id', '=', 'stock_movements.department_id')
            ->where('stock_movements.type', StockMovementType::Out->value)
            ->selectRaw('departments.name as department, SUM(stock_movements.quantity) as total')
            ->groupBy('departments.name')
            ->orderByDesc('total')
            ->get();
    }

    private function stockMovementSeries(): array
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
            fn (string $day) => (int) ($movements->get($type->value, collect())
                ->firstWhere('day', $day)
                ?->total ?? 0)
        );

        return [
            'labels' => $days->map(fn (string $day) => Carbon::parse($day)->format('M j'))->all(),
            'in' => $seriesFor(StockMovementType::In)->all(),
            'out' => $seriesFor(StockMovementType::Out)->all(),
        ];
    }
}
