<?php

namespace App\Http\Controllers;

use App\Enums\ItemRequestStatus;
use App\Http\Requests\ReportFilterRequest;
use App\Models\Department;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Item request report for a period: totals per status, quantities issued
     * per item and per department, and the matching requests.
     */
    public function __invoke(ReportFilterRequest $request): View
    {
        [$from, $to] = $request->period();
        $departmentId = $request->validated('department_id');
        $status = $request->validated('status');

        $statusCounts = $this->requestsInPeriod($from, $to, $departmentId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $itemRequests = $this->requestsInPeriod($from, $to, $departmentId)
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->with(['user', 'department', 'decidedBy'])
            ->withCount('lines')
            ->latest('requested_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'departmentId' => $departmentId,
            'status' => $status,
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'statusCounts' => $statusCounts,
            'itemsIssued' => $this->itemsIssued($from, $to, $departmentId),
            'issuedByDepartment' => $this->issuedByDepartment($from, $to, $departmentId),
            'itemRequests' => $itemRequests,
        ]);
    }

    private function requestsInPeriod(Carbon $from, Carbon $to, ?int $departmentId): Builder
    {
        return ItemRequest::query()
            ->whereBetween('requested_at', [$from, $to])
            ->when($departmentId, fn (Builder $query) => $query->where('department_id', $departmentId));
    }

    /**
     * Lines of approved requests in the period, joined to the request and item.
     */
    private function approvedLines(Carbon $from, Carbon $to, ?int $departmentId): Builder
    {
        return ItemRequestLine::query()
            ->join('item_requests', 'item_requests.id', '=', 'item_request_lines.item_request_id')
            ->where('item_requests.status', ItemRequestStatus::Approved->value)
            ->whereBetween('item_requests.requested_at', [$from, $to])
            ->when($departmentId, fn (Builder $query) => $query->where('item_requests.department_id', $departmentId));
    }

    private function itemsIssued(Carbon $from, Carbon $to, ?int $departmentId): Collection
    {
        return $this->approvedLines($from, $to, $departmentId)
            ->join('items', 'items.id', '=', 'item_request_lines.item_id')
            ->join('categories', 'categories.id', '=', 'items.category_id')
            ->join('unit_of_measures', 'unit_of_measures.id', '=', 'items.unit_of_measure_id')
            ->selectRaw('items.id, items.name, items.sku, items.quantity as stock, categories.name as category, unit_of_measures.name as unit, SUM(item_request_lines.quantity) as total_issued')
            ->groupBy('items.id', 'items.name', 'items.sku', 'items.quantity', 'categories.name', 'unit_of_measures.name')
            ->orderByDesc('total_issued')
            ->orderBy('items.name')
            ->get();
    }

    private function issuedByDepartment(Carbon $from, Carbon $to, ?int $departmentId): Collection
    {
        return $this->approvedLines($from, $to, $departmentId)
            ->join('departments', 'departments.id', '=', 'item_requests.department_id')
            ->selectRaw('departments.name as department, COUNT(DISTINCT item_requests.id) as requests, SUM(item_request_lines.quantity) as total_issued')
            ->groupBy('departments.name')
            ->orderByDesc('total_issued')
            ->get();
    }
}
