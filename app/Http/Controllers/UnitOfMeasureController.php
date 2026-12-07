<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitOfMeasureRequest;
use App\Http\Requests\UpdateUnitOfMeasureRequest;
use App\Models\UnitOfMeasure;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UnitOfMeasureController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(UnitOfMeasure::class, 'unit_of_measure');
    }

    public function index(): View
    {
        $unitOfMeasures = UnitOfMeasure::query()
            ->when(request('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('symbol', 'like', "%{$search}%")))
            ->orderBy(...$this->resolveSort(['name', 'symbol'], 'name', 'asc'))
            ->paginate(15)
            ->withQueryString();

        return view('unit-of-measures.index', compact('unitOfMeasures'));
    }

    public function create(): View
    {
        return view('unit-of-measures.create');
    }

    public function store(StoreUnitOfMeasureRequest $request): RedirectResponse
    {
        UnitOfMeasure::create($request->validated());

        return redirect()->route('admin.unit-of-measures.index')->with('success', 'Unit of measure created.');
    }

    public function show(UnitOfMeasure $unit_of_measure): View
    {
        return view('unit-of-measures.show', ['unitOfMeasure' => $unit_of_measure]);
    }

    public function edit(UnitOfMeasure $unit_of_measure): View
    {
        return view('unit-of-measures.edit', ['unitOfMeasure' => $unit_of_measure]);
    }

    public function update(UpdateUnitOfMeasureRequest $request, UnitOfMeasure $unit_of_measure): RedirectResponse
    {
        $unit_of_measure->update($request->validated());

        return redirect()->route('admin.unit-of-measures.index')->with('success', 'Unit of measure updated.');
    }

    public function destroy(UnitOfMeasure $unit_of_measure): RedirectResponse
    {
        $itemsCount = $unit_of_measure->items()->count();

        if ($itemsCount > 0) {
            return back()->with('error', "Unit of measure is still used by {$itemsCount} item(s) and cannot be deleted.");
        }

        $unit_of_measure->delete();

        return redirect()->route('admin.unit-of-measures.index')->with('success', 'Unit of measure deleted.');
    }
}
