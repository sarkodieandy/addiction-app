<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(
        protected SearchService $search
    ) {
    }

    public function __invoke(Request $request): View
    {
        $query = trim((string) $request->string('q'));
        $results = $query !== '' ? $this->search->search($request->user(), $query, 8) : [
            'students' => collect(),
            'teachers' => collect(),
            'classes' => collect(),
            'subjects' => collect(),
            'payments' => collect(),
            'users' => collect(),
            'announcements' => collect(),
        ];

        return view('search.index', [
            'query' => $query,
            'results' => $results,
            'title' => 'Search Center',
            'breadcrumbs' => ['Search Center'],
        ]);
    }
}

