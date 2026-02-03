<?php

namespace Bamilawal\AttendanceModule\Events;

use Illuminate\Queue\SerializesModels;
use Bamilawal\AttendanceModule\Models\Attendance;

class AttendanceDeleted
{
    use SerializesModels;

    public int $attendanceId;

    public function __construct(int $attendanceId)
    {
        $this->attendanceId = $attendanceId;
    }
}
