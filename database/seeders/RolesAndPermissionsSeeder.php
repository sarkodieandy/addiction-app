<?php

namespace Database\Seeders;

use App\Support\SchoolRoles;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage students',
            'manage classes',
            'manage subjects',
            'manage fees',
            'record payments',
            'manage attendance',
            'manage exams',
            'manage results',
            'manage announcements',
            'view parent portal',
            'view student portal',
            'manage users',
            'manage roles permissions',
            'manage settings',
            'manage integrations',
            'manage backups',
            'manage approvals',
            'view audit logs',
            'manage communications',
            'manage security',
            'manage data governance',
            'impersonate users',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $rolePermissions = [
            SchoolRoles::SUPER_ADMIN => $permissions,
            SchoolRoles::ADMIN => [
                'manage students',
                'manage classes',
                'manage subjects',
                'manage fees',
                'record payments',
                'manage attendance',
                'manage exams',
                'manage results',
                'manage announcements',
                'view parent portal',
                'view student portal',
            ],
            SchoolRoles::ACCOUNTANT => ['manage fees', 'record payments', 'manage announcements'],
            SchoolRoles::TEACHER => ['manage attendance', 'manage results'],
            SchoolRoles::PARENT => ['view parent portal'],
            SchoolRoles::STUDENT => ['view student portal'],
        ];

        foreach ($rolePermissions as $roleName => $items) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($items);
        }
    }
}
