<?php

namespace App\Support;

use App\Models\DjProfile;

class PublicSite
{
    public static function publishedProfile(): ?DjProfile
    {
        return SiteProfile::activeQuery()
            ->with([
                'socialLinks' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('sort_order'),
                'tracks' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order'),
                'galleryImages' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('sort_order'),
                'gigDates' => fn ($query) => $query
                    ->where('is_active', true)
                    ->where('event_date', '>=', now()->toDateString())
                    ->orderBy('event_date')
                    ->orderBy('sort_order'),
                'testimonials' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('sort_order'),
            ])
            ->first();
    }

    /**
     * @return array<int, array{id: string, label: string, num: string}>
     */
    public static function navSections(DjProfile $profile, array $signalTracks, bool $hasBooking, ?bool $hasGallery = null): array
    {
        $sections = [
            ['id' => 'hero', 'label' => 'Home', 'num' => '01'],
        ];

        $n = 2;

        if ($signalTracks !== []) {
            $sections[] = ['id' => 'music', 'label' => 'Music', 'num' => self::num($n++)];
        }

        $galleryVisible = $hasGallery ?? $profile->galleryImages->isNotEmpty();
        if ($galleryVisible) {
            $sections[] = ['id' => 'gallery', 'label' => 'Gallery', 'num' => self::num($n++)];
        }

        if ($profile->gigDates->isNotEmpty()) {
            $sections[] = ['id' => 'dates', 'label' => 'Dates', 'num' => self::num($n++)];
        }

        if ($profile->socialLinks->isNotEmpty()) {
            $sections[] = ['id' => 'channels', 'label' => 'Channels', 'num' => self::num($n++)];
        }

        if ($profile->testimonials->isNotEmpty()) {
            $sections[] = ['id' => 'voices', 'label' => 'Voices', 'num' => self::num($n++)];
        }

        if ($hasBooking && $profile->booking_enabled) {
            $sections[] = ['id' => 'booking', 'label' => 'Book', 'num' => self::num($n)];
        }

        return $sections;
    }

    /**
     * @return list<string>
     */
    public static function sectionIds(DjProfile $profile, array $signalTracks, bool $hasBooking, ?bool $hasGallery = null): array
    {
        return array_column(self::navSections($profile, $signalTracks, $hasBooking, $hasGallery), 'id');
    }

    private static function num(int $n): string
    {
        return str_pad((string) $n, 2, '0', STR_PAD_LEFT);
    }
}
