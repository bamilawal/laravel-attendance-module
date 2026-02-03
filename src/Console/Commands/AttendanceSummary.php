<?php

namespace Bamilawal\AttendanceModule\Console\Commands;

use Illuminate\Console\Command;
use Bamilawal\AttendanceModule\Services\AttendanceReportService;

class AttendanceSummary extends Command
{
    protected $signature = 'attendance:summary
                            {--student= : Student ID}
                            {--session= : Session ID}
                            {--term= : Term ID}';

    protected $description = 'Get student attendance summary';

    public function handle(AttendanceReportService $reportService)
    {
        $studentId = $this->option('student');
        $sessionId = $this->option('session');
        $termId    = $this->option('term');

        $summary = $reportService->studentAttendanceSummary(
            $studentId,
            config('attendance-module.models.class'),
            $sessionId,
            $termId
        );

        $this->line("📊 Attendance Summary for Student ID: {$studentId}");
        $this->line("Full Days Present : " . $summary['full_day_present']);
        $this->line("Half Days Present : " . $summary['half_day_present']);
        $this->line("Absent           : " . $summary['absent']);
        $this->line("Total Days       : " . $summary['total_days']);
        $this->line("Percentage       : " . $summary['percentage'] . "%");
    }
}
