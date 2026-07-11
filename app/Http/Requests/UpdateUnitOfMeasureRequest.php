<?php

namespace App\Http\Requests;

use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitOfMeasureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var UnitOfMeasure $unitOfMeasure */
        $unitOfMeasure = $this->route('unit_of_measure');

        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('unit_of_measures', 'name')->ignore($unitOfMeasure->id)],
            'symbol' => ['required', 'string', 'max:10', Rule::unique('unit_of_measures', 'symbol')->ignore($unitOfMeasure->id)],
        ];
    }
}
