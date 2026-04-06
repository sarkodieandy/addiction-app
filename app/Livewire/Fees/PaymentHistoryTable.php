<?php

namespace App\Livewire\Fees;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PaymentHistoryTable extends Component
{
    public LengthAwarePaginator $payments;

    public function render(): View
    {
        return view('livewire.fees.payment-history-table');
    }
}
