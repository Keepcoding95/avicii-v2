<?php

namespace App\Models;

use App\Support\MediaPath;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = [
        'dj_profile_id',
        'quote',
        'author',
        'role',
        'avatar_path',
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

    public function avatarUrl(): string
    {
        if (filled($this->avatar_path) && MediaPath::exists($this->avatar_path)) {
            return MediaPath::url($this->avatar_path);
        }

        $seed = rawurlencode($this->author ?: 'guest');

        return "https://api.dicebear.com/9.x/notionists/png?seed={$seed}&size=128&backgroundColor=0a1628,0d9488,1e3a5f";
    }
}
