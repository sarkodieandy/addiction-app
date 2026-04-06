<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Models\FeeBill;
use App\Models\Student;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        protected FinanceService $finance
    ) {
    }

    public function index(Request $request): View
    {
        return view('payments.index', [
            'payments' => $this->finance->paymentsPaginated($request->only('student_id')),
            'title' => 'Payment History',
            'breadcrumbs' => ['Admin', 'Payments'],
        ]);
    }

    public function create(): View
    {
        return view('payments.create', [
            'students' => Student::with('user', 'schoolClass')->get(),
            'feeBills' => FeeBill::with(['student.user', 'fee'])->where('balance', '>', 0)->get(),
            'title' => 'Record Payment',
            'breadcrumbs' => ['Admin', 'Payments', 'Record'],
        ]);
    }

    public function store(PaymentRequest $request): RedirectResponse
    {
        $payment = $this->finance->recordPayment($request->validated(), $request->user());

        return redirect()->route('admin.reports.receipt', $payment)->with('status', 'Payment recorded successfully.');
    }

    public function debtors(): View
    {
        return view('payments.debtors', [
            'debtors' => $this->finance->debtors(50),
            'title' => 'Debtors List',
            'breadcrumbs' => ['Admin', 'Payments', 'Debtors'],
        ]);
    }
}
