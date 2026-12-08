<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContentBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:100', 'unique:content_blocks,key'],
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
