<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends Model
{
    protected $fillable = [
        'dj_profile_id',
        'platform',
        'label',
        'url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function djProfile(): BelongsTo
    {
        return $this->belongsTo(DjProfile::class);
    }

    public function displayLabel(): string
    {
        return $this->label ?? ucfirst($this->platform);
    }

    public function handle(): ?string
    {
        $path = parse_url($this->url, PHP_URL_PATH);
        if (! is_string($path) || $path === '' || $path === '/') {
            return null;
        }

        $segment = trim($path, '/');
        $parts = explode('/', $segment);
        $handle = end($parts);

        if ($handle === '' || in_array($handle, ['www', 'user', 'channel', 'profile'], true)) {
            return null;
        }

        return '@'.$handle;
    }
}
