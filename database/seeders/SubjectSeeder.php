<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = Teacher::first();
        $subjects = ['English', 'Mathematics', 'Science', 'ICT'];

        foreach (SchoolClass::all() as $schoolClass) {
            foreach ($subjects as $subjectName) {
                Subject::updateOrCreate(
                    ['class_id' => $schoolClass->id, 'name' => $subjectName],
                    [
                        'teacher_id' => $teacher?->id,
                        'code' => strtoupper(substr($subjectName, 0, 3)).'-'.$schoolClass->id,
                        'description' => "{$subjectName} for {$schoolClass->name}.",
                    ]
                );
            }
        }
    }
}
