<?php

namespace App\Contracts\Repositories;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AttendanceRepositoryInterface
{
    public function report(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function markForDate(SchoolClass $schoolClass, string $date, array $records, ?Teacher $teacher = null): void;

    public function exportRows(array $filters = []): Collection;

    public function summary(?string $date = null): array;
}
