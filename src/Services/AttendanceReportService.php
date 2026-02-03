<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Bamilawal\AttendanceModule\Models\Attendance;

class AttendanceReportService
{
    /* -------------------------------------------------------------
     | Full-Day / Half-Day Logic
     | -------------------------------------------------------------
     */

    /**
     * Compute daily attendance status for a student
     *
     * Returns:
     * - full_day_present
     * - half_day_present
     * - absent
     */
    public function studentDailyStatus(
        int $studentId,
        string $studentType,
        string $date,
        int $sessionId,
        ?int $termId = null
    ): string {
        $query = Attendance::query()
            ->where('attendable_id', $studentId)
            ->where('attendable_type', $studentType)
            ->where('session_id', $sessionId)
            ->whereDate('date', Carbon::parse($date));

        if ($termId) {
            $query->where('term_id', $termId);
        }

        $records = $query->get();

        $periods = [
            'morning' => $records->firstWhere('period', 'morning'),
            'afternoon' => $records->firstWhere('period', 'afternoon'),
        ];

        $morningStatus = $periods['morning']->status ?? 'absent';
        $afternoonStatus = $periods['afternoon']->status ?? 'absent';

        // Full-day present
        if ($morningStatus === 'present' && $afternoonStatus === 'present') {
            return 'full_day_present';
        }

        // Half-day present
        if (
            ($morningStatus === 'present' && $afternoonStatus !== 'present') ||
            ($morningStatus !== 'present' && $afternoonStatus === 'present')
        ) {
            return 'half_day_present';
        }

        // Absent whole day
        return 'absent';
    }

    /**
     * Student attendance summary over multiple days
     */
    public function studentAttendanceSummary(
        int $studentId,
        string $studentType,
        int $sessionId,
        ?int $termId = null
    ): array {
        $query = Attendance::query()
            ->where('attendable_id', $studentId)
            ->where('attendable_type', $studentType)
            ->where('session_id', $sessionId);

        if ($termId) {
            $query->where('term_id', $termId);
        }

        $records = $query
            ->orderBy('date')
            ->get()
            ->groupBy('date');

        $summary = [
            'full_day_present' => 0,
            'half_day_present' => 0,
            'absent'          => 0,
            'total_days'      => $records->count(),
        ];

        foreach ($records as $dayRecords) {
            $morning = $dayRecords->firstWhere('period', 'morning');
            $afternoon = $dayRecords->firstWhere('period', 'afternoon');

            $morningStatus = $morning->status ?? 'absent';
            $afternoonStatus = $afternoon->status ?? 'absent';

            if ($morningStatus === 'present' && $afternoonStatus === 'present') {
                $summary['full_day_present']++;
            } elseif ($morningStatus === 'present' || $afternoonStatus === 'present') {
                $summary['half_day_present']++;
            } else {
                $summary['absent']++;
            }
        }

        // Attendance percentage (full-day = 1, half-day = 0.5)
        $summary['percentage'] = $summary['total_days'] > 0
            ? round(
                (($summary['full_day_present'] + 0.5 * $summary['half_day_present']) /
                $summary['total_days']) * 100,
                2
            )
            : 0;

        return $summary;
    }

    /**
     * Class-wide daily summary (full-day, half-day, absent counts)
     */
    public function classDailySummary(
        int $classId,
        string $attendableType,
        string $date,
        ?int $subjectId = null
    ): array {
        $query = Attendance::query()
            ->where('class_id', $classId)
            ->where('attendable_type', $attendableType)
            ->whereDate('date', Carbon::parse($date));

        if ($subjectId) {
            $query->where('subject_id', $subjectId);
        }

        $records = $query->get()->groupBy('attendable_id');

        $summary = [
            'full_day_present' => 0,
            'half_day_present' => 0,
            'absent'          => 0,
            'total_students'  => $records->count(),
        ];

        foreach ($records as $studentRecords) {
            $morning = $studentRecords->firstWhere('period', 'morning');
            $afternoon = $studentRecords->firstWhere('period', 'afternoon');

            $morningStatus = $morning->status ?? 'absent';
            $afternoonStatus = $afternoon->status ?? 'absent';

            if ($morningStatus === 'present' && $afternoonStatus === 'present') {
                $summary['full_day_present']++;
            } elseif ($morningStatus === 'present' || $afternoonStatus === 'present') {
                $summary['half_day_present']++;
            } else {
                $summary['absent']++;
            }
        }

        return $summary;
    }

    public function getStudentRecords(int $studentId, int $sessionId, ?int $termId = null): array
    {
        $query = Attendance::query()
            ->where('attendable_id', $studentId)
            ->where('attendable_type', config('attendance-module.models.class'))
            ->where('session_id', $sessionId);

        if ($termId) {
            $query->where('term_id', $termId);
        }

        return $query->orderBy('date')->orderBy('period')->get()->toArray();
    }
}
