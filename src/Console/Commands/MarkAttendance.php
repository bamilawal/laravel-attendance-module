<?php

namespace Bamilawal\AttendanceModule\Console\Commands;

use Illuminate\Console\Command;
use Bamilawal\AttendanceModule\Services\AttendanceService;

class MarkAttendance extends Command
{
    protected $signature = 'attendance:mark
                            {--student= : Student ID}
                            {--class= : Class ID}
                            {--session= : Session ID}
                            {--term= : Term ID}
                            {--date= : Date (YYYY-MM-DD)}
                            {--period= : Period (morning|afternoon)}
                            {--status= : Status (present|absent|late|excused)}
                            {--marked_by= : Staff ID}';

    protected $description = 'Mark attendance for a single student';

    public function handle(AttendanceService $attendanceService)
    {
        $data = [
            'attendable_id'   => $this->option('student'),
            'attendable_type' => config('attendance-module.models.class'),
            'class_id'        => $this->option('class'),
            'session_id'      => $this->option('session'),
            'term_id'         => $this->option('term'),
            'date'            => $this->option('date') ?? now()->toDateString(),
            'period'          => $this->option('period') ?? 'morning',
            'status'          => $this->option('status') ?? 'present',
            'marked_by'       => $this->option('marked_by'),
        ];

        $attendance = $attendanceService->mark($data);

        $this->info("✅ Attendance marked successfully. ID: {$attendance->id}");
    }
}
