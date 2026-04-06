<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectRequest;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\AcademicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function __construct(
        protected AcademicService $academics
    ) {
    }

    public function index(Request $request): View
    {
        return view('subjects.index', [
            'subjects' => $this->academics->subjectsPaginated($request->only('class_id')),
            'classes' => SchoolClass::orderBy('name')->get(),
            'teachers' => Teacher::with('user')->get(),
            'title' => 'Subject List',
            'breadcrumbs' => ['Admin', 'Subjects'],
        ]);
    }

    public function create(): View
    {
        return view('subjects.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'teachers' => Teacher::with('user')->get(),
            'title' => 'Create Subject',
            'breadcrumbs' => ['Admin', 'Subjects', 'Create'],
        ]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        $this->academics->createSubject($request->validated(), $request->user());

        return redirect()->route('admin.subjects.index')->with('status', 'Subject created successfully.');
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.edit', [
            'subject' => $subject,
            'classes' => SchoolClass::orderBy('name')->get(),
            'teachers' => Teacher::with('user')->get(),
            'title' => 'Edit Subject',
            'breadcrumbs' => ['Admin', 'Subjects', 'Edit'],
        ]);
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $this->academics->updateSubject($subject, $request->validated(), $request->user());

        return redirect()->route('admin.subjects.index')->with('status', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('status', 'Subject deleted successfully.');
    }

    public function assignTeacher(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        $this->academics->updateSubject($subject, $subject->only(['class_id', 'name', 'code', 'description']) + $validated, $request->user());

        return back()->with('status', 'Teacher assignment updated.');
    }
}
