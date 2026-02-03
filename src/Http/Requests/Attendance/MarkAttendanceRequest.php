<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;
use Bamilawal\AttendanceModule\Models\Attendance;

class MarkAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Policy check
        return $this->user()->can('mark', Attendance::class);
    }

    public function rules(): array
    {
        return [
            'attendable_id'   => ['required', 'integer'],
            'attendable_type' => ['required', 'string'],
            'class_id'        => ['nullable', 'integer'],
            'subject_id'      => ['nullable', 'integer'],
            'session_id'      => ['required', 'integer'],
            'term_id'         => ['nullable', 'integer'],
            'date'            => ['required', 'date'],
            'period'          => ['nullable', 'string', 'in:' . implode(',', config('attendance-module.periods'))],
            'status'          => ['nullable', 'string', 'in:' . implode(',', config('attendance-module.statuses'))],
            'marked_by'       => ['required', 'integer'],
            'remarks'         => ['nullable', 'string'],
        ];
    }

    public function prepareForValidation(): void
    {
        // Default period if not provided
        if (! $this->has('period')) {
            $this->merge(['period' => config('attendance-module.default_period')]);
        }

        // Default status if not provided
        if (! $this->has('status')) {
            $this->merge(['status' => config('attendance-module.default_status')]);
        }
    }
}
