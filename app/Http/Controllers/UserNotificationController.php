<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use App\Services\DashboardExperienceService;
use Illuminate\Http\RedirectResponse;

class UserNotificationController extends Controller
{
    public function __construct(
        protected DashboardExperienceService $experience
    ) {
    }

    public function markRead(UserNotification $userNotification): RedirectResponse
    {
        $this->experience->markNotificationRead($userNotification, auth()->user());

        return back();
    }

    public function markAllRead(): RedirectResponse
    {
        $this->experience->markAllNotificationsRead(auth()->user());

        return back()->with('status', 'All notifications marked as read.');
    }
}
