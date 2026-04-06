<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Payment;
use App\Models\Student;
use App\Services\ResultService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(
        protected ResultService $resultService
    ) {
    }

    public function receipt(Payment $payment): Response
    {
        $payment->load(['student.user', 'student.schoolClass', 'feeBill.fee', 'cashier']);

        return Pdf::loadView('pdf.receipt', [
            'payment' => $payment,
        ])->download("receipt-{$payment->id}.pdf");
    }

    public function reportCard(Student $student, Exam $exam): Response
    {
        return $this->downloadReportCard($student, $exam);
    }

    public function parentReportCard(Request $request, Student $student, Exam $exam): Response
    {
        $parentId = $request->user()?->parentProfile?->id;

        abort_unless($parentId && $student->parent_id === $parentId, 403);
        abort_unless($exam->class_id === $student->class_id, 403);

        return $this->downloadReportCard($student, $exam);
    }

    public function studentReportCard(Request $request, Exam $exam): Response
    {
        $student = $request->user()?->studentProfile;

        abort_unless($student, 404);
        abort_unless($exam->class_id === $student->class_id, 403);

        return $this->downloadReportCard($student, $exam);
    }

    protected function downloadReportCard(Student $student, Exam $exam): Response
    {
        return Pdf::loadView('pdf.report-card', $this->resultService->reportCard($student, $exam))
            ->download("report-card-{$student->admission_no}-{$exam->id}.pdf");
    }
}
