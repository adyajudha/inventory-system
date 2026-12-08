<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Only a super admin may grant the super_admin role.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'role' => [
                'required',
                'string',
                'exists:roles,name',
                Rule::notIn($this->user()->hasRole('super_admin') ? [] : ['super_admin']),
            ],
            'department_id' => ['nullable', 'exists:departments,id'],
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
            'department_id' => 'department',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.required' => 'Please select a role.',
        ];
    }
}
