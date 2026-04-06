<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\SearchRepositoryInterface;
use App\Models\Announcement;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Support\SchoolRoles;
use Illuminate\Support\Collection;

class EloquentSearchRepository implements SearchRepositoryInterface
{
    public function search(User $user, string $query, int $limitPerGroup = 8): array
    {
        $search = trim($query);

        if ($search === '') {
            return $this->emptyResults();
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search).'%';
        $isAdminSuite = $user->hasAnyRole([SchoolRoles::SUPER_ADMIN, SchoolRoles::ADMIN, SchoolRoles::ACCOUNTANT]);

        $results = $this->emptyResults();

        if ($isAdminSuite) {
            $results['students'] = $this->searchStudents($like, $limitPerGroup);
            $results['teachers'] = $this->searchTeachers($like, $limitPerGroup);
            $results['classes'] = $this->searchClasses($like, $limitPerGroup);
            $results['subjects'] = $this->searchSubjects($like, $limitPerGroup);
            $results['payments'] = $this->searchPayments($like, $limitPerGroup);
        } elseif ($user->hasRole(SchoolRoles::TEACHER)) {
            $teacherId = $user->teacherProfile?->id;

            if ($teacherId) {
                $results['subjects'] = $this->searchSubjects($like, $limitPerGroup, $teacherId);
                $results['classes'] = $this->searchClasses($like, $limitPerGroup, $teacherId);
                $results['students'] = $this->searchStudentsForTeacher($like, $limitPerGroup, $teacherId);
            }
        } elseif ($user->hasRole(SchoolRoles::PARENT)) {
            $parentId = $user->parentProfile?->id;

            if ($parentId) {
                $results['students'] = $this->searchStudentsForParent($like, $limitPerGroup, $parentId);
                $results['subjects'] = $this->searchSubjectsForParent($like, $limitPerGroup, $parentId);
            }
        } elseif ($user->hasRole(SchoolRoles::STUDENT)) {
            $student = $user->studentProfile;

            if ($student) {
                $results['students'] = Student::query()
                    ->with(['user', 'schoolClass'])
                    ->whereKey($student->id)
                    ->where(function ($builder) use ($like): void {
                        $builder->where('admission_no', 'like', $like)
                            ->orWhereHas('user', fn ($userQuery) => $userQuery
                                ->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like));
                    })
                    ->get();

                if ($student->class_id) {
                    $results['subjects'] = Subject::query()
                        ->with(['schoolClass', 'teacher.user'])
                        ->where('class_id', $student->class_id)
                        ->where(function ($builder) use ($like): void {
                            $builder->where('name', 'like', $like)
                                ->orWhere('code', 'like', $like);
                        })
                        ->limit($limitPerGroup)
                        ->get();
                }
            }
        }

        if ($user->hasRole(SchoolRoles::SUPER_ADMIN)) {
            $results['users'] = User::query()
                ->with('roles')
                ->where(function ($builder) use ($like): void {
                    $builder->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('role', 'like', $like);
                })
                ->latest('id')
                ->limit($limitPerGroup)
                ->get();
        }

        $results['announcements'] = $this->searchAnnouncements($user, $like, $limitPerGroup);

        return $results;
    }

    protected function searchStudents(string $like, int $limitPerGroup): Collection
    {
        return Student::query()
            ->with(['user', 'schoolClass'])
            ->where(function ($builder) use ($like): void {
                $builder->where('admission_no', 'like', $like)
                    ->orWhereHas('user', fn ($userQuery) => $userQuery
                        ->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like));
            })
            ->latest('id')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchStudentsForTeacher(string $like, int $limitPerGroup, int $teacherId): Collection
    {
        $managedClassIds = SchoolClass::query()
            ->where('class_teacher_id', $teacherId)
            ->pluck('id');

        if ($managedClassIds->isEmpty()) {
            return collect();
        }

        return Student::query()
            ->with(['user', 'schoolClass'])
            ->whereIn('class_id', $managedClassIds)
            ->where(function ($builder) use ($like): void {
                $builder->where('admission_no', 'like', $like)
                    ->orWhereHas('user', fn ($userQuery) => $userQuery
                        ->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like));
            })
            ->latest('id')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchStudentsForParent(string $like, int $limitPerGroup, int $parentId): Collection
    {
        return Student::query()
            ->with(['user', 'schoolClass'])
            ->where('parent_id', $parentId)
            ->where(function ($builder) use ($like): void {
                $builder->where('admission_no', 'like', $like)
                    ->orWhereHas('user', fn ($userQuery) => $userQuery
                        ->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like));
            })
            ->latest('id')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchTeachers(string $like, int $limitPerGroup): Collection
    {
        return Teacher::query()
            ->with('user')
            ->where(function ($builder) use ($like): void {
                $builder->where('staff_id', 'like', $like)
                    ->orWhere('specialization', 'like', $like)
                    ->orWhereHas('user', fn ($userQuery) => $userQuery
                        ->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like));
            })
            ->latest('id')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchClasses(string $like, int $limitPerGroup, ?int $classTeacherId = null): Collection
    {
        return SchoolClass::query()
            ->withCount('students')
            ->when($classTeacherId, fn ($query) => $query->where('class_teacher_id', $classTeacherId))
            ->where(function ($builder) use ($like): void {
                $builder->where('name', 'like', $like)
                    ->orWhere('level', 'like', $like)
                    ->orWhere('stream', 'like', $like);
            })
            ->orderBy('name')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchSubjects(string $like, int $limitPerGroup, ?int $teacherId = null): Collection
    {
        return Subject::query()
            ->with(['schoolClass', 'teacher.user'])
            ->when($teacherId, fn ($query) => $query->where('teacher_id', $teacherId))
            ->where(function ($builder) use ($like): void {
                $builder->where('name', 'like', $like)
                    ->orWhere('code', 'like', $like)
                    ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', $like));
            })
            ->orderBy('name')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchSubjectsForParent(string $like, int $limitPerGroup, int $parentId): Collection
    {
        $classIds = Student::query()
            ->where('parent_id', $parentId)
            ->whereNotNull('class_id')
            ->pluck('class_id');

        if ($classIds->isEmpty()) {
            return collect();
        }

        return Subject::query()
            ->with(['schoolClass', 'teacher.user'])
            ->whereIn('class_id', $classIds->unique())
            ->where(function ($builder) use ($like): void {
                $builder->where('name', 'like', $like)
                    ->orWhere('code', 'like', $like)
                    ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', $like));
            })
            ->orderBy('name')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchPayments(string $like, int $limitPerGroup): Collection
    {
        return Payment::query()
            ->with(['student.user'])
            ->where(function ($builder) use ($like): void {
                $builder->where('reference', 'like', $like)
                    ->orWhere('method', 'like', $like)
                    ->orWhere('phone_number', 'like', $like)
                    ->orWhereHas('student.user', fn ($userQuery) => $userQuery->where('name', 'like', $like));
            })
            ->latest('paid_at')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function searchAnnouncements(User $user, string $like, int $limitPerGroup): Collection
    {
        $audiences = ['all'];

        if ($user->hasRole(SchoolRoles::TEACHER)) {
            $audiences[] = 'teachers';
        }

        if ($user->hasRole(SchoolRoles::PARENT)) {
            $audiences[] = 'parents';
        }

        if ($user->hasRole(SchoolRoles::STUDENT)) {
            $audiences[] = 'students';
        }

        return Announcement::query()
            ->whereIn('audience', array_unique($audiences))
            ->where(function ($builder) use ($like): void {
                $builder->where('title', 'like', $like)
                    ->orWhere('body', 'like', $like);
            })
            ->latest('published_at')
            ->limit($limitPerGroup)
            ->get();
    }

    protected function emptyResults(): array
    {
        return [
            'students' => collect(),
            'teachers' => collect(),
            'classes' => collect(),
            'subjects' => collect(),
            'payments' => collect(),
            'users' => collect(),
            'announcements' => collect(),
        ];
    }
}

