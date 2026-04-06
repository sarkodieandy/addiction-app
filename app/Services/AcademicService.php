<?php

namespace App\Services;

use App\Contracts\Repositories\AcademicRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AcademicService
{
    public function __construct(
        protected AcademicRepositoryInterface $academics
    ) {
    }

    public function classesPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->academics->classesPaginated($filters, $perPage);
    }

    public function subjectsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->academics->subjectsPaginated($filters, $perPage);
    }

    public function examsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->academics->examsPaginated($filters, $perPage);
    }

    public function announcementsPaginated(int $perPage = 12): LengthAwarePaginator
    {
        return $this->academics->announcementsPaginated($perPage);
    }

    public function createClass(array $data, ?User $actor = null): SchoolClass
    {
        $schoolClass = $this->academics->createClass($data);
        $this->log($actor, $schoolClass, 'class.created', 'Created class.');

        return $schoolClass;
    }

    public function updateClass(SchoolClass $schoolClass, array $data, ?User $actor = null): SchoolClass
    {
        $schoolClass = $this->academics->updateClass($schoolClass, $data);
        $this->log($actor, $schoolClass, 'class.updated', 'Updated class.');

        return $schoolClass;
    }

    public function createSubject(array $data, ?User $actor = null): Subject
    {
        $subject = $this->academics->createSubject($data);
        $this->log($actor, $subject, 'subject.created', 'Created subject.');

        return $subject;
    }

    public function updateSubject(Subject $subject, array $data, ?User $actor = null): Subject
    {
        $subject = $this->academics->updateSubject($subject, $data);
        $this->log($actor, $subject, 'subject.updated', 'Updated subject.');

        return $subject;
    }

    public function createExam(array $data, ?User $actor = null): Exam
    {
        $exam = $this->academics->createExam($data);
        $this->log($actor, $exam, 'exam.created', 'Created exam.');

        return $exam;
    }

    public function updateExam(Exam $exam, array $data, ?User $actor = null): Exam
    {
        $exam = $this->academics->updateExam($exam, $data);
        $this->log($actor, $exam, 'exam.updated', 'Updated exam.');

        return $exam;
    }

    public function createAnnouncement(array $data, ?User $actor = null): Announcement
    {
        $announcement = $this->academics->createAnnouncement($data);
        $this->log($actor, $announcement, 'announcement.created', 'Published announcement.');

        return $announcement;
    }

    public function updateAnnouncement(Announcement $announcement, array $data, ?User $actor = null): Announcement
    {
        $announcement = $this->academics->updateAnnouncement($announcement, $data);
        $this->log($actor, $announcement, 'announcement.updated', 'Updated announcement.');

        return $announcement;
    }

    public function teacherClasses(User $user): Collection
    {
        return $this->academics->teacherClasses($user);
    }

    public function teacherSubjects(User $user): Collection
    {
        return $this->academics->teacherSubjects($user);
    }

    public function timetableForTeacher(User $user): Collection
    {
        return $this->academics->timetableForTeacher($user);
    }

    protected function log(?User $actor, object $subject, string $action, string $description): void
    {
        ActivityLog::create([
            'actor_id' => $actor?->id ?? auth()->id(),
            'subject_type' => $subject::class,
            'subject_id' => $subject->id,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
