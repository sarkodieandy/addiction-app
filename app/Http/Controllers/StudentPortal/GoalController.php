<?php

namespace App\Http\Controllers\StudentPortal;

use App\Http\Controllers\Controller;
use App\Models\StudentGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function upsert(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'term' => ['nullable', 'string', 'max:60'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'target_average' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'target_attendance' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'target_grade' => ['nullable', 'string', 'max:6'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $student = $request->user()->studentProfile;

        if (! $student) {
            abort(403);
        }

        $goal = StudentGoal::query()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->latest()
            ->first();

        if (! $goal) {
            $goal = new StudentGoal([
                'student_id' => $student->id,
                'status' => 'active',
            ]);
        }

        $goal->fill($validated);
        $goal->save();

        return back()->with('status', 'Goal tracker updated.');
    }
}
