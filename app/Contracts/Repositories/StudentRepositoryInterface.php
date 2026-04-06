<?php

namespace App\Contracts\Repositories;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentPromotion;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StudentRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function create(array $data): Student;

    public function update(Student $student, array $data): Student;

    public function findByUser(User $user): ?Student;

    public function promote(Student $student, SchoolClass $toClass, User $actor, int $year, ?string $notes = null): StudentPromotion;
}
