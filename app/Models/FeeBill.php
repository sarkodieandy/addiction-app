<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeBill extends Model
{
    /** @use HasFactory<\Database\Factories\FeeBillFactory> */
    use HasFactory;

    protected $fillable = [
        'fee_id',
        'student_id',
        'billed_amount',
        'balance',
        'status',
        'due_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'billed_amount' => 'decimal:2',
            'balance' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    public function fee(): BelongsTo
    {
        return $this->belongsTo(Fee::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
