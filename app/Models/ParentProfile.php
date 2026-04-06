<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParentProfile extends Model
{
    /** @use HasFactory<\Database\Factories\ParentProfileFactory> */
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = [
        'user_id',
        'occupation',
        'phone',
        'address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    public function contactRequests(): HasMany
    {
        return $this->hasMany(ParentContactRequest::class);
    }
}
