<?php

namespace App\Contracts\Repositories;

use App\Models\User;

interface DashboardRepositoryInterface
{
    public function adminSummary(string $period = '30d'): array;

    public function accountantSummary(string $period = '30d'): array;

    public function teacherSummary(User $user, string $period = '30d'): array;

    public function parentSummary(User $user, string $period = '30d'): array;

    public function studentSummary(User $user, string $period = '30d'): array;
}
