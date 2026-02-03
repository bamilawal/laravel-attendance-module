<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class AttendanceCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'count' => $this->collection->count(),
            'attendances' => AttendanceResource::collection($this->collection),
        ];
    }
}
