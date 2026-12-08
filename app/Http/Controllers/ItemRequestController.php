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
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemRequestController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $this->authorize('viewAny', ItemRequest::class);

        $itemRequests = ItemRequest::query()
            ->withCount('lines')
            ->with(['user', 'department', 'decidedBy'])
            ->when($user->hasRole('employee'), fn ($query) => $query->where('user_id', $user->id))
            ->orderBy(...$this->resolveSort(['id', 'requested_at'], 'id', 'desc'))
            ->paginate(15)
            ->withQueryString();

        return view('item-requests.index', compact('itemRequests'));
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

        $item_request->load(['user', 'department', 'decidedBy', 'lines.item']);

        return view('item-requests.show', [
            'itemRequest' => $item_request,
            'canDecide' => $item_request->status === ItemRequestStatus::Pending && $user->can('Approve:ItemRequest'),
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

        return back()->with('warning', 'Request rejected.');
    }
}
