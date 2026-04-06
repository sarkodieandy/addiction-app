<?php

namespace App\Services;

use App\Contracts\Repositories\StudentRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudentService
{
    public function __construct(
        protected StudentRepositoryInterface $students
    ) {
    }

    public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->students->paginate($filters, $perPage);
    }

    public function create(array $data, ?User $actor = null): Student
    {
        $student = $this->students->create($data);
        $this->log($actor, $student, 'student.created', 'Created student profile.');

        return $student;
    }

    public function update(Student $student, array $data, ?User $actor = null): Student
    {
        $student = $this->students->update($student, $data);
        $this->log($actor, $student, 'student.updated', 'Updated student profile.');

        return $student;
    }

    public function promote(Student $student, SchoolClass $toClass, int $year, ?string $notes = null, ?User $actor = null): void
    {
        $this->students->promote($student, $toClass, $actor ?? auth()->user(), $year, $notes);
        $this->log($actor, $student, 'student.promoted', "Promoted student to {$toClass->name}.");
    }

    protected function log(?User $actor, Student $student, string $action, string $description): void
    {
        ActivityLog::create([
            'actor_id' => $actor?->id ?? auth()->id(),
            'subject_type' => Student::class,
            'subject_id' => $student->id,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
