<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentImportRequest;
use App\Imports\StudentsImport;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class StudentImportController extends Controller
{
    public function create(): View
    {
        return view('students.import', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Bulk Import Students',
            'breadcrumbs' => ['Admin', 'Students', 'Import'],
        ]);
    }

    public function store(StudentImportRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Excel::import(new StudentsImport((int) $validated['class_id']), $request->file('file'));

        return redirect()->route('admin.students.index')->with('status', 'Students imported successfully.');
    }
}
