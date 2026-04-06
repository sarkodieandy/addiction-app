<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admission_no',
        'class_id',
        'parent_id',
        'dob',
        'gender',
        'address',
        'medical_info',
        'guardian_info',
        'admission_date',
        'passport_photo_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'admission_date' => 'date',
            'medical_info' => 'array',
            'guardian_info' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function parentProfile(): BelongsTo
    {
        return $this->belongsTo(ParentProfile::class, 'parent_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }

    public function feeBills(): HasMany
    {
        return $this->hasMany(FeeBill::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(StudentPromotion::class);
    }

    public function goals(): HasMany
    {
        return $this->hasMany(StudentGoal::class);
    }

    public function plannerItems(): HasMany
    {
        return $this->hasMany(PlannerItem::class);
    }

    public function contactRequests(): HasMany
    {
        return $this->hasMany(ParentContactRequest::class);
    }
}
