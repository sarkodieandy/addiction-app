<?php

namespace App\Livewire\Attendance;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

class AttendanceMatrix extends Component
{
    public Collection $students;

    public function render(): View
    {
        return view('livewire.attendance.attendance-matrix');
    }
}
