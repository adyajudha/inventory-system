<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectItemRequestRequest extends FormRequest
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
            'decision_notes' => ['required', 'string'],
        ];
    }

    /**
     * Field names used in validation messages (F-09).
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'decision_notes' => 'reason',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'decision_notes.required' => 'Please give a reason for the rejection.',
        ];
    }
}
