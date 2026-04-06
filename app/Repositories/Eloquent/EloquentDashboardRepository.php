<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\DashboardRepositoryInterface;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\ApprovalRequest;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\FeeBill;
use App\Models\ParentProfile;
use App\Models\ParentContactRequest;
use App\Models\Payment;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentDashboardRepository implements DashboardRepositoryInterface
{
    public function adminSummary(string $period = '30d'): array
    {
        [$periodStart, $periodEnd, $previousStart, $previousEnd] = $this->periodWindows($period);
        $collectionTrend = $this->paymentCollectionTrend();
        $enrollmentTrend = $this->enrollmentTrend();
        $attendanceTrend = $this->attendanceTrend();

        $feesCurrentPeriod = (float) Payment::query()
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$periodStart, $periodEnd])
            ->sum('amount');

        $feesPreviousPeriod = (float) Payment::query()
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$previousStart, $previousEnd])
            ->sum('amount');

        $attendanceCurrentPeriod = (float) Attendance::query()
            ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->where('status', 'present')
            ->count();

        $attendancePreviousPeriod = (float) Attendance::query()
            ->whereBetween('date', [$previousStart->toDateString(), $previousEnd->toDateString()])
            ->where('status', 'present')
            ->count();

        $studentSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Student::query()->whereBetween('created_at', [$periodStart, $periodEnd])->get(['created_at']),
            fn (Student $student) => $student->created_at,
            fn () => 1
        );

        $teacherSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Teacher::query()->whereBetween('created_at', [$periodStart, $periodEnd])->get(['created_at']),
            fn (Teacher $teacher) => $teacher->created_at,
            fn () => 1
        );

        $feeSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Payment::query()->whereNotNull('paid_at')->whereBetween('paid_at', [$periodStart, $periodEnd])->get(['paid_at', 'amount']),
            fn (Payment $payment) => $payment->paid_at,
            fn (Payment $payment) => (float) $payment->amount
        );

        $attendanceSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Attendance::query()->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])->where('status', 'present')->get(['date']),
            fn (Attendance $attendance) => $attendance->date,
            fn () => 1
        );

        return [
            'stats' => [
                'students' => Student::count(),
                'teachers' => Teacher::count(),
                'parents' => ParentProfile::count(),
                'classes' => SchoolClass::count(),
                'subjects' => Subject::count(),
                'fees_collected' => (float) Payment::query()->whereYear('paid_at', now()->year)->sum('amount'),
                'outstanding_fees' => (float) FeeBill::sum('balance'),
                'attendance_today' => Attendance::query()->whereDate('date', today())->count(),
            ],
            'period' => $period,
            'period_labels' => [
                '7d' => 'Last 7 days',
                '30d' => 'Last 30 days',
                '90d' => 'Last 90 days',
                'term' => 'Current term',
            ],
            'kpi_trends' => [
                'students' => $this->sparklineFromSeries($studentSeries),
                'teachers' => $this->sparklineFromSeries($teacherSeries),
                'fees_collected' => $this->sparklineFromSeries($feeSeries),
                'attendance_today' => $this->sparklineFromSeries($attendanceSeries),
            ],
            'kpi_changes' => [
                'students' => $this->percentDelta(
                    (float) Student::query()->whereBetween('created_at', [$periodStart, $periodEnd])->count(),
                    (float) Student::query()->whereBetween('created_at', [$previousStart, $previousEnd])->count()
                ),
                'teachers' => $this->percentDelta(
                    (float) Teacher::query()->whereBetween('created_at', [$periodStart, $periodEnd])->count(),
                    (float) Teacher::query()->whereBetween('created_at', [$previousStart, $previousEnd])->count()
                ),
                'fees_collected' => $this->percentDelta($feesCurrentPeriod, $feesPreviousPeriod),
                'attendance_today' => $this->percentDelta($attendanceCurrentPeriod, $attendancePreviousPeriod),
            ],
            'attendance_summary' => $this->attendanceSummary(),
            'collection_trend' => $collectionTrend,
            'enrollment_trend' => $enrollmentTrend,
            'attendance_trend' => $attendanceTrend,
            'latest_announcements' => Announcement::query()->latest('published_at')->take(5)->get(),
            'recent_payments' => $this->recentPayments(8),
            'debtors' => FeeBill::query()
                ->with(['student.user', 'student.schoolClass'])
                ->where('balance', '>', 0)
                ->orderByDesc('balance')
                ->take(10)
                ->get(),
            'new_students_week' => Student::query()
                ->with(['user', 'schoolClass'])
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->latest()
                ->take(8)
                ->get(),
            'upcoming_exams' => Exam::query()
                ->with('schoolClass')
                ->whereDate('starts_at', '>=', today())
                ->orderBy('starts_at')
                ->take(8)
                ->get(),
            'activities' => ActivityLog::query()->with('actor')->latest()->take(8)->get(),
            'risk_radar' => [
                'chronic_absentees' => $this->chronicAbsentees(),
                'pending_approvals' => ApprovalRequest::query()
                    ->with('requester')
                    ->where('status', 'pending')
                    ->latest('requested_at')
                    ->take(8)
                    ->get(),
            ],
            'class_performance_heatmap' => $this->classPerformanceHeatmap(),
        ];
    }

    public function accountantSummary(string $period = '30d'): array
    {
        [$periodStart, $periodEnd, $previousStart, $previousEnd] = $this->periodWindows($period);

        $collectedCurrentPeriod = (float) Payment::query()
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$periodStart, $periodEnd])
            ->sum('amount');

        $collectedPreviousPeriod = (float) Payment::query()
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$previousStart, $previousEnd])
            ->sum('amount');

        $expectedCurrentPeriod = (float) FeeBill::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->sum('billed_amount');

        $expectedPreviousPeriod = (float) FeeBill::query()
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->sum('billed_amount');

        $collectionSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Payment::query()->whereNotNull('paid_at')->whereBetween('paid_at', [$periodStart, $periodEnd])->get(['paid_at', 'amount']),
            fn (Payment $payment) => $payment->paid_at,
            fn (Payment $payment) => (float) $payment->amount
        );

        $expectedSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            FeeBill::query()->whereBetween('created_at', [$periodStart, $periodEnd])->get(['created_at', 'billed_amount']),
            fn (FeeBill $bill) => $bill->created_at,
            fn (FeeBill $bill) => (float) $bill->billed_amount
        );

        $pipelineExpected = (float) FeeBill::query()->sum('billed_amount');
        $pipelineCollected = (float) Payment::query()->sum('amount');
        $pipelineOutstanding = (float) FeeBill::query()->sum('balance');

        $today = today();
        $agingBuckets = [
            'current' => (float) FeeBill::query()
                ->where('balance', '>', 0)
                ->whereDate('due_date', '>=', $today)
                ->sum('balance'),
            'overdue_1_30' => (float) FeeBill::query()
                ->where('balance', '>', 0)
                ->whereDate('due_date', '>=', $today->copy()->subDays(30))
                ->whereDate('due_date', '<', $today)
                ->sum('balance'),
            'overdue_31_60' => (float) FeeBill::query()
                ->where('balance', '>', 0)
                ->whereDate('due_date', '>=', $today->copy()->subDays(60))
                ->whereDate('due_date', '<', $today->copy()->subDays(30))
                ->sum('balance'),
            'overdue_61_plus' => (float) FeeBill::query()
                ->where('balance', '>', 0)
                ->whereDate('due_date', '<', $today->copy()->subDays(60))
                ->sum('balance'),
        ];

        $duplicateReferences = Payment::query()
            ->select('reference', DB::raw('COUNT(*) as duplicates'))
            ->whereNotNull('reference')
            ->where('reference', '!=', '')
            ->groupBy('reference')
            ->havingRaw('COUNT(*) > 1')
            ->orderByDesc('duplicates')
            ->take(10)
            ->get();

        $billMismatches = FeeBill::query()
            ->with(['student.user', 'payments'])
            ->get()
            ->map(function (FeeBill $bill) {
                $paid = (float) $bill->payments->sum('amount');
                $delta = round($paid - (float) $bill->billed_amount, 2);

                return (object) [
                    'bill_id' => $bill->id,
                    'student' => $bill->student?->user?->name,
                    'expected' => (float) $bill->billed_amount,
                    'paid' => $paid,
                    'delta' => $delta,
                ];
            })
            ->filter(fn (object $item) => abs($item->delta) > 0.01)
            ->sortByDesc(fn (object $item) => abs($item->delta))
            ->values()
            ->take(10);

        return [
            'stats' => [
                'total_fees_expected' => (float) FeeBill::sum('billed_amount'),
                'fees_collected' => (float) Payment::sum('amount'),
                'outstanding_balances' => (float) FeeBill::sum('balance'),
                'payments_today_amount' => (float) Payment::query()->whereDate('paid_at', today())->sum('amount'),
                'payments_today_count' => Payment::query()->whereDate('paid_at', today())->count(),
                'debtors_count' => FeeBill::query()->where('balance', '>', 0)->count(),
            ],
            'period' => $period,
            'period_labels' => [
                '7d' => 'Last 7 days',
                '30d' => 'Last 30 days',
                '90d' => 'Last 90 days',
                'term' => 'Current term',
            ],
            'kpi_trends' => [
                'fees_collected' => $this->sparklineFromSeries($collectionSeries),
                'total_fees_expected' => $this->sparklineFromSeries($expectedSeries),
            ],
            'kpi_changes' => [
                'fees_collected' => $this->percentDelta($collectedCurrentPeriod, $collectedPreviousPeriod),
                'total_fees_expected' => $this->percentDelta($expectedCurrentPeriod, $expectedPreviousPeriod),
            ],
            'weekly_collections' => $this->dailyCollectionTrend(),
            'outstanding_by_class' => $this->outstandingByClass(),
            'recent_payments' => $this->recentPayments(10),
            'debtors' => FeeBill::query()
                ->with(['student.user', 'student.schoolClass'])
                ->where('balance', '>', 0)
                ->orderByDesc('balance')
                ->take(10)
                ->get(),
            'fee_structures' => Fee::query()
                ->with('schoolClass')
                ->orderByDesc('year')
                ->orderBy('term')
                ->take(10)
                ->get(),
            'collections_pipeline' => [
                'expected' => $pipelineExpected,
                'collected' => $pipelineCollected,
                'outstanding' => $pipelineOutstanding,
                'collection_rate' => $pipelineExpected > 0 ? round(($pipelineCollected / $pipelineExpected) * 100, 1) : 0,
            ],
            'aging_buckets' => $agingBuckets,
            'reconciliation' => [
                'duplicate_references' => $duplicateReferences,
                'missing_reference_count' => Payment::query()
                    ->whereNotNull('paid_at')
                    ->whereNotIn('method', ['cash', 'Cash'])
                    ->where(function ($query): void {
                        $query->whereNull('reference')->orWhere('reference', '');
                    })
                    ->count(),
                'potential_reversals' => Payment::query()
                    ->where(function ($query): void {
                        $query->where('amount', '<', 0)->orWhere('notes', 'like', '%reversal%');
                    })
                    ->latest('paid_at')
                    ->take(8)
                    ->get(),
                'bill_mismatches' => $billMismatches,
            ],
        ];
    }

    public function teacherSummary(User $user, string $period = '30d'): array
    {
        [$periodStart, $periodEnd, $previousStart, $previousEnd] = $this->periodWindows($period);
        $teacher = $user->teacherProfile;
        $subjects = $teacher?->subjects()->with('schoolClass')->get() ?? collect();

        $managedClassIds = $teacher?->managedClasses()->pluck('id') ?? collect();
        $subjectClassIds = $subjects->pluck('class_id');
        $classIds = $managedClassIds->merge($subjectClassIds)->filter()->unique()->values();

        $classes = $classIds->isNotEmpty()
            ? SchoolClass::query()->whereIn('id', $classIds)->withCount('students')->get()
            : collect();

        $timetable = $teacher?->timetableEntries()
            ->with(['schoolClass', 'subject'])
            ->orderBy('day_of_week')
            ->orderBy('starts_at')
            ->get() ?? collect();

        $todayLessons = $timetable->where('day_of_week', now()->format('l'))->values();

        $assignedExams = $classIds->isNotEmpty()
            ? Exam::query()
                ->with('schoolClass')
                ->whereIn('class_id', $classIds)
                ->orderByDesc('year')
                ->orderBy('term')
                ->take(8)
                ->get()
            : collect();

        $subjectIds = $subjects->pluck('id')->filter()->unique();
        $examIds = $assignedExams->pluck('id')->filter()->unique();

        $enteredResults = ($subjectIds->isNotEmpty() && $examIds->isNotEmpty())
            ? Result::query()->whereIn('subject_id', $subjectIds)->whereIn('exam_id', $examIds)->count()
            : 0;

        $estimatedResultSlots = $assignedExams->count() * max($subjectIds->count(), 1);

        $gradingProgress = $subjects->map(function (Subject $subject) {
            $classStudents = Student::query()->where('class_id', $subject->class_id)->count();
            $examIds = Exam::query()
                ->where('class_id', $subject->class_id)
                ->where('year', now()->year)
                ->pluck('id');

            $expected = $classStudents * max($examIds->count(), 1);
            $entered = $examIds->isNotEmpty()
                ? Result::query()->where('subject_id', $subject->id)->whereIn('exam_id', $examIds)->count()
                : 0;

            $completion = $expected > 0 ? round(($entered / $expected) * 100, 1) : 0;

            return (object) [
                'subject_id' => $subject->id,
                'subject_name' => $subject->name,
                'class_name' => $subject->schoolClass?->name,
                'expected' => $expected,
                'entered' => $entered,
                'completion' => $completion,
            ];
        })->sortBy('completion')->values();

        $attendanceShortcutByClass = $classes->map(function (SchoolClass $class) use ($teacher) {
            $lastDate = Attendance::query()
                ->where('class_id', $class->id)
                ->where('teacher_id', $teacher?->id)
                ->max('date');

            if (! $lastDate) {
                return (object) [
                    'class_id' => $class->id,
                    'class_name' => $class->name,
                    'date' => null,
                    'present' => 0,
                    'absent' => 0,
                    'late' => 0,
                ];
            }

            $records = Attendance::query()
                ->where('class_id', $class->id)
                ->where('teacher_id', $teacher?->id)
                ->whereDate('date', $lastDate)
                ->get(['status']);

            return (object) [
                'class_id' => $class->id,
                'class_name' => $class->name,
                'date' => Carbon::parse($lastDate)->format('d M Y'),
                'present' => $records->where('status', 'present')->count(),
                'absent' => $records->where('status', 'absent')->count(),
                'late' => $records->where('status', 'late')->count(),
            ];
        })->values();

        $frequentAbsentees = Attendance::query()
            ->with('student.user', 'schoolClass')
            ->select('student_id', 'class_id', DB::raw('COUNT(*) as absent_total'))
            ->where('teacher_id', $teacher?->id)
            ->where('status', 'absent')
            ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->groupBy('student_id', 'class_id')
            ->orderByDesc('absent_total')
            ->take(10)
            ->get();

        $attendanceSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Attendance::query()
                ->where('teacher_id', $teacher?->id)
                ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->where('status', 'present')
                ->get(['date']),
            fn (Attendance $attendance) => $attendance->date,
            fn () => 1
        );

        $resultSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Result::query()
                ->whereIn('subject_id', $subjectIds)
                ->whereBetween('created_at', [$periodStart, $periodEnd])
                ->get(['created_at']),
            fn (Result $result) => $result->created_at,
            fn () => 1
        );

        return [
            'teacher' => $teacher,
            'classes' => $classes,
            'subjects' => $subjects,
            'timetable' => $timetable,
            'today_lessons' => $todayLessons,
            'students_assigned' => $classIds->isNotEmpty() ? Student::query()->whereIn('class_id', $classIds)->count() : 0,
            'today_attendance' => Attendance::query()
                ->where('teacher_id', $teacher?->id)
                ->whereDate('date', today())
                ->count(),
            'pending_results' => max($estimatedResultSlots - $enteredResults, 0),
            'assigned_exams' => $assignedExams,
            'recent_activities' => ActivityLog::query()->where('actor_id', $user->id)->latest()->take(6)->get(),
            'period' => $period,
            'period_labels' => [
                '7d' => 'Last 7 days',
                '30d' => 'Last 30 days',
                '90d' => 'Last 90 days',
                'term' => 'Current term',
            ],
            'kpi_trends' => [
                'today_attendance' => $this->sparklineFromSeries($attendanceSeries),
                'pending_results' => $this->sparklineFromSeries($resultSeries),
            ],
            'kpi_changes' => [
                'today_attendance' => $this->percentDelta(
                    (float) Attendance::query()
                        ->where('teacher_id', $teacher?->id)
                        ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                        ->where('status', 'present')
                        ->count(),
                    (float) Attendance::query()
                        ->where('teacher_id', $teacher?->id)
                        ->whereBetween('date', [$previousStart->toDateString(), $previousEnd->toDateString()])
                        ->where('status', 'present')
                        ->count()
                ),
                'pending_results' => $this->percentDelta(
                    (float) Result::query()->whereIn('subject_id', $subjectIds)->whereBetween('created_at', [$periodStart, $periodEnd])->count(),
                    (float) Result::query()->whereIn('subject_id', $subjectIds)->whereBetween('created_at', [$previousStart, $previousEnd])->count()
                ),
            ],
            'grading_progress' => $gradingProgress,
            'pending_grading_items' => $gradingProgress->where('completion', '<', 100)->values()->take(8),
            'attendance_shortcuts' => $attendanceShortcutByClass,
            'frequent_absentees' => $frequentAbsentees,
            'announcements' => Announcement::query()
                ->whereIn('audience', ['all', 'teachers'])
                ->latest('published_at')
                ->take(6)
                ->get(),
        ];
    }

    public function parentSummary(User $user, string $period = '30d'): array
    {
        [$periodStart, $periodEnd, $previousStart, $previousEnd] = $this->periodWindows($period);
        $parent = $user->parentProfile;
        $students = $parent?->students()
            ->with([
                'user',
                'schoolClass.classTeacher.user',
                'feeBills',
                'payments.feeBill.fee',
                'results.exam',
                'results.subject',
                'attendanceRecords',
            ])
            ->get() ?? collect();

        $studentIds = $students->pluck('id');
        $attendanceWindow = now()->subMonths(3)->startOfDay();

        $attendanceByStudent = $students->mapWithKeys(function (Student $student) use ($attendanceWindow) {
            $records = $student->attendanceRecords->filter(
                fn ($record) => Carbon::parse($record->date)->greaterThanOrEqualTo($attendanceWindow)
            );
            $present = $records->where('status', 'present')->count();
            $total = $records->count();

            return [
                $student->id => [
                    'present' => $present,
                    'total' => $total,
                    'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                ],
            ];
        });

        $latestResultSummary = $students->map(function (Student $student) {
            $latestExamId = optional($student->results->sortByDesc(fn ($result) => $result->exam?->year ?? 0)->first())->exam_id;

            if (! $latestExamId) {
                return null;
            }

            $examResults = $student->results->where('exam_id', $latestExamId);

            return (object) [
                'student_id' => $student->id,
                'exam_id' => $latestExamId,
                'exam_name' => $examResults->first()?->exam?->name,
                'average_total' => round((float) $examResults->avg('total'), 1),
            ];
        })->filter()->values();

        $contactTeachers = $students
            ->map(fn (Student $student) => $student->schoolClass?->classTeacher)
            ->filter()
            ->unique('id')
            ->values();

        $progressVsClass = $latestResultSummary->map(function (object $entry) use ($students) {
            $student = $students->firstWhere('id', $entry->student_id);

            if (! $student) {
                return null;
            }

            $classAverage = Result::query()
                ->where('exam_id', $entry->exam_id)
                ->whereHas('student', fn ($query) => $query->where('class_id', $student->class_id))
                ->avg('total');

            return (object) [
                'student_id' => $student->id,
                'student_name' => $student->user?->name,
                'class_name' => $student->schoolClass?->name,
                'student_average' => (float) $entry->average_total,
                'class_average' => round((float) $classAverage, 1),
                'difference' => round((float) $entry->average_total - (float) $classAverage, 1),
            ];
        })->filter()->values();

        $feeTimeline = FeeBill::query()
            ->with(['student.user', 'fee'])
            ->whereIn('student_id', $studentIds)
            ->where('balance', '>', 0)
            ->orderBy('due_date')
            ->take(12)
            ->get()
            ->map(function (FeeBill $bill) {
                $daysRemaining = $bill->due_date ? now()->startOfDay()->diffInDays($bill->due_date, false) : null;

                return (object) [
                    'bill_id' => $bill->id,
                    'student_name' => $bill->student?->user?->name,
                    'fee_name' => $bill->fee?->name ?? 'School Fee',
                    'balance' => (float) $bill->balance,
                    'due_date' => optional($bill->due_date)->format('d M Y'),
                    'days_remaining' => $daysRemaining,
                    'status' => $daysRemaining === null
                        ? 'undated'
                        : ($daysRemaining < 0 ? 'overdue' : ($daysRemaining <= 7 ? 'due-soon' : 'upcoming')),
                ];
            });

        $contactHistory = ParentContactRequest::query()
            ->with(['teacher.user', 'student.user'])
            ->where('parent_profile_id', $parent?->id)
            ->latest()
            ->take(10)
            ->get();

        $paymentSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Payment::query()
                ->whereIn('student_id', $studentIds)
                ->whereNotNull('paid_at')
                ->whereBetween('paid_at', [$periodStart, $periodEnd])
                ->get(['paid_at', 'amount']),
            fn (Payment $payment) => $payment->paid_at,
            fn (Payment $payment) => (float) $payment->amount
        );

        return [
            'parent' => $parent,
            'students' => $students,
            'fee_balance' => $students->sum(fn (Student $student) => $student->feeBills->sum('balance')),
            'period' => $period,
            'period_labels' => [
                '7d' => 'Last 7 days',
                '30d' => 'Last 30 days',
                '90d' => 'Last 90 days',
                'term' => 'Current term',
            ],
            'kpi_trends' => [
                'fee_balance' => $this->sparklineFromSeries($paymentSeries),
            ],
            'kpi_changes' => [
                'fee_balance' => $this->percentDelta(
                    (float) Payment::query()->whereIn('student_id', $studentIds)->whereBetween('paid_at', [$periodStart, $periodEnd])->sum('amount'),
                    (float) Payment::query()->whereIn('student_id', $studentIds)->whereBetween('paid_at', [$previousStart, $previousEnd])->sum('amount')
                ),
            ],
            'attendance_by_student' => $attendanceByStudent,
            'latest_result_summary' => $latestResultSummary,
            'progress_vs_class' => $progressVsClass,
            'recent_payments' => $studentIds->isNotEmpty()
                ? Payment::query()
                    ->with(['student.user', 'student.schoolClass', 'feeBill.fee'])
                    ->whereIn('student_id', $studentIds)
                    ->whereNotNull('paid_at')
                    ->latest('paid_at')
                    ->take(8)
                    ->get()
                : collect(),
            'contact_teachers' => $contactTeachers,
            'fee_timeline' => $feeTimeline,
            'contact_history' => $contactHistory,
            'announcements' => Announcement::query()
                ->whereIn('audience', ['all', 'parents'])
                ->latest('published_at')
                ->take(6)
                ->get(),
        ];
    }

    public function studentSummary(User $user, string $period = '30d'): array
    {
        [$periodStart, $periodEnd, $previousStart, $previousEnd] = $this->periodWindows($period);

        $student = $user->studentProfile?->load([
            'user',
            'schoolClass.classTeacher.user',
            'schoolClass.subjects',
            'parentProfile.user',
            'feeBills.fee',
            'results.exam',
            'results.subject',
            'attendanceRecords',
            'goals',
            'plannerItems',
        ]);

        $attendanceSummary = $student ? $this->studentAttendanceSummary($student) : [];
        $attendanceTotal = collect($attendanceSummary)->sum();
        $attendancePercentage = $attendanceTotal > 0
            ? round((($attendanceSummary['present'] ?? 0) / $attendanceTotal) * 100, 1)
            : 0;

        $timetable = $student
            ? TimetableEntry::query()
                ->with('subject')
                ->where('class_id', $student->class_id)
                ->orderBy('day_of_week')
                ->orderBy('starts_at')
                ->get()
            : collect();

        $upcomingExams = $student
            ? Exam::query()
                ->where('class_id', $student->class_id)
                ->whereDate('starts_at', '>=', today())
                ->orderBy('starts_at')
                ->take(8)
                ->get()
            : collect();

        if ($student && $upcomingExams->isEmpty()) {
            $upcomingExams = Exam::query()
                ->where('class_id', $student->class_id)
                ->orderByDesc('year')
                ->take(8)
                ->get();
        }

        $recentResults = $student
            ? $student->results->sortByDesc('created_at')->take(8)->values()
            : collect();

        $resultAverage = $recentResults->isNotEmpty() ? round((float) $recentResults->avg('total'), 1) : 0;

        $attendanceSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Attendance::query()
                ->where('student_id', $student?->id)
                ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                ->where('status', 'present')
                ->get(['date']),
            fn (Attendance $attendance) => $attendance->date,
            fn () => 1
        );

        $resultSeries = $this->dailyValueSeries(
            $periodStart,
            $periodEnd,
            Result::query()
                ->where('student_id', $student?->id)
                ->whereBetween('created_at', [$periodStart, $periodEnd])
                ->get(['created_at', 'total']),
            fn (Result $result) => $result->created_at,
            fn (Result $result) => (float) $result->total
        );

        $activeGoal = $student?->goals()
            ->where('status', 'active')
            ->latest()
            ->first();

        $goalProgress = null;

        if ($activeGoal) {
            $attendanceProgress = $activeGoal->target_attendance
                ? min(round(($attendancePercentage / (float) $activeGoal->target_attendance) * 100, 1), 100.0)
                : null;

            $averageProgress = $activeGoal->target_average
                ? min(round(($resultAverage / (float) $activeGoal->target_average) * 100, 1), 100.0)
                : null;

            $goalProgress = (object) [
                'target_average' => (float) ($activeGoal->target_average ?? 0),
                'current_average' => $resultAverage,
                'average_progress' => $averageProgress,
                'target_attendance' => (float) ($activeGoal->target_attendance ?? 0),
                'current_attendance' => $attendancePercentage,
                'attendance_progress' => $attendanceProgress,
                'target_grade' => $activeGoal->target_grade,
                'notes' => $activeGoal->notes,
            ];
        }

        $plannerItems = $student?->plannerItems()
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'in_progress' THEN 2 ELSE 3 END")
            ->orderBy('due_date')
            ->take(12)
            ->get() ?? collect();

        $currentAveragePeriod = (float) Result::query()
            ->where('student_id', $student?->id)
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->avg('total');

        $previousAveragePeriod = (float) Result::query()
            ->where('student_id', $student?->id)
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->avg('total');

        return [
            'student' => $student,
            'subjects' => $student?->schoolClass?->subjects?->sortBy('name')->values() ?? collect(),
            'timetable' => $timetable,
            'upcoming_exams' => $upcomingExams,
            'recent_results' => $recentResults,
            'fee_balance' => $student?->feeBills->sum('balance') ?? 0,
            'attendance_summary' => $attendanceSummary,
            'attendance_percentage' => $attendancePercentage,
            'result_average' => $resultAverage,
            'period' => $period,
            'period_labels' => [
                '7d' => 'Last 7 days',
                '30d' => 'Last 30 days',
                '90d' => 'Last 90 days',
                'term' => 'Current term',
            ],
            'kpi_trends' => [
                'attendance_percentage' => $this->sparklineFromSeries($attendanceSeries),
                'result_average' => $this->sparklineFromSeries($resultSeries),
            ],
            'kpi_changes' => [
                'attendance_percentage' => $this->percentDelta(
                    (float) Attendance::query()
                        ->where('student_id', $student?->id)
                        ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
                        ->where('status', 'present')
                        ->count(),
                    (float) Attendance::query()
                        ->where('student_id', $student?->id)
                        ->whereBetween('date', [$previousStart->toDateString(), $previousEnd->toDateString()])
                        ->where('status', 'present')
                        ->count()
                ),
                'result_average' => $this->percentDelta($currentAveragePeriod, $previousAveragePeriod),
            ],
            'active_goal' => $activeGoal,
            'goal_progress' => $goalProgress,
            'planner_items' => $plannerItems,
            'planner_summary' => [
                'pending' => $plannerItems->where('status', 'pending')->count(),
                'in_progress' => $plannerItems->where('status', 'in_progress')->count(),
                'done' => $plannerItems->where('status', 'done')->count(),
            ],
            'announcements' => Announcement::query()
                ->whereIn('audience', ['all', 'students'])
                ->latest('published_at')
                ->take(6)
                ->get(),
        ];
    }

    protected function attendanceSummary(): array
    {
        return [
            'present' => Attendance::whereDate('date', today())->where('status', 'present')->count(),
            'absent' => Attendance::whereDate('date', today())->where('status', 'absent')->count(),
            'late' => Attendance::whereDate('date', today())->where('status', 'late')->count(),
            'excused' => Attendance::whereDate('date', today())->where('status', 'excused')->count(),
        ];
    }

    protected function studentAttendanceSummary(Student $student): array
    {
        $records = $student->attendanceRecords()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'present' => (int) ($records['present'] ?? 0),
            'absent' => (int) ($records['absent'] ?? 0),
            'late' => (int) ($records['late'] ?? 0),
            'excused' => (int) ($records['excused'] ?? 0),
        ];
    }

    protected function paymentCollectionTrend(): Collection
    {
        $startMonth = now()->subMonths(5)->startOfMonth();
        $payments = Payment::query()
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $startMonth)
            ->get(['paid_at', 'amount']);

        return $this->buildMonthlySeries(
            $payments,
            fn (Payment $payment) => $payment->paid_at,
            fn (Payment $payment) => (float) $payment->amount,
            $startMonth
        );
    }

    protected function enrollmentTrend(): Collection
    {
        $startMonth = now()->subMonths(5)->startOfMonth();
        $students = Student::query()
            ->where('created_at', '>=', $startMonth)
            ->get(['created_at', 'admission_date']);

        return $this->buildMonthlySeries(
            $students,
            fn (Student $student) => $student->admission_date ?? $student->created_at,
            fn () => 1,
            $startMonth
        );
    }

    protected function attendanceTrend(): Collection
    {
        $startMonth = now()->subMonths(5)->startOfMonth();
        $records = Attendance::query()
            ->whereDate('date', '>=', $startMonth)
            ->get(['date', 'status']);

        $buckets = collect(range(0, 5))
            ->mapWithKeys(fn (int $offset) => [$startMonth->copy()->addMonths($offset)->format('Y-m-01') => ['present' => 0, 'total' => 0]]);

        foreach ($records as $record) {
            $key = Carbon::parse($record->date)->startOfMonth()->format('Y-m-01');

            if (! $buckets->has($key)) {
                continue;
            }

            $bucket = $buckets[$key];
            $bucket['total']++;

            if ($record->status === 'present') {
                $bucket['present']++;
            }

            $buckets[$key] = $bucket;
        }

        return $buckets->map(function (array $values, string $monthKey) {
            $presentRate = $values['total'] > 0 ? round(($values['present'] / $values['total']) * 100, 1) : 0;

            return (object) [
                'label' => Carbon::createFromFormat('Y-m-d', $monthKey)->format('M Y'),
                'present_rate' => $presentRate,
                'total' => $values['total'],
            ];
        })->values();
    }

    protected function dailyCollectionTrend(): Collection
    {
        $startDate = today()->subDays(6)->startOfDay();
        $payments = Payment::query()
            ->whereNotNull('paid_at')
            ->whereDate('paid_at', '>=', $startDate)
            ->get(['paid_at', 'amount']);

        $buckets = collect(range(0, 6))
            ->mapWithKeys(fn (int $offset) => [$startDate->copy()->addDays($offset)->format('Y-m-d') => 0.0]);

        foreach ($payments as $payment) {
            $dayKey = Carbon::parse($payment->paid_at)->format('Y-m-d');

            if (! $buckets->has($dayKey)) {
                continue;
            }

            $buckets[$dayKey] += (float) $payment->amount;
        }

        return $buckets->map(function (float $total, string $dayKey) {
            return (object) [
                'label' => Carbon::createFromFormat('Y-m-d', $dayKey)->format('D'),
                'total' => round($total, 2),
            ];
        })->values();
    }

    protected function outstandingByClass(): Collection
    {
        return FeeBill::query()
            ->with('student.schoolClass')
            ->where('balance', '>', 0)
            ->get()
            ->groupBy(fn (FeeBill $bill) => $bill->student?->schoolClass?->name ?? 'Unassigned')
            ->map(function (Collection $items, string $className) {
                return (object) [
                    'class' => $className,
                    'balance' => (float) $items->sum('balance'),
                    'students' => $items->pluck('student_id')->unique()->count(),
                ];
            })
            ->sortByDesc('balance')
            ->values()
            ->take(8);
    }

    protected function recentPayments(int $limit = 8): Collection
    {
        return Payment::query()
            ->with(['student.user', 'student.schoolClass', 'feeBill.fee'])
            ->whereNotNull('paid_at')
            ->latest('paid_at')
            ->take($limit)
            ->get();
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: Carbon, 3: Carbon}
     */
    protected function periodWindows(string $period): array
    {
        $periodEnd = now()->endOfDay();

        if ($period === 'term') {
            $month = now()->month;
            $term = $month <= 4 ? 1 : ($month <= 8 ? 2 : 3);

            if ($term === 1) {
                $periodStart = now()->startOfYear();
                $termEnd = now()->copy()->startOfYear()->addMonths(4)->subDay()->endOfDay();
            } elseif ($term === 2) {
                $periodStart = now()->copy()->startOfYear()->addMonths(4)->startOfDay();
                $termEnd = now()->copy()->startOfYear()->addMonths(8)->subDay()->endOfDay();
            } else {
                $periodStart = now()->copy()->startOfYear()->addMonths(8)->startOfDay();
                $termEnd = now()->copy()->endOfYear()->endOfDay();
            }

            $periodEnd = $periodEnd->lessThan($termEnd) ? $periodEnd : $termEnd;
        } else {
            $days = match ($period) {
                '7d' => 7,
                '90d' => 90,
                default => 30,
            };

            $periodStart = now()->subDays($days - 1)->startOfDay();
        }

        $durationDays = $periodStart->diffInDays($periodEnd) + 1;
        $previousEnd = $periodStart->copy()->subDay()->endOfDay();
        $previousStart = $previousEnd->copy()->subDays($durationDays - 1)->startOfDay();

        return [$periodStart, $periodEnd, $previousStart, $previousEnd];
    }

    protected function sparklineFromSeries(Collection $series): array
    {
        return $series
            ->map(function ($point): float {
                $value = 0.0;

                if (is_object($point)) {
                    if (property_exists($point, 'total')) {
                        $value = (float) $point->total;
                    } elseif (property_exists($point, 'value')) {
                        $value = (float) $point->value;
                    } elseif (property_exists($point, 'present_rate')) {
                        $value = (float) $point->present_rate;
                    }
                } elseif (is_array($point)) {
                    $value = (float) ($point['total'] ?? $point['value'] ?? 0);
                } elseif (is_numeric($point)) {
                    $value = (float) $point;
                }

                return round($value, 2);
            })
            ->values()
            ->all();
    }

    protected function percentDelta(float $current, float $previous): float
    {
        if ($previous == 0.0) {
            return $current == 0.0 ? 0.0 : 100.0;
        }

        return round((($current - $previous) / abs($previous)) * 100, 1);
    }

    protected function dailyValueSeries(
        Carbon $periodStart,
        Carbon $periodEnd,
        Collection $records,
        callable $dateResolver,
        callable $valueResolver
    ): Collection {
        $buckets = collect();

        for ($date = $periodStart->copy(); $date->lessThanOrEqualTo($periodEnd); $date->addDay()) {
            $buckets->put($date->format('Y-m-d'), 0.0);
        }

        foreach ($records as $record) {
            $resolvedDate = $dateResolver($record);

            if (! $resolvedDate) {
                continue;
            }

            $dayKey = Carbon::parse($resolvedDate)->format('Y-m-d');

            if (! $buckets->has($dayKey)) {
                continue;
            }

            $buckets[$dayKey] += (float) $valueResolver($record);
        }

        return $buckets->map(function (float $total, string $dayKey) {
            return (object) [
                'label' => Carbon::createFromFormat('Y-m-d', $dayKey)->format('d M'),
                'total' => round($total, 2),
            ];
        })->values();
    }

    protected function chronicAbsentees(int $threshold = 3): Collection
    {
        $windowStart = now()->subDays(30)->toDateString();

        return Attendance::query()
            ->with(['student.user', 'schoolClass'])
            ->select('student_id', 'class_id', DB::raw('COUNT(*) as absent_total'))
            ->where('status', 'absent')
            ->whereDate('date', '>=', $windowStart)
            ->groupBy('student_id', 'class_id')
            ->havingRaw('COUNT(*) >= ?', [$threshold])
            ->orderByDesc('absent_total')
            ->take(10)
            ->get();
    }

    protected function classPerformanceHeatmap(): Collection
    {
        return SchoolClass::query()
            ->with(['subjects'])
            ->orderBy('name')
            ->get()
            ->map(function (SchoolClass $class) {
                $cells = $class->subjects
                    ->map(function (Subject $subject) {
                        $avg = (float) Result::query()
                            ->where('subject_id', $subject->id)
                            ->avg('total');

                        $band = $avg >= 80 ? 'excellent'
                            : ($avg >= 70 ? 'good'
                                : ($avg >= 55 ? 'average'
                                    : ($avg > 0 ? 'critical' : 'none')));

                        return (object) [
                            'subject_id' => $subject->id,
                            'subject_name' => $subject->name,
                            'average' => round($avg, 1),
                            'band' => $band,
                        ];
                    })
                    ->values();

                return (object) [
                    'class_id' => $class->id,
                    'class_name' => $class->name,
                    'subjects' => $cells,
                ];
            })
            ->values();
    }

    protected function buildMonthlySeries(
        Collection $records,
        callable $dateResolver,
        callable $valueResolver,
        Carbon $startMonth
    ): Collection {
        $buckets = collect(range(0, 5))
            ->mapWithKeys(fn (int $offset) => [$startMonth->copy()->addMonths($offset)->format('Y-m-01') => 0.0]);

        foreach ($records as $record) {
            $resolvedDate = $dateResolver($record);

            if (! $resolvedDate) {
                continue;
            }

            $key = Carbon::parse($resolvedDate)->startOfMonth()->format('Y-m-01');

            if (! $buckets->has($key)) {
                continue;
            }

            $buckets[$key] += (float) $valueResolver($record);
        }

        return $buckets->map(function (float $total, string $monthKey) {
            return (object) [
                'label' => Carbon::createFromFormat('Y-m-d', $monthKey)->format('M Y'),
                'total' => round($total, 2),
            ];
        })->values();
    }
}
