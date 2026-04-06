<?php

namespace App\Services;

use App\Contracts\Repositories\AttendanceRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AttendanceService
{
    public function __construct(
        protected AttendanceRepositoryInterface $attendance
    ) {
    }

    public function report(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->attendance->report($filters, $perPage);
    }

    public function mark(SchoolClass $schoolClass, string $date, array $records, ?User $actor = null): void
    {
        $teacher = $actor?->teacherProfile ?? auth()->user()?->teacherProfile;
        $this->attendance->markForDate($schoolClass, $date, $records, $teacher);

        ActivityLog::create([
            'actor_id' => $actor?->id ?? auth()->id(),
            'subject_type' => SchoolClass::class,
            'subject_id' => $schoolClass->id,
            'action' => 'attendance.marked',
            'description' => "Marked attendance for {$schoolClass->name} on {$date}.",
        ]);
    }

    public function exportRows(array $filters = []): Collection
    {
        return $this->attendance->exportRows($filters);
    }

    public function summary(?string $date = null): array
    {
        return $this->attendance->summary($date);
    }
}
