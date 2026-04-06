<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\FinanceRepositoryInterface;
use App\Models\Fee;
use App\Models\FeeBill;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EloquentFinanceRepository implements FinanceRepositoryInterface
{
    public function feesPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Fee::query()
            ->with('schoolClass')
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->latest('year')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paymentsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Payment::query()
            ->with(['student.user', 'student.schoolClass', 'feeBill.fee'])
            ->when($filters['student_id'] ?? null, fn ($query, $studentId) => $query->where('student_id', $studentId))
            ->latest('paid_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function debtors(int $limit = 10): Collection
    {
        return FeeBill::query()
            ->with(['student.user', 'student.schoolClass', 'fee'])
            ->where('balance', '>', 0)
            ->orderByDesc('balance')
            ->limit($limit)
            ->get();
    }

    public function createFee(array $data): Fee
    {
        return DB::transaction(function () use ($data) {
            $fee = Fee::create([
                'class_id' => $data['class_id'],
                'name' => $data['name'],
                'amount' => $data['amount'],
                'year' => $data['year'],
                'term' => $data['term'],
                'due_date' => $data['due_date'] ?? null,
                'description' => $data['description'] ?? null,
            ]);

            if ($data['auto_bill_students'] ?? false) {
                $fee->schoolClass?->students?->each(function ($student) use ($fee) {
                    FeeBill::updateOrCreate(
                        ['fee_id' => $fee->id, 'student_id' => $student->id],
                        [
                            'billed_amount' => $fee->amount,
                            'balance' => $fee->amount,
                            'status' => 'unpaid',
                            'due_date' => $fee->due_date,
                        ]
                    );
                });
            }

            return $fee->fresh('schoolClass');
        });
    }

    public function updateFee(Fee $fee, array $data): Fee
    {
        $fee->update([
            'class_id' => $data['class_id'],
            'name' => $data['name'],
            'amount' => $data['amount'],
            'year' => $data['year'],
            'term' => $data['term'],
            'due_date' => $data['due_date'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return $fee->fresh('schoolClass');
    }

    public function recordPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $feeBill = ! empty($data['fee_bill_id'])
                ? FeeBill::findOrFail($data['fee_bill_id'])
                : FeeBill::where('student_id', $data['student_id'])->where('balance', '>', 0)->oldest('due_date')->first();

            $payment = Payment::create([
                'student_id' => $data['student_id'],
                'fee_bill_id' => $feeBill?->id,
                'received_by' => Auth::id(),
                'amount' => $data['amount'],
                'method' => $data['method'],
                'reference' => $data['reference'] ?? null,
                'phone_number' => $data['phone_number'] ?? null,
                'notes' => $data['notes'] ?? null,
                'paid_at' => $data['paid_at'] ?? now(),
            ]);

            if ($feeBill) {
                $feeBill->balance = max(0, (float) $feeBill->balance - (float) $payment->amount);
                $feeBill->status = $feeBill->balance <= 0 ? 'paid' : 'partial';
                $feeBill->save();
            }

            return $payment->fresh(['student.user', 'feeBill.fee']);
        });
    }
}
