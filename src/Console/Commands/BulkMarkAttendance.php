<?php

namespace Bamilawal\AttendanceModule\Console\Commands;

use Illuminate\Console\Command;
use Bamilawal\AttendanceModule\Services\AttendanceService;
use Illuminate\Support\Facades\Log;

class BulkMarkAttendance extends Command
{
    protected $signature = 'attendance:mark-bulk
                            {--class= : Class ID}
                            {--session= : Session ID}
                            {--term= : Term ID}
                            {--date= : Date (YYYY-MM-DD)}
                            {--period= : Period (morning|afternoon)}
                            {--marked_by= : Staff ID}
                            {--records= : JSON Array of student records}';

    protected $description = 'Bulk mark attendance for multiple students';

    public function handle(AttendanceService $attendanceService)
    {
        $commonData = [
            'attendable_type' => config('attendance-module.models.class'),
            'class_id'        => $this->option('class'),
            'session_id'      => $this->option('session'),
            'term_id'         => $this->option('term'),
            'date'            => $this->option('date') ?? now()->toDateString(),
            'period'          => $this->option('period') ?? 'morning',
            'marked_by'       => $this->option('marked_by'),
        ];

        $recordsJson = $this->option('records');
        $records = json_decode($recordsJson, true);

        if (!is_array($records)) {
            $this->error("Invalid records JSON");
            return 1;
        }

        $attendances = $attendanceService->markBulk($commonData, $records);

        $this->info("✅ Bulk attendance marked successfully. Count: " . count($attendances));
    }
}
