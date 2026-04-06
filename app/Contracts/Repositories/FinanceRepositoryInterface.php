<?php

namespace App\Contracts\Repositories;

use App\Models\Fee;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface FinanceRepositoryInterface
{
    public function feesPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function paymentsPaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function debtors(int $limit = 10): Collection;

    public function createFee(array $data): Fee;

    public function updateFee(Fee $fee, array $data): Fee;

    public function recordPayment(array $data): Payment;
}
