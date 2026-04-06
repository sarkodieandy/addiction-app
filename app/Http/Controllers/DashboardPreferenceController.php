<?php

namespace App\Http\Controllers;

use App\Services\DashboardExperienceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardPreferenceController extends Controller
{
    public function __construct(
        protected DashboardExperienceService $experience
    ) {
    }

    public function storeWidgetOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'scope' => ['required', 'string', 'max:100'],
            'order' => ['required', 'array'],
            'order.*' => ['required', 'string', 'max:120'],
        ]);

        $this->experience->saveWidgetOrder($request->user(), $validated['scope'], $validated['order']);

        return response()->json(['saved' => true]);
    }
}
