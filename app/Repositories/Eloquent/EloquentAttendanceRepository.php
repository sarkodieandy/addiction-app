<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\AttendanceRepositoryInterface;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentAttendanceRepository implements AttendanceRepositoryInterface
{
    public function report(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->baseQuery($filters)->latest('date')->paginate($perPage)->withQueryString();
    }

    public function markForDate(SchoolClass $schoolClass, string $date, array $records, ?Teacher $teacher = null): void
    {
        DB::transaction(function () use ($schoolClass, $date, $records, $teacher) {
            foreach ($records as $record) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $record['student_id'],
                        'date' => $date,
                    ],
                    [
                        'class_id' => $schoolClass->id,
                        'teacher_id' => $teacher?->id,
                        'status' => $record['status'],
                        'remarks' => $record['remarks'] ?? null,
                    ]
                );
            }
        });
    }

    public function exportRows(array $filters = []): Collection
    {
        return $this->baseQuery($filters)->get();
    }

    public function summary(?string $date = null): array
    {
        $targetDate = $date ? now()->parse($date) : today();

        return [
            'present' => Attendance::whereDate('date', $targetDate)->where('status', 'present')->count(),
            'absent' => Attendance::whereDate('date', $targetDate)->where('status', 'absent')->count(),
            'late' => Attendance::whereDate('date', $targetDate)->where('status', 'late')->count(),
            'excused' => Attendance::whereDate('date', $targetDate)->where('status', 'excused')->count(),
        ];
    }

    protected function baseQuery(array $filters = [])
    {
        return Attendance::query()
            ->with(['student.user', 'schoolClass', 'teacher.user'])
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('date', $date))
            ->when($filters['student_id'] ?? null, fn ($query, $studentId) => $query->where('student_id', $studentId));
    }
}
