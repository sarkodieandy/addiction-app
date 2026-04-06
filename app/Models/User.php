<?php

namespace App\Models;

use App\Support\SchoolRoles;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use HasRoles;
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'password',
        'must_change_password',
        'is_active',
        'suspended_at',
        'last_login_at',
        'last_login_ip',
        'two_factor_required',
        'session_version',
        'avatar_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'is_active' => 'boolean',
            'two_factor_required' => 'boolean',
            'suspended_at' => 'datetime',
            'last_login_at' => 'datetime',
            'session_version' => 'integer',
        ];
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function parentProfile(): HasOne
    {
        return $this->hasOne(ParentProfile::class, 'user_id');
    }

    public function teacherProfile(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function loginActivities(): HasMany
    {
        return $this->hasMany(LoginActivity::class);
    }

    public function dashboardPreferences(): HasMany
    {
        return $this->hasMany(DashboardPreference::class);
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    public function savedTableViews(): HasMany
    {
        return $this->hasMany(SavedTableView::class);
    }

    public function approvalRequests(): HasMany
    {
        return $this->hasMany(ApprovalRequest::class, 'requested_by');
    }

    public function approvedRequests(): HasMany
    {
        return $this->hasMany(ApprovalRequest::class, 'approved_by');
    }

    public function systemSettingsUpdated(): HasMany
    {
        return $this->hasMany(SystemSetting::class, 'updated_by');
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class, 'created_by');
    }

    public function communicationMessages(): HasMany
    {
        return $this->hasMany(CommunicationMessage::class, 'created_by');
    }

    public function backupSnapshots(): HasMany
    {
        return $this->hasMany(BackupSnapshot::class, 'created_by');
    }

    public function isSuspended(): bool
    {
        return ! $this->is_active || $this->suspended_at !== null;
    }

    public function dashboardRoute(): string
    {
        if ($this->hasRole(SchoolRoles::SUPER_ADMIN)) {
            return route('superadmin.dashboard');
        }

        if ($this->hasAnyRole([SchoolRoles::ADMIN, SchoolRoles::ACCOUNTANT])) {
            return route('admin.dashboard');
        }

        if ($this->hasRole(SchoolRoles::TEACHER)) {
            return route('teacher.dashboard');
        }

        if ($this->hasRole(SchoolRoles::PARENT)) {
            return route('parent.dashboard');
        }

        if ($this->hasRole(SchoolRoles::STUDENT)) {
            return route('student.dashboard');
        }

        return route('dashboard');
    }
}
