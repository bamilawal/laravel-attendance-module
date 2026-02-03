<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Exports;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class StudentAttendancePdfExport
{
    protected Collection $records;

    public function __construct(Collection $records)
    {
        $this->records = $records;
    }

    public function generate(): \Barryvdh\DomPDF\PDF
    {
        return Pdf::loadView('attendance-module::exports.student_pdf', [
            'records' => $this->records
        ]);
    }
}
