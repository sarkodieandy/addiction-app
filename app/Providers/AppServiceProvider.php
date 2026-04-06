<?php

namespace App\Providers;

use App\Contracts\Repositories\AcademicRepositoryInterface;
use App\Contracts\Repositories\AttendanceRepositoryInterface;
use App\Contracts\Repositories\DashboardRepositoryInterface;
use App\Contracts\Repositories\FinanceRepositoryInterface;
use App\Contracts\Repositories\ResultRepositoryInterface;
use App\Contracts\Repositories\SearchRepositoryInterface;
use App\Contracts\Repositories\StudentRepositoryInterface;
use App\Contracts\Repositories\SuperAdminRepositoryInterface;
use App\Repositories\Eloquent\EloquentAcademicRepository;
use App\Repositories\Eloquent\EloquentAttendanceRepository;
use App\Repositories\Eloquent\EloquentDashboardRepository;
use App\Repositories\Eloquent\EloquentFinanceRepository;
use App\Repositories\Eloquent\EloquentResultRepository;
use App\Repositories\Eloquent\EloquentSearchRepository;
use App\Repositories\Eloquent\EloquentStudentRepository;
use App\Repositories\Eloquent\EloquentSuperAdminRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DashboardRepositoryInterface::class, EloquentDashboardRepository::class);
        $this->app->bind(StudentRepositoryInterface::class, EloquentStudentRepository::class);
        $this->app->bind(AcademicRepositoryInterface::class, EloquentAcademicRepository::class);
        $this->app->bind(FinanceRepositoryInterface::class, EloquentFinanceRepository::class);
        $this->app->bind(AttendanceRepositoryInterface::class, EloquentAttendanceRepository::class);
        $this->app->bind(ResultRepositoryInterface::class, EloquentResultRepository::class);
        $this->app->bind(SuperAdminRepositoryInterface::class, EloquentSuperAdminRepository::class);
        $this->app->bind(SearchRepositoryInterface::class, EloquentSearchRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
