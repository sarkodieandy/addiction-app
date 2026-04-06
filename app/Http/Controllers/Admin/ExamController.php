<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamRequest;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Services\AcademicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function __construct(
        protected AcademicService $academics
    ) {
    }

    public function index(Request $request): View
    {
        return view('exams.index', [
            'exams' => $this->academics->examsPaginated($request->only('class_id')),
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Exams',
            'breadcrumbs' => ['Admin', 'Exams'],
        ]);
    }

    public function create(): View
    {
        return view('exams.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Create Exam',
            'breadcrumbs' => ['Admin', 'Exams', 'Create'],
        ]);
    }

    public function store(ExamRequest $request): RedirectResponse
    {
        $this->academics->createExam($request->validated(), $request->user());

        return redirect()->route('admin.exams.index')->with('status', 'Exam created successfully.');
    }

    public function edit(Exam $exam): View
    {
        return view('exams.edit', [
            'exam' => $exam,
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Edit Exam',
            'breadcrumbs' => ['Admin', 'Exams', 'Edit'],
        ]);
    }

    public function update(ExamRequest $request, Exam $exam): RedirectResponse
    {
        $this->academics->updateExam($exam, $request->validated(), $request->user());

        return redirect()->route('admin.exams.index')->with('status', 'Exam updated successfully.');
    }
}
