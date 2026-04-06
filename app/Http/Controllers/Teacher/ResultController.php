<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResultRequest;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Services\AcademicService;
use App\Services\ResultService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function __construct(
        protected ResultService $results,
        protected AcademicService $academics
    ) {
    }

    public function index(Request $request): View
    {
        $subjects = $this->academics->teacherSubjects($request->user());

        return view('results.index', [
            'results' => $this->results->paginated($request->only('exam_id', 'subject_id', 'class_id')),
            'exams' => Exam::orderByDesc('year')->get(),
            'subjects' => $subjects,
            'classes' => $this->academics->teacherClasses($request->user()),
            'title' => 'Results Table',
            'breadcrumbs' => ['Teacher', 'Results'],
        ]);
    }

    public function create(Request $request): View
    {
        $classes = $this->academics->teacherClasses($request->user());
        $subjects = $this->academics->teacherSubjects($request->user());
        $selectedClass = $request->filled('class_id') ? SchoolClass::with('students.user')->find($request->integer('class_id')) : $classes->first();

        return view('results.create', [
            'classes' => $classes,
            'exams' => Exam::orderByDesc('year')->get(),
            'subjects' => $subjects,
            'students' => $selectedClass?->students ?? Student::with('user')->get(),
            'selectedClass' => $selectedClass,
            'submitRoute' => route('teacher.results.store'),
            'title' => 'Enter Results',
            'breadcrumbs' => ['Teacher', 'Results', 'Create'],
        ]);
    }

    public function store(ResultRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->results->storeMany(
            Exam::findOrFail($validated['exam_id']),
            Subject::findOrFail($validated['subject_id']),
            $validated['rows'],
            $request->user()
        );

        return redirect()->route('teacher.results.index')->with('status', 'Results saved successfully.');
    }
}
