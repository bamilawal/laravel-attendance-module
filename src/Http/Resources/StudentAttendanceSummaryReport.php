<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentAttendanceSummaryResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'full_day_present' => $this['full_day_present'] ?? 0,
            'half_day_present' => $this['half_day_present'] ?? 0,
            'absent'          => $this['absent'] ?? 0,
            'total_days'      => $this['total_days'] ?? 0,
            'percentage'      => $this['percentage'] ?? 0,
        ];
    }
}
