<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FeeRequest;
use App\Models\Fee;
use App\Models\FeeBill;
use App\Models\SchoolClass;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeController extends Controller
{
    public function __construct(
        protected FinanceService $finance
    ) {
    }

    public function index(Request $request): View
    {
        return view('fees.index', [
            'fees' => $this->finance->feesPaginated($request->only('class_id')),
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Fee Setup',
            'breadcrumbs' => ['Admin', 'Fees'],
        ]);
    }

    public function create(): View
    {
        return view('fees.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Create Fee Structure',
            'breadcrumbs' => ['Admin', 'Fees', 'Create'],
        ]);
    }

    public function store(FeeRequest $request): RedirectResponse
    {
        $this->finance->createFee($request->validated(), $request->user());

        return redirect()->route('admin.fees.index')->with('status', 'Fee structure created successfully.');
    }

    public function edit(Fee $fee): View
    {
        return view('fees.edit', [
            'fee' => $fee,
            'classes' => SchoolClass::orderBy('name')->get(),
            'title' => 'Edit Fee Structure',
            'breadcrumbs' => ['Admin', 'Fees', 'Edit'],
        ]);
    }

    public function update(FeeRequest $request, Fee $fee): RedirectResponse
    {
        $this->finance->updateFee($fee, $request->validated(), $request->user());

        return redirect()->route('admin.fees.index')->with('status', 'Fee structure updated successfully.');
    }

    public function bills(): View
    {
        return view('fees.bills', [
            'bills' => FeeBill::with(['student.user', 'student.schoolClass', 'fee'])->latest()->paginate(15),
            'title' => 'Fee Bills',
            'breadcrumbs' => ['Admin', 'Fees', 'Bills'],
        ]);
    }
}
