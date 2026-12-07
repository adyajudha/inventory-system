<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\UnitOfMeasure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Item::class, 'item');
    }

    public function index(): View
    {
        $items = Item::query()
            ->with(['category', 'unitOfMeasure'])
            ->when(request('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")))
            ->when(request()->boolean('low_stock'), fn ($query) => $query->lowStock())
            ->orderBy(...$this->resolveSort(['name', 'quantity', 'minimum_quantity'], 'name', 'asc'))
            ->paginate(15)
            ->withQueryString();

        return view('items.index', [
            'items' => $items,
            'lowStockCount' => Item::query()->lowStock()->count(),
        ]);
    }

    public function create(): View
    {
        return view('items.create', $this->formOptions());
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        Item::create($request->validated());

        return redirect()->route('admin.items.index')->with('success', 'Item created.');
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'unitOfMeasure']);

        return view('items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        return view('items.edit', [...$this->formOptions(), 'item' => $item]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()->route('admin.items.index')->with('success', 'Item updated.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->stockMovements()->exists() || $item->requestLines()->exists()) {
            return back()->with('error', 'Item has stock history or item requests and cannot be deleted. Deactivate it instead.');
        }

        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'Item deleted.');
    }

    /**
     * @return array{categories: Collection, unitOfMeasures: Collection}
     */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->get(),
            'unitOfMeasures' => UnitOfMeasure::query()->orderBy('name')->get(),
        ];
    }
}
