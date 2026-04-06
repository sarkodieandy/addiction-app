<?php

namespace App\Imports;

use App\Models\ParentProfile;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\SchoolRoles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithHeadingRow
{
    public function __construct(
        protected int $classId
    ) {
    }

    /**
     * @param  array<string, mixed>  $row
     */
    public function model(array $row): ?Model
    {
        $schoolClass = SchoolClass::findOrFail($this->classId);

        return DB::transaction(function () use ($row, $schoolClass) {
            $studentUser = User::firstOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['name'],
                    'phone' => $row['phone'] ?? null,
                    'role' => SchoolRoles::STUDENT,
                    'password' => Hash::make($row['password'] ?? 'Password123!'),
                    'must_change_password' => true,
                    'email_verified_at' => now(),
                ]
            );

            $studentUser->syncRoles([SchoolRoles::STUDENT]);

            $parentProfile = null;

            if (! empty($row['parent_email'])) {
                $parentUser = User::firstOrCreate(
                    ['email' => $row['parent_email']],
                    [
                        'name' => $row['parent_name'] ?? "{$row['name']} Guardian",
                        'phone' => $row['parent_phone'] ?? null,
                        'role' => SchoolRoles::PARENT,
                        'password' => Hash::make('Password123!'),
                        'must_change_password' => true,
                        'email_verified_at' => now(),
                    ]
                );

                $parentUser->syncRoles([SchoolRoles::PARENT]);

                $parentProfile = ParentProfile::firstOrCreate(
                    ['user_id' => $parentUser->id],
                    [
                        'occupation' => $row['parent_occupation'] ?? 'Guardian',
                        'phone' => $row['parent_phone'] ?? null,
                        'address' => $row['address'] ?? null,
                    ]
                );
            }

            return Student::updateOrCreate(
                ['admission_no' => $row['admission_no']],
                [
                    'user_id' => $studentUser->id,
                    'class_id' => $schoolClass->id,
                    'parent_id' => $parentProfile?->id,
                    'dob' => $row['dob'] ?? null,
                    'gender' => $row['gender'] ?? null,
                    'address' => $row['address'] ?? null,
                    'medical_info' => [
                        'blood_group' => $row['blood_group'] ?? null,
                        'allergies' => $row['allergies'] ?? null,
                    ],
                    'guardian_info' => [
                        'name' => $row['parent_name'] ?? null,
                        'phone' => $row['parent_phone'] ?? null,
                    ],
                    'admission_date' => $row['admission_date'] ?? now()->toDateString(),
                    'status' => $row['status'] ?? 'active',
                ]
            );
        });
    }
}
