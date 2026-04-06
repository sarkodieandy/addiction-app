<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Fee;
use App\Models\FeeBill;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use App\Models\User;
use App\Support\GradeCalculator;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $cashier = User::where('email', 'accountant@schoolhub.test')->first();
        $teacher = Teacher::first();

        foreach (SchoolClass::with('students')->get() as $schoolClass) {
            $fee = Fee::updateOrCreate(
                ['class_id' => $schoolClass->id, 'name' => 'Tuition Fee', 'term' => 'Term 1', 'year' => now()->year],
                [
                    'amount' => 1200,
                    'due_date' => now()->addWeeks(2)->toDateString(),
                    'description' => 'Core tuition charges',
                ]
            );

            foreach ($schoolClass->students as $student) {
                $bill = FeeBill::updateOrCreate(
                    ['fee_id' => $fee->id, 'student_id' => $student->id],
                    [
                        'billed_amount' => $fee->amount,
                        'balance' => 400,
                        'status' => 'partial',
                        'due_date' => $fee->due_date,
                    ]
                );

                Payment::updateOrCreate(
                    ['student_id' => $student->id, 'fee_bill_id' => $bill->id],
                    [
                        'received_by' => $cashier?->id,
                        'amount' => 800,
                        'method' => 'momo',
                        'reference' => 'PMT-'.$student->id,
                        'phone_number' => $student->user?->phone,
                        'paid_at' => now()->subDays(4),
                    ]
                );
            }
        }

        $class = SchoolClass::first();
        $exam = Exam::updateOrCreate(
            ['name' => 'Terminal Exams', 'term' => 'Term 1', 'year' => now()->year, 'class_id' => $class?->id],
            [
                'starts_at' => now()->subWeeks(2)->toDateString(),
                'ends_at' => now()->subWeek()->toDateString(),
                'published_at' => now(),
            ]
        );

        foreach (Subject::where('class_id', $class?->id)->get() as $subject) {
            foreach (Student::where('class_id', $class?->id)->get() as $student) {
                $classScore = rand(12, 28);
                $examScore = rand(30, 65);
                $total = GradeCalculator::total($classScore, $examScore);

                \App\Models\Result::updateOrCreate(
                    ['student_id' => $student->id, 'subject_id' => $subject->id, 'exam_id' => $exam->id],
                    [
                        'class_score' => $classScore,
                        'exam_score' => $examScore,
                        'total' => $total,
                        'grade' => GradeCalculator::grade($total),
                        'remarks' => 'Good effort',
                    ]
                );
            }
        }

        foreach (Subject::take(4)->get() as $index => $subject) {
            TimetableEntry::updateOrCreate(
                ['class_id' => $subject->class_id, 'subject_id' => $subject->id, 'day_of_week' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday'][$index]],
                [
                    'teacher_id' => $teacher?->id,
                    'starts_at' => '08:00',
                    'ends_at' => '09:00',
                    'room' => 'Block A',
                ]
            );
        }
    }
}
