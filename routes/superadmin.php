<?php

use App\Http\Controllers\SuperAdmin\AccessController;
use App\Http\Controllers\SuperAdmin\ApprovalController;
use App\Http\Controllers\SuperAdmin\AuditController;
use App\Http\Controllers\SuperAdmin\BackupController;
use App\Http\Controllers\SuperAdmin\CommunicationController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\DataGovernanceController;
use App\Http\Controllers\SuperAdmin\ImpersonationController;
use App\Http\Controllers\SuperAdmin\IntegrationController;
use App\Http\Controllers\SuperAdmin\SecurityController;
use App\Http\Controllers\SuperAdmin\SettingsController;
use App\Http\Controllers\SuperAdmin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'user.active', 'session.version', 'password.changed', 'role:Super Admin'])
    ->prefix('super-admin')
    ->as('superadmin.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
        Route::post('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::post('users/{user}/force-password-reset', [UserController::class, 'forcePasswordReset'])->name('users.force-password-reset');
        Route::post('users/{user}/revoke-sessions', [UserController::class, 'revokeSessions'])->name('users.revoke-sessions');
        Route::post('users/{user}/impersonate', [ImpersonationController::class, 'start'])->name('users.impersonate');

        Route::get('access-matrix', [AccessController::class, 'index'])->name('access.index');
        Route::put('access-matrix/roles/{role}', [AccessController::class, 'updateRole'])->name('access.roles.update');

        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingsController::class, 'store'])->name('settings.store');

        Route::get('security', [SecurityController::class, 'index'])->name('security.index');
        Route::post('security', [SecurityController::class, 'store'])->name('security.store');

        Route::get('audit-logs', [AuditController::class, 'index'])->name('audit.index');

        Route::get('approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::post('approvals', [ApprovalController::class, 'store'])->name('approvals.store');
        Route::post('approvals/{approvalRequest}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('approvals/{approvalRequest}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');

        Route::get('communications', [CommunicationController::class, 'index'])->name('communications.index');
        Route::post('communications', [CommunicationController::class, 'store'])->name('communications.store');

        Route::get('integrations', [IntegrationController::class, 'index'])->name('integrations.index');
        Route::post('integrations/settings', [IntegrationController::class, 'saveIntegrationSettings'])->name('integrations.settings.store');
        Route::post('integrations/api-keys', [IntegrationController::class, 'storeApiKey'])->name('integrations.api-keys.store');
        Route::post('integrations/api-keys/{apiKey}/revoke', [IntegrationController::class, 'revokeApiKey'])->name('integrations.api-keys.revoke');

        Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('backups', [BackupController::class, 'store'])->name('backups.store');
        Route::get('backups/{backupSnapshot}/download', [BackupController::class, 'download'])->name('backups.download');
        Route::post('backups/{backupSnapshot}/restore', [BackupController::class, 'restore'])->name('backups.restore');

        Route::get('data-governance', [DataGovernanceController::class, 'index'])->name('data.index');
        Route::get('data-governance/export/{dataset}', [DataGovernanceController::class, 'export'])->name('data.export');
    });
