<?php

namespace Bamilawal\AttendanceModule\Console\Commands;

use Bamilawal\AttendanceModule\Services\AttendanceReportService;
use Illuminate\Console\Command;
use Bamilawal\AttendanceModule\Exports\StudentAttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportAttendanceExcel extends Command {
    
    protected $signature = 'attendance:export:excel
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
    
        $filename = "attendance_student_{$this->option('student')}.xlsx";
        Excel::store(new StudentAttendanceExport(collect($records)), $filename);
    
        $this->info("✅ Excel exported to storage/app/{$filename}");
    }
}

