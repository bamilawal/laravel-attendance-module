<?php

namespace Bamilawal\AttendanceModule\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class BulkAttendanceMarked
{
    use SerializesModels;

    public Collection $attendances;

    public function __construct(Collection $attendances)
    {
        $this->attendances = $attendances;
    }
}
