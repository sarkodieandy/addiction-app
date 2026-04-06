<?php

namespace App\Services;

use App\Contracts\Repositories\SuperAdminRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\ApiKey;
use App\Models\ApprovalRequest;
use App\Models\BackupSnapshot;
use App\Models\CommunicationMessage;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class SuperAdminService
{
    public function __construct(
        protected SuperAdminRepositoryInterface $repository
    ) {
    }

    public function dashboardSummary(): array
    {
        return $this->repository->dashboardSummary();
    }

    public function usersPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->usersPaginated($filters, $perPage);
    }

    public function createUser(array $data, User $actor): User
    {
        return DB::transaction(function () use ($data, $actor): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => $data['role'] ?? null,
                'password' => Hash::make((string) $data['password']),
                'must_change_password' => true,
                'is_active' => true,
                'session_version' => 1,
                'email_verified_at' => now(),
            ]);

            if (! empty($data['roles'])) {
                $user->syncRoles($data['roles']);
                $user->update(['role' => (string) collect($data['roles'])->first()]);
            }

            $this->audit($actor, $user, 'user.created', 'Super admin created user account.');

            return $user->refresh();
        });
    }

    public function updateUser(User $user, array $data, User $actor): User
    {
        return DB::transaction(function () use ($user, $data, $actor): User {
            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'two_factor_required' => (bool) ($data['two_factor_required'] ?? false),
            ]);

            if (! empty($data['password'])) {
                $user->password = Hash::make((string) $data['password']);
                $user->must_change_password = true;
            }

            $user->save();

            if (array_key_exists('roles', $data) && is_array($data['roles'])) {
                $user->syncRoles($data['roles']);
                $user->role = (string) collect($data['roles'])->first();
                $user->save();
            }

            $this->audit($actor, $user, 'user.updated', 'Super admin updated user account.');

            return $user->refresh();
        });
    }

    public function suspendUser(User $user, User $actor, ?string $reason = null): User
    {
        $user->forceFill([
            'is_active' => false,
            'suspended_at' => now(),
            'must_change_password' => true,
            'session_version' => $user->session_version + 1,
        ])->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }

        $this->audit($actor, $user, 'user.suspended', $reason ?: 'Super admin suspended user account.');

        return $user->refresh();
    }

    public function activateUser(User $user, User $actor): User
    {
        $user->forceFill([
            'is_active' => true,
            'suspended_at' => null,
        ])->save();

        $this->audit($actor, $user, 'user.activated', 'Super admin activated user account.');

        return $user->refresh();
    }

    public function forcePasswordReset(User $user, User $actor): User
    {
        $user->forceFill([
            'must_change_password' => true,
            'session_version' => $user->session_version + 1,
        ])->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }

        $this->audit($actor, $user, 'user.force_password_reset', 'Super admin forced a password reset.');

        return $user->refresh();
    }

    public function revokeSessions(User $user, User $actor): User
    {
        $user->forceFill([
            'session_version' => $user->session_version + 1,
        ])->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }

        $this->audit($actor, $user, 'user.sessions_revoked', 'Super admin revoked all active sessions.');

        return $user->refresh();
    }

    public function rolesWithPermissions(): Collection
    {
        return $this->repository->rolesWithPermissions();
    }

    public function permissions(): Collection
    {
        return $this->repository->permissions();
    }

    public function syncRolePermissions(Role $role, array $permissionIds, User $actor): void
    {
        $this->repository->syncRolePermissions($role, $permissionIds);

        $this->audit($actor, $role, 'role.permissions_updated', "Updated permission matrix for role {$role->name}.");
    }

    public function settingsByGroup(): Collection
    {
        return $this->repository->settingsByGroup()->map(
            fn (Collection $settings) => $settings->map(function (SystemSetting $setting): SystemSetting {
                if ($setting->type === 'json' && is_string($setting->value) && $setting->value !== '') {
                    $decoded = json_decode($setting->value, true);
                    $setting->value = is_array($decoded) ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $setting->value;
                }

                return $setting;
            })
        );
    }

    public function saveSettings(string $group, array $items, User $actor): void
    {
        $normalized = collect($items)->map(function (array $item): array {
            $value = $item['value'] ?? null;
            $type = (string) ($item['type'] ?? 'string');

            if ($type === 'json' && is_string($value) && trim($value) !== '') {
                $decoded = json_decode($value, true);
                $value = is_array($decoded) ? $decoded : $value;
            }

            return [
                'key' => trim((string) ($item['key'] ?? '')),
                'value' => $value,
                'type' => $type,
                'is_secret' => (bool) ($item['is_secret'] ?? false),
            ];
        })->all();

        $this->repository->upsertSettings($group, $normalized, $actor);

        $this->audit($actor, null, 'settings.updated', "Updated system settings group: {$group}.");
    }

    public function auditLogsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->auditLogsPaginated($filters, $perPage);
    }

    public function loginActivitiesPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->loginActivitiesPaginated($filters, $perPage);
    }

    public function approvalsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->approvalsPaginated($filters, $perPage);
    }

    public function createApprovalRequest(array $data, User $actor): ApprovalRequest
    {
        $approval = $this->repository->createApprovalRequest([
            'type' => $data['type'],
            'payload' => $data['payload'] ?? null,
            'requested_by' => $actor->id,
            'notes' => $data['notes'] ?? null,
        ]);

        $this->audit($actor, $approval, 'approval.requested', "Created approval request {$approval->reference}.");

        return $approval;
    }

    public function decideApproval(ApprovalRequest $approval, string $status, ?string $notes, User $actor): ApprovalRequest
    {
        $updated = $this->repository->decideApproval($approval, $status, $notes, $actor);

        $this->audit($actor, $updated, "approval.{$status}", "Marked approval {$updated->reference} as {$status}.");

        return $updated;
    }

    public function communicationsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->communicationsPaginated($filters, $perPage);
    }

    public function createAndSendCommunication(array $data, User $actor): CommunicationMessage
    {
        $message = $this->repository->createAndSendCommunication($data, $actor);

        $this->audit(
            $actor,
            $message,
            'communication.sent',
            "Sent communication '{$message->subject}' to {$message->recipients_count} recipients."
        );

        return $message;
    }

    public function backupsPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->backupsPaginated($perPage);
    }

    public function createBackupSnapshot(array $data, User $actor): BackupSnapshot
    {
        $snapshot = $this->repository->createBackupSnapshot($data, $actor);

        $this->audit(
            $actor,
            $snapshot,
            'backup.created',
            "Created backup snapshot {$snapshot->name} with status {$snapshot->status}."
        );

        return $snapshot;
    }

    public function restoreBackupSnapshot(BackupSnapshot $snapshot, User $actor): bool
    {
        $restored = $this->repository->restoreBackupSnapshot($snapshot, $actor);

        if ($restored) {
            $this->audit($actor, $snapshot, 'backup.restored', "Restored backup snapshot {$snapshot->name}.");
        }

        return $restored;
    }

    public function backupsDiskFileExists(BackupSnapshot $snapshot): bool
    {
        return (bool) ($snapshot->file_path && Storage::disk($snapshot->disk)->exists($snapshot->file_path));
    }

    public function apiKeysPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->apiKeysPaginated($perPage);
    }

    public function createApiKey(array $data, User $actor): array
    {
        $apiKeyData = $this->repository->createApiKey($data, $actor);

        $this->audit($actor, $apiKeyData['model'], 'apikey.created', "Created API key {$apiKeyData['model']->name}.");

        return $apiKeyData;
    }

    public function revokeApiKey(ApiKey $apiKey, User $actor): ApiKey
    {
        $updated = $this->repository->revokeApiKey($apiKey);

        $this->audit($actor, $updated, 'apikey.revoked', "Revoked API key {$updated->name}.");

        return $updated;
    }

    public function dataQualitySummary(): array
    {
        return $this->repository->dataQualitySummary();
    }

    public function exportDataset(string $dataset): Collection
    {
        return match ($dataset) {
            'users' => User::query()->with('roles')->get()->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'roles' => $user->roles->pluck('name')->implode('|'),
                'active' => $user->is_active ? 'yes' : 'no',
                'suspended_at' => optional($user->suspended_at)?->toDateTimeString(),
                'last_login_at' => optional($user->last_login_at)?->toDateTimeString(),
            ]),
            'students' => Student::query()->with(['user', 'schoolClass'])->get()->map(fn (Student $student) => [
                'id' => $student->id,
                'student_name' => $student->user?->name,
                'email' => $student->user?->email,
                'admission_no' => $student->admission_no,
                'class' => $student->schoolClass?->name,
                'gender' => $student->gender,
                'status' => $student->status,
            ]),
            'payments' => Payment::query()->with(['student.user'])->get()->map(fn (Payment $payment) => [
                'id' => $payment->id,
                'student' => $payment->student?->user?->name,
                'amount' => (float) $payment->amount,
                'method' => $payment->method,
                'reference' => $payment->reference,
                'paid_at' => optional($payment->paid_at)?->toDateTimeString(),
            ]),
            'results' => Result::query()->with(['student.user', 'subject', 'exam'])->get()->map(fn (Result $result) => [
                'id' => $result->id,
                'student' => $result->student?->user?->name,
                'subject' => $result->subject?->name,
                'exam' => $result->exam?->name,
                'class_score' => (float) $result->class_score,
                'exam_score' => (float) $result->exam_score,
                'total' => (float) $result->total,
                'grade' => $result->grade,
            ]),
            default => collect(),
        };
    }

    protected function audit(?User $actor, mixed $subject, string $action, string $description): void
    {
        ActivityLog::create([
            'actor_id' => $actor?->id,
            'subject_type' => is_object($subject) ? $subject::class : null,
            'subject_id' => is_object($subject) ? ($subject->id ?? null) : null,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
