<?php

namespace App\Models;

use App\Support\MediaPath;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DjProfile extends Model
{
    /** @use HasFactory<\Database\Factories\DjProfileFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'bio',
        'avatar_path',
        'hero_video_path',
        'hero_deck_path',
        'accent_color',
        'whatsapp_number',
        'booking_enabled',
        'booking_cta_label',
        'booking_message_template',
        'credibility_line',
        'press_kit_url',
        'booking_availability_text',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'booking_enabled' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class);
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class);
    }

    public function gigDates(): HasMany
    {
        return $this->hasMany(GigDate::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(BlockedDate::class);
    }

    public function defaultBookingMessage(): string
    {
        return "Hi! I'd like to book {name} for an event.\n\n"
            ."Event type: {event_type}\n"
            ."Date: {date}\n"
            ."Location: {location}\n"
            ."Name: {guest_name}\n"
            ."Estimated guests: {guests}\n"
            .'Budget: {budget}';
    }

    public function avatarUrl(): ?string
    {
        $path = $this->avatar_path ?: 'images/cinezan.jpeg';

        return MediaPath::url($path);
    }

    public function avatarPathForMeta(): ?string
    {
        if (filled($this->avatar_path) && MediaPath::exists($this->avatar_path)) {
            return $this->avatar_path;
        }

        return MediaPath::exists('images/cinezan.jpeg') ? 'images/cinezan.jpeg' : null;
    }

    public function heroMediaPath(): ?string
    {
        if (filled($this->hero_video_path) && MediaPath::exists($this->hero_video_path)) {
            return $this->hero_video_path;
        }

        if (MediaPath::exists('videos/cinzica.mp4')) {
            return 'videos/cinzica.mp4';
        }

        $image = $this->avatar_path ?: 'images/cinezan.jpeg';

        return MediaPath::exists($image) ? $image : null;
    }

    public function heroMediaUrl(): ?string
    {
        return MediaPath::url($this->heroMediaPath());
    }

    public function isHeroMediaVideo(): bool
    {
        $path = $this->heroMediaPath();

        return $path && preg_match('/\.(mp4|webm)$/i', $path);
    }

    public function accentHex(): string
    {
        $hex = ltrim((string) ($this->accent_color ?: '#00f0ff'), '#');

        return preg_match('/^[0-9a-fA-F]{6}$/', $hex) ? '#'.$hex : '#00f0ff';
    }

    public function shareImageUrl(): ?string
    {
        return $this->avatarUrl() ?? $this->heroDeckImageUrl();
    }

    /**
     * @return array{url: string, width: int, height: int}|null
     */
    public function shareImageMeta(): ?array
    {
        $path = $this->avatarPathForMeta() ?? $this->heroDeckPathForMeta();
        $url = $path ? MediaPath::url($path) : null;

        if (! $url) {
            return null;
        }

        $dimensions = $path ? MediaPath::dimensions($path) : null;

        return [
            'url' => $url,
            'width' => $dimensions['width'] ?? 1200,
            'height' => $dimensions['height'] ?? 630,
        ];
    }

    public function heroDeckImageUrl(): ?string
    {
        $backdrop = $this->heroDeckBackdrop();

        return $backdrop['url'] ?? null;
    }

    /**
     * Static deck background (image / picture only).
     *
     * @return array{type: string, url: string, webp?: string}
     */
    public function heroDeckBackdrop(): array
    {
        if (filled($this->hero_deck_path) && MediaPath::exists($this->hero_deck_path)) {
            return $this->resolveStaticHeroDeck($this->hero_deck_path);
        }

        return $this->defaultHeroDeckBackdrop();
    }

    public function heroDeckPreloadUrl(): ?string
    {
        $backdrop = $this->heroDeckBackdrop();

        return $backdrop['webp'] ?? $backdrop['url'] ?? null;
    }

    /**
     * @return list<string>
     */
    public function schemaSameAs(): array
    {
        return $this->socialLinks
            ->pluck('url')
            ->filter(fn ($url) => filled($url) && filter_var($url, FILTER_VALIDATE_URL))
            ->values()
            ->all();
    }

    public function whatsAppQuickLineUrl(): ?string
    {
        return $this->whatsAppBookingUrl("Hi! I'd like to connect about a booking.");
    }

    /**
     * @return array{type: string, url: string, webp?: string}
     */
    private function resolveStaticHeroDeck(string $path): array
    {
        $url = MediaPath::url($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if ($ext === 'webp') {
            return ['type' => 'image', 'url' => $url];
        }

        $backdrop = ['type' => 'image', 'url' => $url];
        $webpPath = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);

        if ($webpPath !== $path && MediaPath::exists($webpPath)) {
            $backdrop['type'] = 'picture';
            $backdrop['webp'] = MediaPath::url($webpPath);
        }

        return $backdrop;
    }

    /**
     * @return array{type: string, url: string, webp?: string}
     */
    private function defaultHeroDeckBackdrop(): array
    {
        $jpg = 'images/hero-deck-console-2k.jpg';
        $webp = 'images/hero-deck-console-2k.webp';

        if (! MediaPath::exists($jpg)) {
            return ['type' => 'image', 'url' => MediaPath::url($webp) ?? ''];
        }

        $backdrop = [
            'type' => 'picture',
            'url' => MediaPath::url($jpg),
        ];

        if (MediaPath::exists($webp)) {
            $backdrop['webp'] = MediaPath::url($webp);
        }

        return $backdrop;
    }

    private function heroDeckPathForMeta(): ?string
    {
        if (filled($this->hero_deck_path) && MediaPath::exists($this->hero_deck_path)) {
            $ext = strtolower(pathinfo($this->hero_deck_path, PATHINFO_EXTENSION));

            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return $this->hero_deck_path;
            }
        }

        return MediaPath::exists('images/hero-deck-console-2k.jpg')
            ? 'images/hero-deck-console-2k.jpg'
            : null;
    }

    public function bookingAvailabilityLabel(): string
    {
        return filled($this->booking_availability_text)
            ? $this->booking_availability_text
            : 'Channel open · '.date('Y').' season';
    }

    public function whatsAppBookingUrl(?string $message = null): ?string
    {
        if (! $this->booking_enabled || blank($this->whatsapp_number)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp_number);
        if ($digits === '') {
            return null;
        }

        $text = $message ?? $this->booking_message_template ?? $this->defaultBookingMessage();

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($text);
    }
}
