<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Services;

use Bamilawal\AttendanceModule\Events\AttendanceDeleted;
use Bamilawal\AttendanceModule\Events\AttendanceMarked;
use Bamilawal\AttendanceModule\Events\AttendanceUpdated;
use Bamilawal\AttendanceModule\Events\BulkAttendanceMarked;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Bamilawal\AttendanceModule\Models\Attendance;
use Bamilawal\AttendanceModule\Exceptions\AttendanceException;

class AttendanceService
{
    /**
     * Mark single attendance
     */
    public function mark(array $data): Attendance
    {
        $this->validateData($data);

        $date = Carbon::parse($data['date'])->toDateString();
        $period = $data['period'] ?? config('attendance-module.default_period');

        $exists = Attendance::query()
            ->where('attendable_id', $data['attendable_id'])
            ->where('attendable_type', $data['attendable_type'])
            ->where('class_id', $data['class_id'] ?? null)
            ->where('subject_id', $data['subject_id'] ?? null)
            ->where('session_id', $data['session_id'])
            ->where('term_id', $data['term_id'] ?? null)
            ->whereDate('date', $date)
            ->where('period', $period)
            ->exists();

        if ($exists) {
            throw new AttendanceException(
                "Attendance already marked for this period ({$period})"
            );
        }
        
        $attendance = Attendance::create([
            'attendable_id'   => $data['attendable_id'],
            'attendable_type' => $data['attendable_type'],
            'class_id'        => $data['class_id'] ?? null,
            'subject_id'      => $data['subject_id'] ?? null,
            'session_id'      => $data['session_id'],
            'term_id'         => $data['term_id'] ?? null,
            'date'            => $date,
            'period'          => $period,
            'status'          => $data['status'] ?? config('attendance-module.default_status'),
            'marked_by'       => $data['marked_by'],
            'remarks'         => $data['remarks'] ?? null,
            ]);
            
        event(new AttendanceMarked($attendance));

        return $attendance;

    }

    /**
     * Bulk mark attendance for many attendables
     */
    public function markBulk(array $commonData, array $records): array
    {
        $this->validateBulkData($commonData, $records);

        $date = Carbon::parse($commonData['date'])->toDateString();
        $period = $commonData['period'] ?? config('attendance-module.default_period');

        return DB::transaction(function () use ($commonData, $records, $date, $period) {
            $created = [];

            foreach ($records as $record) {
                $payload = array_merge($commonData, $record);
                $payload['date'] = $date;
                $payload['period'] = $record['period'] ?? $period;

                try {
                    $created[] = $this->mark($payload);
                } catch (AttendanceException $e) {
                    // skip duplicates silently or log
                    continue;
                }
            }

            event(new BulkAttendanceMarked(collect($created)));


            return $created;
        });
    }

    /* -----------------------------------------------------------------
     |  Validation
     | -----------------------------------------------------------------
     */

    protected function validateData(array $data): void
    {
        $required = [
            'attendable_id',
            'attendable_type',
            'session_id',
            'date',
            'marked_by',
        ];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new AttendanceException("{$field} is required.");
            }
        }

        $status = $data['status'] ?? config('attendance-module.default_status');

        if (! in_array($status, config('attendance-module.statuses'), true)) {
            throw new AttendanceException('Invalid attendance status.');
        }

        $period = $data['period'] ?? config('attendance-module.default_period');

        if (! in_array($period, config('attendance-module.periods'), true)) {
            throw new AttendanceException('Invalid attendance period.');
        }

        if (! config('attendance-module.allow_edit')) {
            $lockDays = config('attendance-module.lock_after_days');

            if (Carbon::parse($data['date'])->lt(now()->subDays($lockDays))) {
                throw new AttendanceException('Attendance record is locked.');
            }
        }
    }

    protected function validateBulkData(array $commonData, array $records): void
    {
        if (empty($records)) {
            throw new AttendanceException('No attendance records provided.');
        }

        $this->validateData($commonData);

        foreach ($records as $record) {
            if (empty($record['attendable_id'])) {
                throw new AttendanceException('attendable_id missing in bulk record.');
            }

            // Optional: validate individual record period
            $period = $record['period'] ?? $commonData['period'] ?? config('attendance-module.default_period');

            if (! in_array($period, config('attendance-module.periods'), true)) {
                throw new AttendanceException("Invalid period for attendable {$record['attendable_id']}.");
            }
        }
    }

    public function updateAttendance(int $id, array $data): Attendance
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->update($data);
        event(new AttendanceUpdated($attendance));
        return $attendance;
    }

    public function deleteAttendance(int $id): void
    {
        Attendance::findOrFail($id)->delete();
        event(new AttendanceDeleted($id));
    }
}
