<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use App\Services\AcademicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function __construct(
        protected AcademicService $academics
    ) {
    }

    public function index(): View
    {
        return view('announcements.index', [
            'announcements' => $this->academics->announcementsPaginated(),
            'title' => 'Announcements',
            'breadcrumbs' => ['Admin', 'Announcements'],
        ]);
    }

    public function create(): View
    {
        return view('announcements.create', [
            'title' => 'Create Announcement',
            'breadcrumbs' => ['Admin', 'Announcements', 'Create'],
        ]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $this->academics->createAnnouncement($request->validated() + ['created_by' => $request->user()->id], $request->user());

        return redirect()->route('admin.announcements.index')->with('status', 'Announcement published successfully.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('announcements.edit', [
            'announcement' => $announcement,
            'title' => 'Edit Announcement',
            'breadcrumbs' => ['Admin', 'Announcements', 'Edit'],
        ]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $this->academics->updateAnnouncement($announcement, $request->validated(), $request->user());

        return redirect()->route('admin.announcements.index')->with('status', 'Announcement updated successfully.');
    }
}
