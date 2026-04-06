<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\SuperAdminRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\ApiKey;
use App\Models\ApprovalRequest;
use App\Models\BackupSnapshot;
use App\Models\CommunicationMessage;
use App\Models\CommunicationRecipient;
use App\Models\FeeBill;
use App\Models\LoginActivity;
use App\Models\ParentProfile;
use App\Models\Payment;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\SystemSetting;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class EloquentSuperAdminRepository implements SuperAdminRepositoryInterface
{
    public function dashboardSummary(): array
    {
        $failedLastDay = LoginActivity::query()
            ->where('status', 'failed')
            ->where('created_at', '>=', now()->subDay())
            ->count();

        return [
            'stats' => [
                'users_total' => User::count(),
                'users_active' => User::query()->where('is_active', true)->whereNull('suspended_at')->count(),
                'users_suspended' => User::query()->where(function ($query): void {
                    $query->where('is_active', false)->orWhereNotNull('suspended_at');
                })->count(),
                'super_admins' => User::role('Super Admin')->count(),
                'pending_approvals' => ApprovalRequest::query()->where('status', 'pending')->count(),
                'failed_logins_24h' => $failedLastDay,
                'api_keys_active' => ApiKey::query()->whereNull('revoked_at')->count(),
                'backups_completed' => BackupSnapshot::query()->where('status', 'completed')->count(),
            ],
            'module_counts' => [
                'students' => Student::count(),
                'teachers' => Teacher::count(),
                'parents' => ParentProfile::count(),
                'classes' => SchoolClass::count(),
                'payments' => Payment::count(),
                'results' => Result::count(),
            ],
            'recent_audits' => ActivityLog::query()
                ->with('actor')
                ->latest()
                ->take(10)
                ->get(),
            'security_alerts' => LoginActivity::query()
                ->select('ip_address', DB::raw('COUNT(*) as failed_attempts'))
                ->where('status', 'failed')
                ->whereNotNull('ip_address')
                ->where('created_at', '>=', now()->subDay())
                ->groupBy('ip_address')
                ->havingRaw('COUNT(*) >= 5')
                ->orderByDesc('failed_attempts')
                ->take(10)
                ->get(),
            'recent_backups' => BackupSnapshot::query()->with('creator')->latest()->take(6)->get(),
            'recent_communications' => CommunicationMessage::query()->with('creator')->latest()->take(6)->get(),
        ];
    }

    public function usersPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = User::query()->with('roles')->latest();

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['role'])) {
            $role = (string) $filters['role'];
            $query->whereHas('roles', fn ($builder) => $builder->where('name', $role));
        }

        if (($filters['status'] ?? null) === 'active') {
            $query->where('is_active', true)->whereNull('suspended_at');
        }

        if (($filters['status'] ?? null) === 'suspended') {
            $query->where(function ($builder): void {
                $builder->where('is_active', false)->orWhereNotNull('suspended_at');
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function rolesWithPermissions(): Collection
    {
        return Role::query()->with('permissions')->orderBy('name')->get();
    }

    public function permissions(): Collection
    {
        return Permission::query()->orderBy('name')->get();
    }

    public function syncRolePermissions(Role $role, array $permissions): void
    {
        $role->syncPermissions($permissions);
    }

    public function settingsByGroup(): Collection
    {
        return SystemSetting::query()
            ->orderBy('group')
            ->orderBy('key')
            ->get()
            ->groupBy('group');
    }

    public function upsertSettings(string $group, array $items, ?User $actor = null): void
    {
        foreach ($items as $item) {
            $key = trim((string) ($item['key'] ?? ''));

            if ($key === '') {
                continue;
            }

            $value = $item['value'] ?? null;
            $type = (string) ($item['type'] ?? 'string');
            $isSecret = (bool) ($item['is_secret'] ?? false);

            if (is_array($value)) {
                $value = json_encode($value);
                $type = 'json';
            }

            SystemSetting::updateOrCreate(
                ['group' => $group, 'key' => $key],
                [
                    'value' => $value !== null ? (string) $value : null,
                    'type' => $type,
                    'is_secret' => $isSecret,
                    'updated_by' => $actor?->id,
                ]
            );
        }
    }

    public function auditLogsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = ActivityLog::query()->with('actor')->latest();

        if (! empty($filters['action'])) {
            $query->where('action', (string) $filters['action']);
        }

        if (! empty($filters['actor_id'])) {
            $query->where('actor_id', (int) $filters['actor_id']);
        }

        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function loginActivitiesPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = LoginActivity::query()->with('user')->latest();

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['email'])) {
            $query->where('email', 'like', '%'.trim((string) $filters['email']).'%');
        }

        if (! empty($filters['ip_address'])) {
            $query->where('ip_address', 'like', '%'.trim((string) $filters['ip_address']).'%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function approvalsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = ApprovalRequest::query()
            ->with(['requester', 'approver'])
            ->latest('requested_at');

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', (string) $filters['type']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function createApprovalRequest(array $data): ApprovalRequest
    {
        return ApprovalRequest::create([
            'reference' => $this->nextApprovalReference(),
            'type' => (string) $data['type'],
            'payload' => $data['payload'] ?? null,
            'status' => 'pending',
            'requested_by' => (int) $data['requested_by'],
            'notes' => $data['notes'] ?? null,
            'requested_at' => now(),
        ]);
    }

    public function decideApproval(ApprovalRequest $approvalRequest, string $status, ?string $notes, User $approver): ApprovalRequest
    {
        $approvalRequest->fill([
            'status' => $status,
            'approved_by' => $approver->id,
            'notes' => $notes,
            'decided_at' => now(),
        ])->save();

        return $approvalRequest->refresh();
    }

    public function communicationsPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = CommunicationMessage::query()
            ->with('creator')
            ->withCount('recipients')
            ->latest();

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['channel'])) {
            $query->where('channel', (string) $filters['channel']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function createAndSendCommunication(array $data, User $actor): CommunicationMessage
    {
        return DB::transaction(function () use ($data, $actor): CommunicationMessage {
            $message = CommunicationMessage::create([
                'subject' => (string) $data['subject'],
                'body' => (string) $data['body'],
                'channel' => (string) ($data['channel'] ?? 'announcement'),
                'audience_type' => (string) ($data['audience_type'] ?? 'role'),
                'status' => 'sent',
                'sent_at' => now(),
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'meta' => [
                    'audience_value' => $data['audience_value'] ?? null,
                ],
                'created_by' => $actor->id,
            ]);

            $recipientUserIds = $this->resolveAudienceUserIds(
                (string) ($data['audience_type'] ?? 'role'),
                $data['audience_value'] ?? null
            );

            $rows = $recipientUserIds->map(function (int $userId) use ($message): array {
                return [
                    'communication_message_id' => $message->id,
                    'user_id' => $userId,
                    'status' => 'delivered',
                    'delivered_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->all();

            if ($rows !== []) {
                CommunicationRecipient::insert($rows);
            }

            if (($data['channel'] ?? 'announcement') === 'announcement') {
                Announcement::create([
                    'title' => $message->subject,
                    'body' => $message->body,
                    'audience' => $this->announcementAudience((string) ($data['audience_type'] ?? 'role'), $data['audience_value'] ?? null),
                    'published_at' => now(),
                    'created_by' => $actor->id,
                ]);
            }

            return $message->loadCount('recipients');
        });
    }

    public function backupsPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return BackupSnapshot::query()
            ->with('creator')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createBackupSnapshot(array $data, User $actor): BackupSnapshot
    {
        $snapshot = BackupSnapshot::create([
            'name' => (string) ($data['name'] ?? 'manual-backup'),
            'disk' => 'local',
            'status' => 'pending',
            'created_by' => $actor->id,
            'meta' => [
                'connection' => config('database.default'),
            ],
        ]);

        try {
            $connection = (string) config('database.default');
            $filename = 'backups/'.$snapshot->id.'_'.Str::slug($snapshot->name).'-'.now()->format('Ymd_His');

            if ($connection === 'sqlite') {
                $source = (string) config('database.connections.sqlite.database');

                if ($source === '' || ! file_exists($source)) {
                    throw new \RuntimeException('SQLite database file not found.');
                }

                $path = $filename.'.sqlite';
                Storage::disk('local')->put($path, file_get_contents($source));

                $snapshot->update([
                    'status' => 'completed',
                    'file_path' => $path,
                    'size_bytes' => Storage::disk('local')->size($path),
                    'completed_at' => now(),
                    'meta' => [
                        'connection' => $connection,
                        'type' => 'full-file-copy',
                    ],
                ]);

                return $snapshot->refresh();
            }

            $path = $filename.'.json';
            $payload = [
                'generated_at' => now()->toDateTimeString(),
                'connection' => $connection,
                'stats' => [
                    'users' => User::count(),
                    'students' => Student::count(),
                    'payments' => Payment::count(),
                    'results' => Result::count(),
                    'fee_bills' => FeeBill::count(),
                ],
            ];

            Storage::disk('local')->put($path, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            $snapshot->update([
                'status' => 'completed',
                'file_path' => $path,
                'size_bytes' => Storage::disk('local')->size($path),
                'completed_at' => now(),
                'meta' => [
                    'connection' => $connection,
                    'type' => 'logical-summary',
                ],
            ]);
        } catch (\Throwable $exception) {
            $snapshot->update([
                'status' => 'failed',
                'meta' => [
                    'connection' => config('database.default'),
                    'error' => $exception->getMessage(),
                ],
            ]);
        }

        return $snapshot->refresh();
    }

    public function restoreBackupSnapshot(BackupSnapshot $snapshot, User $actor): bool
    {
        if ($snapshot->status !== 'completed' || ! $snapshot->file_path || ! Storage::disk($snapshot->disk)->exists($snapshot->file_path)) {
            return false;
        }

        $connection = (string) config('database.default');

        if ($connection !== 'sqlite' || ! Str::endsWith($snapshot->file_path, '.sqlite')) {
            return false;
        }

        $targetPath = (string) config('database.connections.sqlite.database');

        if ($targetPath === '') {
            return false;
        }

        $backupPath = Storage::disk($snapshot->disk)->path($snapshot->file_path);
        copy($backupPath, $targetPath);

        ActivityLog::create([
            'actor_id' => $actor->id,
            'subject_type' => BackupSnapshot::class,
            'subject_id' => $snapshot->id,
            'action' => 'backup.restored',
            'description' => "Restored backup snapshot {$snapshot->name}.",
            'properties' => [
                'path' => $snapshot->file_path,
            ],
        ]);

        return true;
    }

    public function apiKeysPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return ApiKey::query()
            ->with('creator')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createApiKey(array $data, User $actor): array
    {
        $prefix = Str::upper(Str::random(6));
        $secret = Str::random(48);
        $plainText = $prefix.'.'.$secret;

        $model = ApiKey::create([
            'name' => (string) $data['name'],
            'token_prefix' => $prefix,
            'token_hash' => hash('sha256', $plainText),
            'abilities' => $data['abilities'] ?? [],
            'expires_at' => $data['expires_at'] ?? null,
            'created_by' => $actor->id,
        ]);

        return [
            'model' => $model,
            'plain_text' => $plainText,
        ];
    }

    public function revokeApiKey(ApiKey $apiKey): ApiKey
    {
        $apiKey->forceFill([
            'revoked_at' => now(),
        ])->save();

        return $apiKey->refresh();
    }

    public function dataQualitySummary(): array
    {
        $duplicateEmails = User::query()
            ->select('email', DB::raw('COUNT(*) as total'))
            ->whereNotNull('email')
            ->groupBy('email')
            ->havingRaw('COUNT(*) > 1')
            ->orderByDesc('total')
            ->get();

        $duplicatePhones = User::query()
            ->select('phone', DB::raw('COUNT(*) as total'))
            ->whereNotNull('phone')
            ->groupBy('phone')
            ->havingRaw('COUNT(*) > 1')
            ->orderByDesc('total')
            ->get();

        $duplicateAdmissionNumbers = Student::query()
            ->select('admission_no', DB::raw('COUNT(*) as total'))
            ->whereNotNull('admission_no')
            ->groupBy('admission_no')
            ->havingRaw('COUNT(*) > 1')
            ->orderByDesc('total')
            ->get();

        $inconsistentResults = Result::query()
            ->get(['class_score', 'exam_score', 'total'])
            ->filter(fn (Result $result): bool => abs(((float) $result->class_score + (float) $result->exam_score) - (float) $result->total) > 0.01)
            ->count();

        return [
            'duplicate_emails' => $duplicateEmails,
            'duplicate_phones' => $duplicatePhones,
            'duplicate_admission_numbers' => $duplicateAdmissionNumbers,
            'orphan_students' => Student::query()->doesntHave('user')->count(),
            'orphan_fee_bills' => FeeBill::query()->doesntHave('student')->count(),
            'payments_without_bill' => Payment::query()->doesntHave('feeBill')->count(),
            'inconsistent_results' => $inconsistentResults,
        ];
    }

    protected function resolveAudienceUserIds(string $audienceType, mixed $audienceValue): Collection
    {
        return match ($audienceType) {
            'all' => User::query()->pluck('id'),
            'role' => $this->resolveRoleAudience($audienceValue),
            'class' => $this->resolveClassAudience($audienceValue),
            'user' => $this->resolveUserAudience($audienceValue),
            default => collect(),
        };
    }

    protected function resolveRoleAudience(mixed $audienceValue): Collection
    {
        $role = trim((string) $audienceValue);

        if ($role === '') {
            return collect();
        }

        return User::query()->role($role)->pluck('id');
    }

    protected function resolveClassAudience(mixed $audienceValue): Collection
    {
        $classId = (int) $audienceValue;

        if (! $classId) {
            return collect();
        }

        $studentUserIds = Student::query()->where('class_id', $classId)->pluck('user_id')->filter();
        $parentIds = Student::query()->where('class_id', $classId)->pluck('parent_id')->filter();
        $parentUserIds = ParentProfile::query()->whereIn('id', $parentIds)->pluck('user_id')->filter();

        $teacherUserId = SchoolClass::query()
            ->with('classTeacher')
            ->find($classId)
            ?->classTeacher
            ?->user_id;

        $all = $studentUserIds->merge($parentUserIds);

        if ($teacherUserId) {
            $all->push($teacherUserId);
        }

        return $all->unique()->values();
    }

    protected function resolveUserAudience(mixed $audienceValue): Collection
    {
        $ids = collect(explode(',', (string) $audienceValue))
            ->map(fn ($value) => (int) trim($value))
            ->filter();

        if ($ids->isEmpty()) {
            return collect();
        }

        return User::query()->whereIn('id', $ids)->pluck('id');
    }

    protected function announcementAudience(string $audienceType, mixed $audienceValue): string
    {
        if ($audienceType === 'role' && is_string($audienceValue)) {
            $normalized = Str::of($audienceValue)->lower()->trim()->value();

            return match ($normalized) {
                'teacher' => 'teachers',
                'parent' => 'parents',
                'student' => 'students',
                default => 'all',
            };
        }

        return 'all';
    }

    protected function nextApprovalReference(): string
    {
        return 'APR-'.Carbon::now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }
}
