<?php

namespace App\Contracts\Repositories;

use App\Models\Exam;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ResultRepositoryInterface
{
    public function resultsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function storeMany(Exam $exam, Subject $subject, array $rows): void;

    public function updateResult(Result $result, array $data): Result;

    public function reportCard(Student $student, Exam $exam): array;
}
