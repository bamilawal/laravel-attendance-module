<?php

namespace Bamilawal\AttendanceModule\Console\Commands;

use Bamilawal\AttendanceModule\Services\AttendanceService;
use Illuminate\Console\Command;

class DeleteAttendance extends Command {
    
    protected $signature = 'attendance:delete {--attendance= : Attendance ID}';
    
    public function handle(AttendanceService $attendanceService)
    {
        $id = $this->option('attendance');
        $attendanceService->deleteAttendance($id);
        $this->info("✅ Attendance ID {$id} deleted");
    }

}