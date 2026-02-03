<?php

namespace Bamilawal\AttendanceModule\Events;

use Illuminate\Queue\SerializesModels;
use Bamilawal\AttendanceModule\Models\Attendance;

class AttendanceUpdated
{
    use SerializesModels;

    public Attendance $attendance;

    public function __construct(Attendance $attendance)
    {
        $this->attendance = $attendance;
    }
}
