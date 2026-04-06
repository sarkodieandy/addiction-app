<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceRequest;
use App\Models\SchoolClass;
use App\Services\AcademicService;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendance,
        protected AcademicService $academics
    ) {
    }

    public function index(Request $request): View
    {
        return view('attendance.index', [
            'records' => $this->attendance->report($request->only('class_id', 'date')),
            'summary' => $this->attendance->summary($request->string('date')->value()),
            'classes' => $this->academics->teacherClasses($request->user()),
            'title' => 'Attendance Table',
            'breadcrumbs' => ['Teacher', 'Attendance'],
        ]);
    }

    public function create(Request $request): View
    {
        $classes = $this->academics->teacherClasses($request->user());
        $selectedClass = $request->filled('class_id') ? SchoolClass::with('students.user')->find($request->integer('class_id')) : $classes->first();

        return view('attendance.take', [
            'classes' => $classes,
            'selectedClass' => $selectedClass?->load('students.user'),
            'submitRoute' => route('teacher.attendance.store'),
            'title' => 'Take Attendance',
            'breadcrumbs' => ['Teacher', 'Attendance', 'Take'],
        ]);
    }

    public function store(AttendanceRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->attendance->mark(
            SchoolClass::findOrFail($validated['class_id']),
            $validated['date'],
            $validated['records'],
            $request->user()
        );

        return redirect()->route('teacher.attendance.index')->with('status', 'Attendance submitted successfully.');
    }
}
