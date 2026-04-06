<?php

namespace Database\Seeders;

use App\Models\ParentProfile;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\SchoolRoles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $classes = SchoolClass::all();
        $parent = ParentProfile::first();

        $studentUser = User::where('email', 'student@schoolhub.test')->first();
        Student::updateOrCreate(
            ['admission_no' => 'ADM-1001'],
            [
                'user_id' => $studentUser->id,
                'class_id' => $classes->first()?->id,
                'parent_id' => $parent?->id,
                'dob' => now()->subYears(13)->toDateString(),
                'gender' => 'Male',
                'address' => 'Madina, Accra',
                'medical_info' => ['blood_group' => 'O+', 'allergies' => 'None'],
                'guardian_info' => ['name' => $parent?->user?->name, 'phone' => $parent?->phone],
                'admission_date' => now()->subYears(2)->toDateString(),
                'status' => 'active',
            ]
        );

        foreach (range(2, 6) as $index) {
            $user = User::firstOrCreate(
                ['email' => "student{$index}@schoolhub.test"],
                [
                    'name' => fake()->name(),
                    'phone' => '05500010'.$index,
                    'role' => SchoolRoles::STUDENT,
                    'password' => Hash::make('Password123!'),
                    'must_change_password' => false,
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([SchoolRoles::STUDENT]);

            Student::updateOrCreate(
                ['admission_no' => 'ADM-100'.$index],
                [
                    'user_id' => $user->id,
                    'class_id' => $classes[$index % max(1, $classes->count())]?->id,
                    'parent_id' => $parent?->id,
                    'dob' => now()->subYears(rand(9, 15))->toDateString(),
                    'gender' => $index % 2 === 0 ? 'Female' : 'Male',
                    'address' => fake()->streetAddress(),
                    'medical_info' => ['blood_group' => 'A+', 'allergies' => null],
                    'guardian_info' => ['name' => $parent?->user?->name, 'phone' => $parent?->phone],
                    'admission_date' => now()->subMonths(rand(4, 16))->toDateString(),
                    'status' => 'active',
                ]
            );
        }
    }
}
