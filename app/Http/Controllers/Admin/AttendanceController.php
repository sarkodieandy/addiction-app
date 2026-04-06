<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendance
    ) {
    }

    public function index(Request $request): View
    {
        return view('attendance.index', [
            'records' => $this->attendance->report($request->only('class_id', 'date')),
            'summary' => $this->attendance->summary($request->string('date')->value()),
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Attendance Table',
            'breadcrumbs' => ['Admin', 'Attendance'],
        ]);
    }

    public function reports(Request $request): View
    {
        return view('attendance.reports', [
            'records' => $this->attendance->report($request->only('class_id', 'date')),
            'summary' => $this->attendance->summary($request->string('date')->value()),
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Attendance Reports',
            'breadcrumbs' => ['Admin', 'Attendance', 'Reports'],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->attendance->exportRows($request->only('class_id', 'date'));

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Class', 'Student', 'Status', 'Remarks']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->date?->format('Y-m-d'),
                    $row->schoolClass?->name,
                    $row->student?->user?->name,
                    $row->status,
                    $row->remarks,
                ]);
            }

            fclose($handle);
        }, 'attendance-report.csv');
    }
}
