<?php

namespace App\Http\Controllers\StudentPortal;

use App\Http\Controllers\Controller;
use App\Models\PlannerItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlannerController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['nullable', 'string', 'max:40'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $student = $request->user()->studentProfile;

        if (! $student) {
            abort(403);
        }

        PlannerItem::create([
            'student_id' => $student->id,
            'title' => $validated['title'],
            'type' => $validated['type'] ?? 'task',
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('status', 'Planner item added.');
    }

    public function update(Request $request, PlannerItem $plannerItem): RedirectResponse
    {
        $student = $request->user()->studentProfile;

        if (! $student || $plannerItem->student_id !== $student->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,in_progress,done'],
        ]);

        $plannerItem->update(['status' => $validated['status']]);

        return back()->with('status', 'Planner item updated.');
    }

    public function destroy(Request $request, PlannerItem $plannerItem): RedirectResponse
    {
        $student = $request->user()->studentProfile;

        if (! $student || $plannerItem->student_id !== $student->id) {
            abort(403);
        }

        $plannerItem->delete();

        return back()->with('status', 'Planner item removed.');
    }
}
