<?php

namespace App\Livewire\Results;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ResultsTable extends Component
{
    public LengthAwarePaginator $results;

    public function render(): View
    {
        return view('livewire.results.results-table');
    }
}
