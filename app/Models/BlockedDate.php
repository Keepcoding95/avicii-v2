<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockedDate extends Model
{
    protected $fillable = [
        'dj_profile_id',
        'block_date',
        'note',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'block_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function djProfile(): BelongsTo
    {
        return $this->belongsTo(DjProfile::class);
    }
}
