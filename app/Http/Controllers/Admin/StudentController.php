<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Models\ParentProfile;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(
        protected StudentService $students
    ) {
    }

    public function index(Request $request): View
    {
        return view('students.index', [
            'students' => $this->students->paginate($request->only('search', 'class_id', 'status')),
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Student List',
            'breadcrumbs' => ['Admin', 'Students'],
        ]);
    }

    public function create(): View
    {
        return view('students.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'parents' => ParentProfile::with('user')->get(),
            'title' => 'Add Student',
            'breadcrumbs' => ['Admin', 'Students', 'Create'],
        ]);
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $student = $this->students->create(
            $request->validated() + ['passport_photo' => $request->file('passport_photo')],
            $request->user()
        );

        return redirect()->route('admin.students.show', $student)->with('status', 'Student created successfully.');
    }

    public function show(Student $student): View
    {
        return view('students.show', [
            'student' => $student->load([
                'user',
                'schoolClass',
                'parentProfile.user',
                'feeBills.fee',
                'attendanceRecords',
                'results.subject',
                'results.exam',
                'promotions.toClass',
            ]),
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Student Profile',
            'breadcrumbs' => ['Admin', 'Students', 'Profile'],
        ]);
    }

    public function edit(Student $student): View
    {
        return view('students.edit', [
            'student' => $student->load(['user', 'parentProfile.user']),
            'classes' => SchoolClass::orderBy('name')->get(),
            'parents' => ParentProfile::with('user')->get(),
            'title' => 'Edit Student',
            'breadcrumbs' => ['Admin', 'Students', 'Edit'],
        ]);
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $this->students->update(
            $student,
            $request->validated() + ['passport_photo' => $request->file('passport_photo')],
            $request->user()
        );

        return redirect()->route('admin.students.show', $student)->with('status', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $user = $student->user;

        if ($user) {
            $user->delete();
        } else {
            $student->delete();
        }

        return redirect()->route('admin.students.index')->with('status', 'Student deleted successfully.');
    }

    public function promote(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->students->promote(
            $student,
            SchoolClass::findOrFail($validated['class_id']),
            (int) $validated['year'],
            $validated['notes'] ?? null,
            $request->user()
        );

        return back()->with('status', 'Student promoted successfully.');
    }
}
