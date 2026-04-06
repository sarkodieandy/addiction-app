<?php

namespace Database\Seeders;

use App\Models\ParentProfile;
use App\Models\Teacher;
use App\Models\User;
use App\Support\SchoolRoles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'System Owner',
                'email' => 'superadmin@schoolhub.test',
                'phone' => '0550000001',
                'role' => SchoolRoles::SUPER_ADMIN,
            ],
            [
                'name' => 'Ama Mensah',
                'email' => 'admin@schoolhub.test',
                'phone' => '0550000002',
                'role' => SchoolRoles::ADMIN,
            ],
            [
                'name' => 'Kwame Asiedu',
                'email' => 'accountant@schoolhub.test',
                'phone' => '0550000003',
                'role' => SchoolRoles::ACCOUNTANT,
            ],
            [
                'name' => 'Mr. K. Boateng',
                'email' => 'teacher@schoolhub.test',
                'phone' => '0550000004',
                'role' => SchoolRoles::TEACHER,
            ],
            [
                'name' => 'Mrs. Esi Addo',
                'email' => 'parent@schoolhub.test',
                'phone' => '0550000005',
                'role' => SchoolRoles::PARENT,
            ],
            [
                'name' => 'Kojo Addo',
                'email' => 'student@schoolhub.test',
                'phone' => '0550000006',
                'role' => SchoolRoles::STUDENT,
            ],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'role' => $data['role'],
                    'password' => Hash::make('Password123!'),
                    'must_change_password' => false,
                    'is_active' => true,
                    'two_factor_required' => $data['role'] === SchoolRoles::SUPER_ADMIN,
                    'session_version' => 1,
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$data['role']]);
        }

        $teacherUser = User::where('email', 'teacher@schoolhub.test')->first();
        Teacher::updateOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'staff_id' => 'TCH-1001',
                'specialization' => 'Mathematics and Science',
                'hire_date' => now()->subYears(4)->toDateString(),
            ]
        );

        $parentUser = User::where('email', 'parent@schoolhub.test')->first();
        ParentProfile::updateOrCreate(
            ['user_id' => $parentUser->id],
            [
                'occupation' => 'Trader',
                'phone' => $parentUser->phone,
                'address' => 'Madina, Accra',
            ]
        );
    }
}
