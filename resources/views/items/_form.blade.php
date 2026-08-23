@php($item = $item ?? null)

<div class="d-flex flex-column gap-3">
    <div class="row g-3">
        <div class="col-12 col-sm-6">
            <x-input-label for="category_id" value="Category" required />
            <x-select id="category_id" name="category_id" required>
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $item?->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </x-select>
            <x-input-error for="category_id" />
        </div>

        <div class="col-12 col-sm-6">
            <x-input-label for="unit_of_measure_id" value="Unit of measure" required />
            <x-select id="unit_of_measure_id" name="unit_of_measure_id" required>
                <option value="">Select a unit</option>
                @foreach ($unitOfMeasures as $unitOfMeasure)
                    <option value="{{ $unitOfMeasure->id }}" @selected(old('unit_of_measure_id', $item?->unit_of_measure_id) == $unitOfMeasure->id)>
                        {{ $unitOfMeasure->name }}
                    </option>
                @endforeach
            </x-select>
            <x-input-error for="unit_of_measure_id" />
        </div>
    </div>

    <div>
        <x-input-label for="name" value="Name" required />
        <x-text-input id="name" name="name" value="{{ old('name', $item?->name) }}" required />
        <x-input-error for="name" />
    </div>

    <div>
        <x-input-label for="sku" value="SKU" />
        <x-text-input id="sku" name="sku" value="{{ old('sku', $item?->sku) }}" />
        <x-input-error for="sku" />
    </div>

    <div class="row g-3">
        <div class="col-12 col-sm-6">
            <x-input-label for="quantity" value="Quantity" required />
            <x-text-input id="quantity" name="quantity" type="number" min="0" value="{{ old('quantity', $item?->quantity ?? 0) }}" required />
            <x-input-error for="quantity" />
        </div>

        <div class="col-12 col-sm-6">
            <x-input-label for="minimum_quantity" value="Minimum quantity" required />
            <x-text-input id="minimum_quantity" name="minimum_quantity" type="number" min="0" value="{{ old('minimum_quantity', $item?->minimum_quantity ?? 0) }}" required />
            <x-input-error for="minimum_quantity" />
        </div>
    </div>

    <div>
        <x-input-label for="description" value="Description" />
        <x-textarea id="description" name="description" rows="4">{{ old('description', $item?->description) }}</x-textarea>
        <x-input-error for="description" />
    </div>

    <div class="form-check">
        <x-checkbox id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $item?->is_active ?? true)) />
        <label for="is_active" class="form-check-label">Active</label>
        <x-input-error for="is_active" />
    </div>
</div>
