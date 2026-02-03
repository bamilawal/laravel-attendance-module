<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'              => $this->id,
            'attendable_id'   => $this->attendable_id,
            'attendable_type' => $this->attendable_type,
            'class_id'        => $this->class_id,
            'subject_id'      => $this->subject_id,
            'session_id'      => $this->session_id,
            'term_id'         => $this->term_id,
            'date'            => $this->date->toDateString(),
            'period'          => $this->period,
            'status'          => $this->status,
            'remarks'         => $this->remarks,
            'marked_by'       => $this->marked_by,
            'created_at'      => $this->created_at->toDateTimeString(),
            'updated_at'      => $this->updated_at->toDateTimeString(),
        ];
    }
}
