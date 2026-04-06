<?php

namespace App\Contracts\Repositories;

use App\Models\ApiKey;
use App\Models\ApprovalRequest;
use App\Models\BackupSnapshot;
use App\Models\CommunicationMessage;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;

interface SuperAdminRepositoryInterface
{
    public function dashboardSummary(): array;

    public function usersPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function rolesWithPermissions(): Collection;

    public function permissions(): Collection;

    public function syncRolePermissions(Role $role, array $permissions): void;

    public function settingsByGroup(): Collection;

    public function upsertSettings(string $group, array $items, ?User $actor = null): void;

    public function auditLogsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function loginActivitiesPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function approvalsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function createApprovalRequest(array $data): ApprovalRequest;

    public function decideApproval(ApprovalRequest $approvalRequest, string $status, ?string $notes, User $approver): ApprovalRequest;

    public function communicationsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    public function createAndSendCommunication(array $data, User $actor): CommunicationMessage;

    public function backupsPaginated(int $perPage = 20): LengthAwarePaginator;

    public function createBackupSnapshot(array $data, User $actor): BackupSnapshot;

    public function restoreBackupSnapshot(BackupSnapshot $snapshot, User $actor): bool;

    public function apiKeysPaginated(int $perPage = 20): LengthAwarePaginator;

    public function createApiKey(array $data, User $actor): array;

    public function revokeApiKey(ApiKey $apiKey): ApiKey;

    public function dataQualitySummary(): array;
}
