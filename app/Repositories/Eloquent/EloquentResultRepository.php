<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\ResultRepositoryInterface;
use App\Models\Exam;
use App\Models\FeeBill;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Support\GradeCalculator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EloquentResultRepository implements ResultRepositoryInterface
{
    public function resultsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return Result::query()
            ->with(['student.user', 'student.schoolClass', 'subject', 'exam'])
            ->when($filters['exam_id'] ?? null, fn ($query, $examId) => $query->where('exam_id', $examId))
            ->when($filters['subject_id'] ?? null, fn ($query, $subjectId) => $query->where('subject_id', $subjectId))
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('class_id', $classId)))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function storeMany(Exam $exam, Subject $subject, array $rows): void
    {
        DB::transaction(function () use ($exam, $subject, $rows) {
            foreach ($rows as $row) {
                $total = GradeCalculator::total($row['class_score'], $row['exam_score']);

                Result::updateOrCreate(
                    [
                        'student_id' => $row['student_id'],
                        'subject_id' => $subject->id,
                        'exam_id' => $exam->id,
                    ],
                    [
                        'class_score' => $row['class_score'],
                        'exam_score' => $row['exam_score'],
                        'total' => $total,
                        'grade' => GradeCalculator::grade($total),
                        'remarks' => $row['remarks'] ?? null,
                    ]
                );
            }
        });
    }

    public function updateResult(Result $result, array $data): Result
    {
        $total = GradeCalculator::total($data['class_score'], $data['exam_score']);

        $result->update([
            'class_score' => $data['class_score'],
            'exam_score' => $data['exam_score'],
            'total' => $total,
            'grade' => GradeCalculator::grade($total),
            'remarks' => $data['remarks'] ?? null,
        ]);

        return $result->fresh(['student.user', 'subject', 'exam']);
    }

    public function reportCard(Student $student, Exam $exam): array
    {
        $results = Result::query()
            ->with('subject')
            ->where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->orderByDesc('total')
            ->get();

        $attendanceRate = $student->attendanceRecords()->count() > 0
            ? round(($student->attendanceRecords()->where('status', 'present')->count() / max(1, $student->attendanceRecords()->count())) * 100, 2)
            : 0;

        return [
            'student' => $student->load(['user', 'schoolClass', 'parentProfile.user']),
            'exam' => $exam->load('schoolClass'),
            'results' => $results,
            'average' => round($results->avg('total') ?? 0, 2),
            'attendance_rate' => $attendanceRate,
            'fee_balance' => FeeBill::where('student_id', $student->id)->sum('balance'),
        ];
    }
}
