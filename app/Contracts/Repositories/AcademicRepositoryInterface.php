<?php

namespace App\Contracts\Repositories;

use App\Models\Announcement;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AcademicRepositoryInterface
{
    public function classesPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function subjectsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function examsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function announcementsPaginated(int $perPage = 12): LengthAwarePaginator;

    public function createClass(array $data): SchoolClass;

    public function updateClass(SchoolClass $schoolClass, array $data): SchoolClass;

    public function createSubject(array $data): Subject;

    public function updateSubject(Subject $subject, array $data): Subject;

    public function createExam(array $data): Exam;

    public function updateExam(Exam $exam, array $data): Exam;

    public function createAnnouncement(array $data): Announcement;

    public function updateAnnouncement(Announcement $announcement, array $data): Announcement;

    public function teacherClasses(User $user): Collection;

    public function teacherSubjects(User $user): Collection;

    public function timetableForTeacher(User $user): Collection;
}
