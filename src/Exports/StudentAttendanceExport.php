<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentAttendanceExport implements FromCollection, WithHeadings
{
    protected Collection $records;

    public function __construct(Collection $records)
    {
        $this->records = $records;
    }

    public function collection()
    {
        return $this->records->map(function ($item) {
            return [
                'Date'   => $item['date'],
                'Period' => $item['period'],
                'Status' => $item['status'],
                'Remarks' => $item['remarks'] ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['Date', 'Period', 'Status', 'Remarks'];
    }
}
