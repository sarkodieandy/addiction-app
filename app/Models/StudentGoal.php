<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'term',
        'year',
        'target_average',
        'target_attendance',
        'target_grade',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'target_average' => 'decimal:2',
            'target_attendance' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
