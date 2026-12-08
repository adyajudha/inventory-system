<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContentBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The `key` is immutable after creation (disabled in the form), so it is
     * intentionally not accepted here.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:150'],
            'body' => ['nullable', 'string'],
            'is_visible' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_visible' => $this->boolean('is_visible')]);
    }

    /**
     * Field names used in validation messages (F-09).
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'is_visible' => 'visible',
        ];
    }
}
