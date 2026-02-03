<?php

namespace Bamilawal\AttendanceModule\Console\Commands;

use Bamilawal\AttendanceModule\Exports\StudentAttendancePdfExport;
use Bamilawal\AttendanceModule\Services\AttendanceReportService;
use Bamilawal\AttendanceModule\Services\AttendanceService;
use Illuminate\Console\Command;

class ExportAttendancePdf extends Command {

    protected $signature = 'attendance:export:pdf
                        {--student= : Student ID}
                        {--session= : Session ID}
                        {--term= : Term ID}';


    public function handle(AttendanceReportService $reportService)
    {
        $records = $reportService->getStudentRecords(
            $this->option('student'),
            $this->option('session'),
            $this->option('term')
        );

        $pdf = (new StudentAttendancePdfExport(collect($records)))->generate();
        $path = storage_path("app/attendance_student_{$this->option('student')}.pdf");
        $pdf->save($path);

        $this->info("✅ PDF exported to {$path}");
    }
}
