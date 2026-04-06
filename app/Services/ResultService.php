<?php

namespace App\Services;

use App\Contracts\Repositories\ResultRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\Exam;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ResultService
{
    public function __construct(
        protected ResultRepositoryInterface $results
    ) {
    }

    public function paginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->results->resultsPaginated($filters, $perPage);
    }

    public function storeMany(Exam $exam, Subject $subject, array $rows, ?User $actor = null): void
    {
        $this->results->storeMany($exam, $subject, $rows);

        ActivityLog::create([
            'actor_id' => $actor?->id ?? auth()->id(),
            'subject_type' => Exam::class,
            'subject_id' => $exam->id,
            'action' => 'results.saved',
            'description' => "Saved results for {$subject->name}.",
        ]);
    }

    public function update(Result $result, array $data, ?User $actor = null): Result
    {
        $result = $this->results->updateResult($result, $data);

        ActivityLog::create([
            'actor_id' => $actor?->id ?? auth()->id(),
            'subject_type' => Result::class,
            'subject_id' => $result->id,
            'action' => 'result.updated',
            'description' => 'Updated student result.',
        ]);

        return $result;
    }

    public function reportCard(Student $student, Exam $exam): array
    {
        return $this->results->reportCard($student, $exam);
    }
}
