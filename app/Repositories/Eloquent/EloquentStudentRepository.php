<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\StudentRepositoryInterface;
use App\Models\ParentProfile;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentPromotion;
use App\Models\User;
use App\Support\SchoolRoles;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EloquentStudentRepository implements StudentRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Student::query()
            ->with(['user', 'schoolClass', 'parentProfile.user'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('admission_no', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($userQuery) => $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Student
    {
        return DB::transaction(fn () => $this->persistStudent(new Student(), $data));
    }

    public function update(Student $student, array $data): Student
    {
        return DB::transaction(fn () => $this->persistStudent($student, $data));
    }

    public function findByUser(User $user): ?Student
    {
        return Student::query()->with(['user', 'schoolClass', 'parentProfile.user'])->where('user_id', $user->id)->first();
    }

    public function promote(Student $student, SchoolClass $toClass, User $actor, int $year, ?string $notes = null): StudentPromotion
    {
        return DB::transaction(function () use ($student, $toClass, $actor, $year, $notes) {
            $promotion = StudentPromotion::create([
                'student_id' => $student->id,
                'from_class_id' => $student->class_id,
                'to_class_id' => $toClass->id,
                'promoted_by' => $actor->id,
                'year' => $year,
                'notes' => $notes,
                'promoted_at' => now(),
            ]);

            $student->update([
                'class_id' => $toClass->id,
                'status' => 'promoted',
            ]);

            return $promotion;
        });
    }

    protected function persistStudent(Student $student, array $data): Student
    {
        $user = $student->exists ? $student->user : new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;
        $user->role = SchoolRoles::STUDENT;
        $user->must_change_password = $user->exists ? $user->must_change_password : true;

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        } elseif (! $user->exists) {
            $user->password = Hash::make('Password123!');
        }

        $user->save();
        $user->syncRoles([SchoolRoles::STUDENT]);

        $student->user_id = $user->id;
        $student->admission_no = $data['admission_no'];
        $student->class_id = $data['class_id'] ?? null;
        $student->parent_id = $this->resolveParentId($student, $data);
        $student->dob = $data['dob'] ?? null;
        $student->gender = $data['gender'] ?? null;
        $student->address = $data['address'] ?? null;
        $student->medical_info = [
            'blood_group' => $data['blood_group'] ?? null,
            'allergies' => $data['allergies'] ?? null,
        ];
        $student->guardian_info = [
            'name' => $data['parent_name'] ?? $student->parentProfile?->user?->name,
            'phone' => $data['parent_phone'] ?? $student->parentProfile?->phone,
        ];
        $student->admission_date = $student->admission_date ?? now()->toDateString();
        $student->status = $data['status'];

        if (($data['passport_photo'] ?? null) instanceof UploadedFile) {
            $student->passport_photo_path = $data['passport_photo']->store('students/passports', 'public');
        }

        $student->save();

        return $student->fresh(['user', 'schoolClass', 'parentProfile.user']);
    }

    protected function resolveParentId(Student $student, array $data): ?int
    {
        if (! empty($data['parent_id'])) {
            return (int) $data['parent_id'];
        }

        if (empty($data['parent_name']) && empty($data['parent_email'])) {
            return $student->parent_id;
        }

        $parentUser = $student->parentProfile?->user ?? new User();
        $parentUser->name = $data['parent_name'] ?? $parentUser->name;
        $parentUser->email = $data['parent_email'] ?? $parentUser->email;
        $parentUser->phone = $data['parent_phone'] ?? $parentUser->phone;
        $parentUser->role = SchoolRoles::PARENT;
        $parentUser->must_change_password = $parentUser->exists ? $parentUser->must_change_password : true;

        if (! $parentUser->exists) {
            $parentUser->password = Hash::make('Password123!');
            $parentUser->email_verified_at = now();
        }

        $parentUser->save();
        $parentUser->syncRoles([SchoolRoles::PARENT]);

        $profile = $student->parentProfile ?? new ParentProfile();
        $profile->user_id = $parentUser->id;
        $profile->occupation = $data['parent_occupation'] ?? $profile->occupation;
        $profile->phone = $data['parent_phone'] ?? $profile->phone;
        $profile->address = $data['address'] ?? $profile->address;
        $profile->save();

        return $profile->id;
    }
}
