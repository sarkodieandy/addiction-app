<?php

namespace App\Livewire\Dashboard;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class StatsOverview extends Component
{
    public array $stats = [];

    public function render(): View
    {
        return view('livewire.dashboard.stats-overview');
    }
}
