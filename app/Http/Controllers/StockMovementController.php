<?php

namespace App\Http\Controllers;

use App\Enums\StockMovementType;
use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(StockMovement::class, 'stock_movement');
    }

    public function index(): View
    {
        $stockMovements = StockMovement::query()
            ->with(['item', 'department', 'performedBy'])
            ->when(request('type'), fn ($query, $type) => $query->where('type', $type))
            ->orderBy(...$this->resolveSort(['quantity', 'moved_at'], 'moved_at', 'desc'))
            ->paginate(15)
            ->withQueryString();

        return view('stock-movements.index', [
            'stockMovements' => $stockMovements,
            'types' => StockMovementType::cases(),
        ]);
    }

    public function create(): View
    {
        return view('stock-movements.create', [
            'items' => Item::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreStockMovementRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $stockMovement = StockMovement::create([
                ...$request->validated(),
                'type' => StockMovementType::In,
                'performed_by' => auth()->id(),
            ]);

            Item::query()->whereKey($stockMovement->item_id)->increment('quantity', $stockMovement->quantity);
        });

        return redirect()->route('admin.stock-movements.index')->with('success', 'Stock movement recorded.');
    }

    public function show(StockMovement $stock_movement): View
    {
        $stock_movement->load(['item', 'itemRequest', 'department', 'performedBy']);

        return view('stock-movements.show', ['stockMovement' => $stock_movement]);
    }
}
