<?php

namespace App\Services;

use App\Models\DashboardPreference;
use App\Models\SavedTableView;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Collection;

class DashboardExperienceService
{
    public function widgetOrder(User $user, string $scope): array
    {
        $preference = DashboardPreference::query()
            ->where('user_id', $user->id)
            ->where('scope', $scope)
            ->first();

        if (! $preference || ! is_array($preference->preferences)) {
            return [];
        }

        $order = $preference->preferences['order'] ?? [];

        return is_array($order) ? $order : [];
    }

    public function saveWidgetOrder(User $user, string $scope, array $order): DashboardPreference
    {
        return DashboardPreference::updateOrCreate(
            ['user_id' => $user->id, 'scope' => $scope],
            ['preferences' => ['order' => array_values(array_unique(array_filter($order)))]]
        );
    }

    public function notifications(User $user, int $limit = 8): Collection
    {
        return UserNotification::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function unreadNotificationCount(User $user): int
    {
        return UserNotification::query()
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();
    }

    public function markNotificationRead(UserNotification $notification, User $user): void
    {
        if ($notification->user_id !== $user->id) {
            abort(403);
        }

        $notification->forceFill(['read_at' => now()])->save();
    }

    public function markAllNotificationsRead(User $user): void
    {
        UserNotification::query()
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function pushNotification(User $user, string $title, ?string $body = null, ?string $url = null, string $level = 'info', string $type = 'system', array $meta = []): UserNotification
    {
        return UserNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'level' => $level,
            'meta' => $meta,
        ]);
    }

    public function savedViews(User $user, string $context): Collection
    {
        return SavedTableView::query()
            ->where('user_id', $user->id)
            ->where('context', $context)
            ->orderByDesc('is_default')
            ->latest()
            ->get();
    }

    public function saveView(User $user, string $context, string $name, string $routeName, array $query): SavedTableView
    {
        return SavedTableView::create([
            'user_id' => $user->id,
            'context' => $context,
            'name' => $name,
            'route_name' => $routeName,
            'query' => $query,
        ]);
    }

    public function deleteView(User $user, SavedTableView $view): void
    {
        if ($view->user_id !== $user->id) {
            abort(403);
        }

        $view->delete();
    }
}
