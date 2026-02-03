<?php

declare(strict_types=1);

namespace Bamilawal\AttendanceModule\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Bamilawal\AttendanceModule\Services\AttendanceService;
use Bamilawal\AttendanceModule\Services\AttendanceReportService;
use Bamilawal\AttendanceModule\Models\Attendance;
use Bamilawal\AttendanceModule\Exceptions\AttendanceException;
use Bamilawal\attendanceModule\Http\Requests\Attendance\BulkMarkAttendanceRequest;
use Bamilawal\AttendanceModule\Http\Requests\Attendance\MarkAttendanceRequest;
use Bamilawal\AttendanceModule\Http\Resources\AttendanceCollection;
use Bamilawal\AttendanceModule\Http\Resources\AttendanceResource;
use Bamilawal\AttendanceModule\Http\Resources\ClassDailySummaryResource;
use Bamilawal\AttendanceModule\Http\Resources\StudentAttendanceSummaryResource;
use Bamilawal\AttendanceModule\Exports\StudentAttendanceExport;
use Bamilawal\AttendanceModule\Exports\StudentAttendancePdfExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    protected AttendanceService $attendanceService;
    protected AttendanceReportService $reportService;

    public function __construct(
        AttendanceService $attendanceService,
        AttendanceReportService $reportService
    ) {
        $this->attendanceService = $attendanceService;
        $this->reportService = $reportService;
    }

    public function mark(MarkAttendanceRequest $request)
    {
        $attendance = $this->attendanceService->mark($request->validated());

        return new AttendanceResource($attendance);

    }

    public function markBulk(BulkMarkAttendanceRequest $request)
    {
        $attendances = $this->attendanceService->markBulk(
            $request->validated()['common_data'],
            $request->validated()['records']
        );

        return new AttendanceCollection(collect($attendances));

    }

    /**
     * Student term/session summary
     */
    public function studentSummary(int $studentId, Request $request)
    {
        $this->authorize('view', Attendance::class);

        $sessionId = $request->input('session_id');
        $termId = $request->input('term_id');

        $summary = $this->reportService->studentAttendanceSummary(
            $studentId,
            $request->input('attendable_type', config('attendance-module.models.class')),
            $sessionId,
            $termId
        );

            return new StudentAttendanceSummaryResource($summary);
    }

    /**
     * Class daily summary
     */
    public function classDailySummary(int $classId, Request $request)
    {
        $this->authorize('view', Attendance::class);

        $date = $request->input('date', now()->toDateString());
        $subjectId = $request->input('subject_id');

        $summary = $this->reportService->classDailySummary(
            $classId,
            $request->input('attendable_type', config('attendance-module.models.class')),
            $date,
            $subjectId
        );

        return new ClassDailySummaryResource($summary);

    }

    /**
     * Student daily status (full-day / half-day)
     */
    public function studentDailyStatus(int $studentId, string $date, Request $request)
    {
        $this->authorize('view', Attendance::class);

        $sessionId = $request->input('session_id');
        $termId = $request->input('term_id');

        $status = $this->reportService->studentDailyStatus(
            $studentId,
            $request->input('attendable_type', config('attendance-module.models.class')),
            $date,
            $sessionId,
            $termId
        );

        return response()->json([
            'success' => true,
            'status' => $status
        ]);
    }

    public function exportStudentExcel(int $studentId, Request $request)
    {
        $records = $this->reportService->getStudentRecords($studentId, $request->session_id, $request->term_id);

        $filename = "attendance_student_{$studentId}.xlsx";

        return Excel::download(new StudentAttendanceExport(collect($records)), $filename);
    }

    public function exportStudentPdf(int $studentId, Request $request)
    {
        $records = $this->reportService->getStudentRecords($studentId, $request->session_id, $request->term_id);

        $pdf = (new StudentAttendancePdfExport(collect($records)))->generate();

        return $pdf->download("attendance_student_{$studentId}.pdf");
    }

    
}
