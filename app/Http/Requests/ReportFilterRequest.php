<?php

namespace App\Http\Requests;

use App\Enums\ItemRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('View:Report');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'status' => ['nullable', Rule::enum(ItemRequestStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'from' => 'start date',
            'to' => 'end date',
            'department_id' => 'department',
        ];
    }

    /**
     * The reporting period, defaulting to the current month up to today.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function period(): array
    {
        $from = $this->validated('from');
        $to = $this->validated('to');

        return [
            $from ? Carbon::parse($from)->startOfDay() : now()->startOfMonth(),
            $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay(),
        ];
    }
}
