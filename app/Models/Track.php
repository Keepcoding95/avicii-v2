<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Track extends Model
{
    protected $fillable = [
        'dj_profile_id',
        'title',
        'subtitle',
        'soundcloud_url',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function djProfile(): BelongsTo
    {
        return $this->belongsTo(DjProfile::class);
    }

    public function displaySubtitle(): string
    {
        if (filled($this->subtitle)) {
            return $this->subtitle;
        }

        if (str_contains($this->title, ' — ')) {
            $parts = explode(' — ', $this->title, 2);

            return $parts[1] ?? '';
        }

        return '';
    }

    public function displayTitle(): string
    {
        if (filled($this->subtitle)) {
            return $this->title;
        }

        if (str_contains($this->title, ' — ')) {
            return explode(' — ', $this->title, 2)[0];
        }

        return $this->title;
    }

    /**
     * @return array{title: string, subtitle: string, soundcloud_url: string, is_featured: bool}
     */
    public function toSignalArray(string $accentHex = '#00f0ff'): array
    {
        return [
            'title' => $this->displayTitle(),
            'subtitle' => $this->displaySubtitle(),
            'soundcloud_url' => $this->soundcloud_url,
            'is_featured' => $this->is_featured,
            'embed_url' => $this->soundcloudEmbedUrl(ltrim($accentHex, '#')),
        ];
    }

    public function soundcloudEmbedUrl(string $accentColor = '00f0ff'): string
    {
        $color = ltrim($accentColor, '#');

        return 'https://w.soundcloud.com/player/?url='.rawurlencode($this->soundcloud_url)
            .'&color=%23'.$color
            .'&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=true';
    }
}
