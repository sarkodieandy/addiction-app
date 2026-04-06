<?php

namespace App\Services;

use App\Contracts\Repositories\DashboardRepositoryInterface;
use App\Models\User;

class DashboardService
{
    public function __construct(
        protected DashboardRepositoryInterface $dashboardRepository
    ) {
    }

    public function adminSummary(string $period = '30d'): array
    {
        return $this->dashboardRepository->adminSummary($period);
    }

    public function accountantSummary(string $period = '30d'): array
    {
        return $this->dashboardRepository->accountantSummary($period);
    }

    public function teacherSummary(User $user, string $period = '30d'): array
    {
        return $this->dashboardRepository->teacherSummary($user, $period);
    }

    public function parentSummary(User $user, string $period = '30d'): array
    {
        return $this->dashboardRepository->parentSummary($user, $period);
    }

    public function studentSummary(User $user, string $period = '30d'): array
    {
        return $this->dashboardRepository->studentSummary($user, $period);
    }
}
