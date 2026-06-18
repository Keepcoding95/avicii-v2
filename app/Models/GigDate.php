<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GigDate extends Model
{
    protected $fillable = [
        'dj_profile_id',
        'event_date',
        'venue',
        'city',
        'url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function djProfile(): BelongsTo
    {
        return $this->belongsTo(DjProfile::class);
    }

    public function displayLocation(): string
    {
        return filled($this->city)
            ? "{$this->venue} · {$this->city}"
            : $this->venue;
    }

    public function formattedDate(): string
    {
        return $this->event_date->format('j M Y');
    }
}
