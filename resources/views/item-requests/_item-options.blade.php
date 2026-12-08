<option value="">Select an item</option>
@foreach ($items as $item)
    <option value="{{ $item->id }}" data-stock="{{ $item->quantity }}" data-unit="{{ $item->unitOfMeasure->name }}" @selected((string) ($selectedItemId ?? '') === (string) $item->id)>
        {{ $item->name }} — {{ $item->quantity }} {{ $item->unitOfMeasure->name }} available
    </option>
@endforeach
