<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = Teacher::first();

        $classes = [
            ['name' => 'KG 1', 'level' => 'Kindergarten', 'stream' => 'A'],
            ['name' => 'P3', 'level' => 'Primary', 'stream' => 'A'],
            ['name' => 'JHS 1', 'level' => 'Junior High', 'stream' => 'A'],
        ];

        foreach ($classes as $class) {
            SchoolClass::updateOrCreate(
                ['name' => $class['name'], 'stream' => $class['stream']],
                [
                    'level' => $class['level'],
                    'class_teacher_id' => $teacher?->id,
                    'capacity' => 40,
                    'description' => "{$class['name']} core homeroom.",
                ]
            );
        }
    }
}
