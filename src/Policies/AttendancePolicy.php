<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Policies;

use Illuminate\Foundation\Auth\User;
use Bamilawal\AttendanceModule\Models\Attendance;

class AttendancePolicy
{
    /**
     * Who can mark attendance?
     */
    public function mark(User $user): bool
    {
        // Host app decides via Gate or method
        return $user->can('mark-attendance');
    }

    /**
     * Who can update attendance?
     */
    public function update(User $user, Attendance $attendance): bool
    {
        // If editing is globally disabled
        if (! config('attendance-module.allow_edit')) {
            return false;
        }

        // Lock after X days
        $lockDays = config('attendance-module.lock_after_days');

        if ($attendance->date->lt(now()->subDays($lockDays))) {
            return false;
        }

        // Original marker OR admin-like role
        return (
            $user->id === $attendance->marked_by
            || $user->can('override-attendance')
        );
    }

    /**
     * Who can delete attendance?
     */
    public function delete(User $user, Attendance $attendance): bool
    {
        return $user->can('delete-attendance');
    }

    /**
     * Who can view attendance?
     */
    public function view(User $user, Attendance $attendance): bool
    {
        return $user->can('view-attendance');
    }
}
