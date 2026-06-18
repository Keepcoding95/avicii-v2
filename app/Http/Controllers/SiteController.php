<?php

namespace App\Http\Controllers;

use App\Support\PublicSite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    public function sitemap(): Response
    {
        $profile = PublicSite::publishedProfile();
        $base = rtrim(url('/'), '/');
        $lastmod = ($profile?->updated_at ?? now())->toAtomString();

        $sectionUrls = '';
        if ($profile) {
            $signalTracks = $profile->tracks
                ->map(fn ($track) => $track->toSignalArray($profile->accentHex()))
                ->values()
                ->all();
            $hasBooking = (bool) $profile->whatsAppBookingUrl();

            $sectionUrls = collect(PublicSite::sectionIds($profile, $signalTracks, $hasBooking))
                ->reject(fn (string $id) => $id === 'hero')
                ->map(fn (string $id) => "    <url>\n        <loc>{$base}/#{$id}</loc>\n        <lastmod>{$lastmod}</lastmod>\n    </url>")
                ->join("\n");
        }

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{$base}/</loc>
        <lastmod>{$lastmod}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
{$sectionUrls}
</urlset>
XML;

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function manifest(): JsonResponse
    {
        $profile = PublicSite::publishedProfile();

        $icon = $profile?->shareImageMeta()['url'] ?? asset('favicon.svg');
        $iconType = str_ends_with(parse_url($icon, PHP_URL_PATH) ?? '', '.svg')
            ? 'image/svg+xml'
            : 'image/jpeg';

        return response()->json([
            'name' => $profile?->name ?? config('app.name'),
            'short_name' => $profile?->name ?? config('app.name'),
            'description' => $profile?->tagline ?? $profile?->name ?? config('app.name'),
            'start_url' => '/',
            'display' => 'standalone',
            'background_color' => '#000000',
            'theme_color' => $profile?->accentHex() ?? '#00f0ff',
            'icons' => [
                [
                    'src' => $icon,
                    'sizes' => '512x512',
                    'type' => $iconType,
                    'purpose' => 'any',
                ],
            ],
        ]);
    }

    public function robots(): Response
    {
        $sitemap = url('/sitemap.xml');

        return response("User-agent: *\nAllow: /\n\nSitemap: {$sitemap}\n", 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}
