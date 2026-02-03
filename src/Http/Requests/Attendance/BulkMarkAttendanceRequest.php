<?php

declare(strict_types=1);

namespace Bamilawal\attendanceModule\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;
use Bamilawal\attendanceModule\Models\Attendance;

class BulkMarkAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('mark', Attendance::class);
    }

    public function rules(): array
    {
        return [
            'common_data' => ['required', 'array'],
            'common_data.attendable_type' => ['required', 'string'],
            'common_data.class_id' => ['nullable', 'integer'],
            'common_data.session_id' => ['required', 'integer'],
            'common_data.term_id' => ['nullable', 'integer'],
            'common_data.date' => ['required', 'date'],
            'common_data.period' => ['nullable', 'string', 'in:' . implode(',', config('attendance-module.periods'))],
            'common_data.marked_by' => ['required', 'integer'],

            'records' => ['required', 'array', 'min:1'],
            'records.*.attendable_id' => ['required', 'integer'],
            'records.*.status' => ['nullable', 'string', 'in:' . implode(',', config('attendance-module.statuses'))],
            'records.*.period' => ['nullable', 'string', 'in:' . implode(',', config('attendance-module.periods'))],
            'records.*.remarks' => ['nullable', 'string'],
        ];
    }

    public function prepareForValidation(): void
    {
        // Default period for common_data
        if (! $this->input('common_data.period')) {
            $this->merge([
                'common_data' => array_merge($this->input('common_data', []), [
                    'period' => config('attendance-module.default_period')
                ])
            ]);
        }

        // Default status for individual records if missing
        $records = $this->input('records', []);
        foreach ($records as $i => $record) {
            if (! isset($record['status'])) {
                $records[$i]['status'] = config('attendance-module.default_status');
            }
            if (! isset($record['period'])) {
                $records[$i]['period'] = $this->input('common_data.period', config('attendance-module.default_period'));
            }
        }

        $this->merge(['records' => $records]);
    }
}
