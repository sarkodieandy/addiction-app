<?php

namespace App\Livewire\Students;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class StudentTable extends Component
{
    public LengthAwarePaginator $students;

    public function render(): View
    {
        return view('livewire.students.student-table');
    }
}
