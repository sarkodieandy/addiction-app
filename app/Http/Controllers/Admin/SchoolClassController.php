<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolClassRequest;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Services\AcademicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function __construct(
        protected AcademicService $academics
    ) {
    }

    public function index(Request $request): View
    {
        return view('classes.index', [
            'classes' => $this->academics->classesPaginated($request->only('search')),
            'title' => 'Class List',
            'breadcrumbs' => ['Admin', 'Classes'],
        ]);
    }

    public function create(): View
    {
        return view('classes.create', [
            'teachers' => Teacher::with('user')->get(),
            'title' => 'Create Class',
            'breadcrumbs' => ['Admin', 'Classes', 'Create'],
        ]);
    }

    public function store(SchoolClassRequest $request): RedirectResponse
    {
        $schoolClass = $this->academics->createClass($request->validated(), $request->user());

        return redirect()->route('admin.classes.show', $schoolClass)->with('status', 'Class created successfully.');
    }

    public function show(SchoolClass $schoolClass): View
    {
        return view('classes.show', [
            'schoolClass' => $schoolClass->load(['classTeacher.user', 'students.user', 'subjects.teacher.user', 'fees']),
            'title' => 'Class Profile',
            'breadcrumbs' => ['Admin', 'Classes', 'Profile'],
        ]);
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('classes.edit', [
            'schoolClass' => $schoolClass,
            'teachers' => Teacher::with('user')->get(),
            'title' => 'Edit Class',
            'breadcrumbs' => ['Admin', 'Classes', 'Edit'],
        ]);
    }

    public function update(SchoolClassRequest $request, SchoolClass $schoolClass): RedirectResponse
    {
        $this->academics->updateClass($schoolClass, $request->validated(), $request->user());

        return redirect()->route('admin.classes.show', $schoolClass)->with('status', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('status', 'Class deleted successfully.');
    }
}
