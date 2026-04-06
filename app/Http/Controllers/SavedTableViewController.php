<?php

namespace App\Http\Controllers;

use App\Models\SavedTableView;
use App\Services\DashboardExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SavedTableViewController extends Controller
{
    public function __construct(
        protected DashboardExperienceService $experience
    ) {
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'context' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'route_name' => ['required', 'string', 'max:120'],
            'query' => ['nullable', 'string'],
        ]);

        $query = [];

        if (! empty($validated['query'])) {
            $decoded = json_decode((string) $validated['query'], true);
            $query = is_array($decoded) ? $decoded : [];
        }

        $this->experience->saveView(
            $request->user(),
            $validated['context'],
            $validated['name'],
            $validated['route_name'],
            $query
        );

        return back()->with('status', 'Saved view created.');
    }

    public function destroy(SavedTableView $savedTableView): RedirectResponse
    {
        $this->experience->deleteView(auth()->user(), $savedTableView);

        return back()->with('status', 'Saved view removed.');
    }
}
