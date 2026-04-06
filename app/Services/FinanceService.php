<?php

namespace App\Services;

use App\Contracts\Repositories\FinanceRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\Fee;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class FinanceService
{
    public function __construct(
        protected FinanceRepositoryInterface $finance
    ) {
    }

    public function feesPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->finance->feesPaginated($filters, $perPage);
    }

    public function paymentsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->finance->paymentsPaginated($filters, $perPage);
    }

    public function debtors(int $limit = 10): Collection
    {
        return $this->finance->debtors($limit);
    }

    public function createFee(array $data, ?User $actor = null): Fee
    {
        $fee = $this->finance->createFee($data);
        $this->log($actor, $fee, 'fee.created', 'Created fee structure.');

        return $fee;
    }

    public function updateFee(Fee $fee, array $data, ?User $actor = null): Fee
    {
        $fee = $this->finance->updateFee($fee, $data);
        $this->log($actor, $fee, 'fee.updated', 'Updated fee structure.');

        return $fee;
    }

    public function recordPayment(array $data, ?User $actor = null): Payment
    {
        $payment = $this->finance->recordPayment($data);
        $this->log($actor, $payment, 'payment.recorded', 'Recorded payment.');

        return $payment;
    }

    public function initializeMobileMoneyPayment(array $payload): array
    {
        return [
            'status' => 'pending',
            'provider' => 'momo-placeholder',
            'reference' => $payload['reference'] ?? uniqid('momo_', true),
        ];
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
