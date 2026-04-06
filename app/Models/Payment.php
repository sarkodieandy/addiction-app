<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id',
        'fee_bill_id',
        'received_by',
        'amount',
        'method',
        'reference',
        'phone_number',
        'notes',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function feeBill(): BelongsTo
    {
        return $this->belongsTo(FeeBill::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
