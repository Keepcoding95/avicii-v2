<?php

namespace App\Http\Controllers;

use App\Support\BookingAvailability;
use App\Support\MediaPath;
use App\Support\PublicSite;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DjController extends Controller
{
    public function index(): View
    {
        $profile = PublicSite::publishedProfile();

        if (! $profile) {
            return view('dj.unpublished');
        }

        $accentHex = $profile->accentHex();
        $signalTracks = $profile->tracks
            ->map(fn ($track) => $track->toSignalArray($accentHex))
            ->values()
            ->all();

        $bookingUrl = $profile->whatsAppBookingUrl();
        $galleryVideos = collect(glob(storage_path('app/public/videos/*')) ?: [])
            ->map(fn (string $absolute) => str_replace('\\', '/', ltrim(str_replace(storage_path('app/public'), '', $absolute), '/')))
            ->filter(fn (string $path) => preg_match('/\.(mp4|webm|ogg)$/i', $path))
            ->sort()
            ->values()
            ->map(function (string $path): array {
                $filename = pathinfo($path, PATHINFO_FILENAME);
                $absolute = MediaPath::absolutePath($path);
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime = match ($extension) {
                    'webm' => 'video/webm',
                    'ogg', 'ogv' => 'video/ogg',
                    default => 'video/mp4',
                };
                $label = Str::of(str_replace(['_', '-'], ' ', $filename))
                    ->squish()
                    ->title()
                    ->toString();

                return [
                    'path' => $path,
                    'url' => route('media.video', ['file' => basename($path)]),
                    'caption' => $label,
                    'mime' => $absolute && is_file($absolute) ? (mime_content_type($absolute) ?: $mime) : $mime,
                ];
            });
        $hasGallery = $profile->galleryImages->isNotEmpty() || $galleryVideos->isNotEmpty();

        return view('dj.index', [
            'profile' => $profile,
            'heroMediaUrl' => $profile->heroMediaUrl(),
            'heroMediaIsVideo' => $profile->isHeroMediaVideo(),
            'heroPosterUrl' => $profile->avatarUrl(),
            'heroDeckBackdrop' => $profile->heroDeckBackdrop(),
            'bookingUrl' => $bookingUrl,
            'bookingQuickUrl' => $profile->whatsAppQuickLineUrl(),
            'whatsappDigits' => preg_replace('/\D+/', '', $profile->whatsapp_number ?? ''),
            'signalTracks' => $signalTracks,
            'galleryImages' => $profile->galleryImages,
            'galleryVideos' => $galleryVideos,
            'gigDates' => $profile->gigDates,
            'testimonials' => $profile->testimonials,
            'navSections' => PublicSite::navSections($profile, $signalTracks, (bool) $bookingUrl, $hasGallery),
            'shareImageMeta' => $profile->shareImageMeta(),
            'bookingMessageTemplate' => $profile->booking_message_template ?? $profile->defaultBookingMessage(),
            'blockedDates' => BookingAvailability::blockedDates($profile),
            'suggestedDates' => BookingAvailability::suggestedDates($profile),
        ]);
    }
}
