<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\ParentContactRequest;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Services\DashboardExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactRequestController extends Controller
{
    public function __construct(
        protected DashboardExperienceService $experience
    ) {
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $parentProfile = $request->user()->parentProfile;

        if (! $parentProfile) {
            abort(403);
        }

        $student = Student::query()
            ->where('id', (int) $validated['student_id'])
            ->where('parent_id', $parentProfile->id)
            ->firstOrFail();

        $teacherId = $validated['teacher_id'] ?? $student->schoolClass?->classTeacher?->id;

        $contact = ParentContactRequest::create([
            'parent_profile_id' => $parentProfile->id,
            'teacher_id' => $teacherId,
            'student_id' => $student->id,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        if ($teacherId) {
            $teacherUser = Teacher::query()->with('user')->find($teacherId)?->user;

            if ($teacherUser) {
                $this->experience->pushNotification(
                    $teacherUser,
                    'New parent contact request',
                    "{$request->user()->name} sent a message about {$student->user?->name}.",
                    route('teacher.dashboard'),
                    'info',
                    'contact-request'
                );
            }
        }

        User::query()
            ->role('Admin')
            ->orWhereHas('roles', fn ($query) => $query->where('name', 'Super Admin'))
            ->get()
            ->each(function (User $adminUser) use ($student): void {
                $this->experience->pushNotification(
                    $adminUser,
                    'Parent contact request logged',
                    "A parent initiated contact for {$student->user?->name}.",
                    route('admin.dashboard'),
                    'info',
                    'contact-request'
                );
            });

        return back()->with('status', 'Message sent successfully to the class teacher.');
    }
}
