<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\ApprovalDecisionRequest;
use App\Http\Requests\SuperAdmin\CreateApprovalRequest;
use App\Models\ApprovalRequest;
use App\Services\SuperAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(Request $request): View
    {
        return view('superadmin.approvals.index', [
            'approvals' => $this->superAdmin->approvalsPaginated($request->only('status', 'type')),
            'title' => 'Approval Workflows',
            'breadcrumbs' => ['Super Admin', 'Approvals'],
        ]);
    }

    public function store(CreateApprovalRequest $request): RedirectResponse
    {
        $payload = $request->filled('payload')
            ? json_decode((string) $request->input('payload'), true)
            : null;

        $this->superAdmin->createApprovalRequest([
            'type' => $request->string('type')->toString(),
            'payload' => is_array($payload) ? $payload : null,
            'notes' => $request->string('notes')->toString(),
        ], $request->user());

        return back()->with('status', 'Approval request created.');
    }

    public function approve(ApprovalDecisionRequest $request, ApprovalRequest $approvalRequest): RedirectResponse
    {
        $this->superAdmin->decideApproval($approvalRequest, 'approved', $request->string('notes')->toString(), $request->user());

        return back()->with('status', "Approval {$approvalRequest->reference} approved.");
    }

    public function reject(ApprovalDecisionRequest $request, ApprovalRequest $approvalRequest): RedirectResponse
    {
        $this->superAdmin->decideApproval($approvalRequest, 'rejected', $request->string('notes')->toString(), $request->user());

        return back()->with('status', "Approval {$approvalRequest->reference} rejected.");
    }
}
