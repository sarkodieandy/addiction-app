<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\CreateBackupSnapshotRequest;
use App\Models\BackupSnapshot;
use App\Services\SuperAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(): View
    {
        return view('superadmin.backups.index', [
            'backups' => $this->superAdmin->backupsPaginated(),
            'title' => 'Backups & Recovery',
            'breadcrumbs' => ['Super Admin', 'Backups'],
        ]);
    }

    public function store(CreateBackupSnapshotRequest $request): RedirectResponse
    {
        $snapshot = $this->superAdmin->createBackupSnapshot($request->validated(), $request->user());

        return back()->with('status', "Backup created with status: {$snapshot->status}.");
    }

    public function download(BackupSnapshot $backupSnapshot): StreamedResponse|RedirectResponse
    {
        if (! $this->superAdmin->backupsDiskFileExists($backupSnapshot)) {
            return back()->with('status', 'Backup file is not available.');
        }

        return Storage::disk($backupSnapshot->disk)->download(
            $backupSnapshot->file_path,
            $backupSnapshot->name.'-'.basename($backupSnapshot->file_path)
        );
    }

    public function restore(BackupSnapshot $backupSnapshot): RedirectResponse
    {
        $restored = $this->superAdmin->restoreBackupSnapshot($backupSnapshot, auth()->user());

        if (! $restored) {
            return back()->with('status', 'Restore failed. Only completed SQLite snapshots can be restored.');
        }

        return back()->with('status', "Backup {$backupSnapshot->name} restored successfully.");
    }
}
