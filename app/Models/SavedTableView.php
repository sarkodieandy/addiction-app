<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedTableView extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'context',
        'name',
        'route_name',
        'query',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'query' => 'array',
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
