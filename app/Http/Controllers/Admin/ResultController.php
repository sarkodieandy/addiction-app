<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResultRequest;
use App\Models\Exam;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Services\ResultService;
use App\Support\GradeCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function __construct(
        protected ResultService $results
    ) {
    }

    public function index(Request $request): View
    {
        return view('results.index', [
            'results' => $this->results->paginated($request->only('exam_id', 'subject_id', 'class_id')),
            'exams' => Exam::orderByDesc('year')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Results Table',
            'breadcrumbs' => ['Admin', 'Results'],
        ]);
    }

    public function create(Request $request): View
    {
        $classes = SchoolClass::with('students.user', 'subjects')->orderBy('name')->get();
        $selectedClass = $request->filled('class_id') ? SchoolClass::with('students.user', 'subjects')->find($request->integer('class_id')) : null;

        return view('results.create', [
            'classes' => $classes,
            'exams' => Exam::orderByDesc('year')->get(),
            'subjects' => $selectedClass?->subjects ?? Subject::orderBy('name')->get(),
            'students' => $selectedClass?->students ?? Student::with('user')->get(),
            'selectedClass' => $selectedClass,
            'submitRoute' => route('admin.results.store'),
            'title' => 'Add Marks',
            'breadcrumbs' => ['Admin', 'Results', 'Create'],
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

        return redirect()->route('admin.results.index')->with('status', 'Results saved successfully.');
    }

    public function update(Request $request, Result $result): RedirectResponse
    {
        $validated = $request->validate([
            'class_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'exam_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $this->results->update($result, $validated, $request->user());

        return back()->with('status', 'Result updated successfully.');
    }
}
