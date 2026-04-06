<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\AcademicRepositoryInterface;
use App\Models\Announcement;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentAcademicRepository implements AcademicRepositoryInterface
{
    public function classesPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return SchoolClass::query()
            ->with('classTeacher.user')
            ->withCount('students')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', "%{$search}%")->orWhere('level', 'like', "%{$search}%"))
            ->paginate($perPage)
            ->withQueryString();
    }

    public function subjectsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Subject::query()
            ->with(['schoolClass', 'teacher.user'])
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->paginate($perPage)
            ->withQueryString();
    }

    public function examsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Exam::query()
            ->with('schoolClass')
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->latest('year')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function announcementsPaginated(int $perPage = 12): LengthAwarePaginator
    {
        return Announcement::query()->with('creator')->latest('published_at')->paginate($perPage);
    }

    public function createClass(array $data): SchoolClass
    {
        return SchoolClass::create($data);
    }

    public function updateClass(SchoolClass $schoolClass, array $data): SchoolClass
    {
        $schoolClass->update($data);

        return $schoolClass->fresh('classTeacher.user');
    }

    public function createSubject(array $data): Subject
    {
        return Subject::create($data);
    }

    public function updateSubject(Subject $subject, array $data): Subject
    {
        $subject->update($data);

        return $subject->fresh(['schoolClass', 'teacher.user']);
    }

    public function createExam(array $data): Exam
    {
        return Exam::create($data);
    }

    public function updateExam(Exam $exam, array $data): Exam
    {
        $exam->update($data);

        return $exam->fresh('schoolClass');
    }

    public function createAnnouncement(array $data): Announcement
    {
        return Announcement::create($data);
    }

    public function updateAnnouncement(Announcement $announcement, array $data): Announcement
    {
        $announcement->update($data);

        return $announcement->fresh('creator');
    }

    public function teacherClasses(User $user): Collection
    {
        return $user->teacherProfile?->managedClasses()->withCount('students')->get() ?? collect();
    }

    public function teacherSubjects(User $user): Collection
    {
        return $user->teacherProfile?->subjects()->with('schoolClass')->get() ?? collect();
    }

    public function timetableForTeacher(User $user): Collection
    {
        return $user->teacherProfile?->timetableEntries()->with(['schoolClass', 'subject'])->orderBy('day_of_week')->orderBy('starts_at')->get() ?? collect();
    }
}
