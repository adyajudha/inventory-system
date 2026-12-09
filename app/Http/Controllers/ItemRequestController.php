<?php

namespace App\Http\Controllers;

use App\Actions\ApproveItemRequestAction;
use App\Enums\ItemRequestStatus;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\ItemRequestAlreadyDecidedException;
use App\Http\Requests\RejectItemRequestRequest;
use App\Http\Requests\StoreItemRequestRequest;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Notifications\ItemRequestDecided;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemRequestController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $this->authorize('viewAny', ItemRequest::class);

        $visibleRequests = fn () => ItemRequest::query()
            ->when($user->hasRole('employee'), fn ($query) => $query->where('user_id', $user->id));

        // Approvers land on the pending queue; everyone else sees all their requests.
        $defaultStatus = $user->can('Approve:ItemRequest') ? ItemRequestStatus::Pending->value : 'all';
        $statusFilters = ['all', ...array_column(ItemRequestStatus::cases(), 'value')];
        $status = in_array(request('status'), $statusFilters, true) ? request('status') : $defaultStatus;

        $itemRequests = $visibleRequests()
            ->withCount('lines')
            ->with(['user', 'department', 'decidedBy'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->orderBy(...$this->resolveSort(['id', 'requested_at'], 'id', 'desc'))
            ->paginate(15)
            ->withQueryString();

        $statusCounts = $visibleRequests()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('item-requests.index', [
            'itemRequests' => $itemRequests,
            'status' => $status,
            'statusFilters' => $statusFilters,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', ItemRequest::class);

        return view('item-requests.create', [
            'items' => Item::query()->with('unitOfMeasure')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreItemRequestRequest $request): RedirectResponse
    {
        $this->authorize('create', ItemRequest::class);

        $data = $request->validated();

        $itemRequest = DB::transaction(function () use ($data) {
            $itemRequest = ItemRequest::create([
                'user_id' => auth()->id(),
                'department_id' => auth()->user()->department_id,
                'status' => ItemRequestStatus::Pending,
                'requested_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            $itemRequest->lines()->createMany($data['lines']);

            return $itemRequest;
        });

        return redirect()->route('admin.item-requests.show', $itemRequest)->with('success', 'Item request submitted.');
    }

    public function show(ItemRequest $item_request): View
    {
        $user = auth()->user();

        if ($user->hasRole('employee') && $item_request->user_id !== $user->id) {
            abort(404);
        }

        $this->authorize('view', $item_request);

        $item_request->load(['user', 'department', 'decidedBy', 'lines.item.unitOfMeasure']);

        $canDecide = $item_request->status === ItemRequestStatus::Pending && $user->can('Approve:ItemRequest');

        return view('item-requests.show', [
            'itemRequest' => $item_request,
            'canDecide' => $canDecide,
            'shortLinesCount' => $canDecide
                ? $item_request->lines->filter(fn ($line) => $line->item->quantity < $line->quantity)->count()
                : 0,
            'approvalSummary' => $canDecide ? $this->approvalSummary($item_request) : '',
        ]);
    }

    public function approve(ItemRequest $item_request, ApproveItemRequestAction $action): RedirectResponse
    {
        abort_unless(auth()->user()->can('Approve:ItemRequest'), 403);

        if ($item_request->status !== ItemRequestStatus::Pending) {
            return back()->with('error', 'This request has already been decided.');
        }

        try {
            $action->handle($item_request, auth()->user());
        } catch (InsufficientStockException $e) {
            return back()->with('error', 'Insufficient stock: '.$e->getMessage());
        } catch (ItemRequestAlreadyDecidedException) {
            return back()->with('error', 'This request has already been decided.');
        }

        $this->notifyRequester($item_request);

        return back()->with('success', 'Request approved.');
    }

    public function reject(RejectItemRequestRequest $request, ItemRequest $item_request): RedirectResponse
    {
        abort_unless(auth()->user()->can('Approve:ItemRequest'), 403);

        $rejectedCount = ItemRequest::query()
            ->whereKey($item_request->id)
            ->where('status', ItemRequestStatus::Pending)
            ->update([
                'status' => ItemRequestStatus::Rejected,
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'decision_notes' => $request->validated('decision_notes'),
                'updated_at' => now(),
            ]);

        if ($rejectedCount === 0) {
            return back()->with('error', 'This request has already been decided.');
        }

        $this->notifyRequester($item_request);

        return back()->with('warning', 'Request rejected.');
    }

    /**
     * One-line summary shown in the approval dialog, e.g. "Employee (Warehouse) asked for 3 box Copy paper. ...".
     */
    private function approvalSummary(ItemRequest $itemRequest): string
    {
        $lines = $itemRequest->lines
            ->map(fn ($line) => "{$line->quantity} {$line->item->unitOfMeasure->name} {$line->item->name}")
            ->implode(', ');

        return "{$itemRequest->user->name} ({$itemRequest->department->name}) asked for {$lines}. These quantities will be taken from stock.";
    }

    /**
     * Tell the requester about the decision, unless they decided their own request
     * or notifications are switched off (config/features.php).
     */
    private function notifyRequester(ItemRequest $itemRequest): void
    {
        if (! config('features.notifications')) {
            return;
        }

        $itemRequest->refresh()->load(['user', 'decidedBy']);

        if ($itemRequest->decided_by === $itemRequest->user_id) {
            return;
        }

        $itemRequest->user->notify(new ItemRequestDecided($itemRequest));
    }
}
