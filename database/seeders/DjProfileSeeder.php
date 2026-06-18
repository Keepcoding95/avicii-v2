<?php

namespace Database\Seeders;

use App\Models\BlockedDate;
use App\Models\DjProfile;
use App\Models\GigDate;
use App\Models\SocialLink;
use App\Models\Testimonial;
use App\Models\Track;
use Illuminate\Database\Seeder;

class DjProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profile = DjProfile::query()->updateOrCreate(
            ['slug' => env('DJ_SEED_SLUG', 'dj')],
            [
                'name' => env('DJ_SEED_NAME', 'Your DJ Name'),
                'tagline' => 'House · Techno · Live sets',
                'bio' => 'DJ and producer. Available for clubs, private events, and festivals.',
                'hero_video_path' => 'videos/cinzica.mp4',
                'accent_color' => '#00f0ff',
                'whatsapp_number' => env('DJ_SEED_WHATSAPP', '40000000000'),
                'booking_enabled' => true,
                'booking_cta_label' => 'Book for event',
                'booking_message_template' => "Hi! I'd like to book {name} for an event.\n\n"
                    ."Event type: {event_type}\n"
                    ."Date: {date}\n"
                    ."Location: {location}\n"
                    ."Name: {guest_name}\n"
                    ."Estimated guests: {guests}\n"
                    .'Budget: {budget}',
                'is_published' => true,
            ]
        );

        foreach ($this->socialLinks() as $link) {
            SocialLink::query()->firstOrCreate(
                [
                    'dj_profile_id' => $profile->id,
                    'platform' => $link['platform'],
                ],
                [
                    ...$link,
                    'is_active' => true,
                ]
            );
        }

        foreach ($this->tracks() as $track) {
            Track::query()->firstOrCreate(
                [
                    'dj_profile_id' => $profile->id,
                    'soundcloud_url' => $track['soundcloud_url'],
                ],
                [
                    ...$track,
                    'is_active' => true,
                ]
            );
        }

        foreach ($this->gigs() as $gig) {
            GigDate::query()->firstOrCreate(
                [
                    'dj_profile_id' => $profile->id,
                    'venue' => $gig['venue'],
                ],
                [
                    ...$gig,
                    'is_active' => true,
                ]
            );
        }

        if (BlockedDate::query()->where('dj_profile_id', $profile->id)->doesntExist()) {
            BlockedDate::query()->create([
                'dj_profile_id' => $profile->id,
                'block_date' => now()->addWeeks(3)->next('Sunday')->toDateString(),
                'note' => 'Travel day',
                'is_active' => true,
            ]);
        }

        foreach ($this->testimonials() as $testimonial) {
            Testimonial::query()->firstOrCreate(
                [
                    'dj_profile_id' => $profile->id,
                    'sort_order' => $testimonial['sort_order'],
                ],
                [
                    ...$testimonial,
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * @return list<array{platform: string, label: string, url: string, sort_order: int}>
     */
    private function socialLinks(): array
    {
        return [
            ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/', 'sort_order' => 1],
            ['platform' => 'tiktok', 'label' => 'TikTok', 'url' => 'https://tiktok.com/', 'sort_order' => 2],
            ['platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/', 'sort_order' => 3],
            ['platform' => 'soundcloud', 'label' => 'SoundCloud', 'url' => 'https://soundcloud.com/', 'sort_order' => 4],
            ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/', 'sort_order' => 5],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function tracks(): array
    {
        return [
            [
                'title' => 'Columbiana',
                'subtitle' => 'Dj Kala x Sonny Flame · Afro Latin Remix',
                'soundcloud_url' => 'https://soundcloud.com/djkalaofficialsc/columbianadjkalaafrolatinremix',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'title' => 'Hora Fetelor',
                'subtitle' => 'Irina Rimes · John Trend & Kataa Remix',
                'soundcloud_url' => 'https://soundcloud.com/john-trend/irina-rimes-hora-fetelor-john-trend-kataa-remix',
                'sort_order' => 2,
                'is_featured' => false,
            ],
            [
                'title' => 'Drinkee',
                'subtitle' => 'Sofi Tukker · Deepoow Afro House Remix',
                'soundcloud_url' => 'https://soundcloud.com/deepoow/sofi-tukker-drinkee-deepoow',
                'sort_order' => 3,
                'is_featured' => false,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function gigs(): array
    {
        return [
            [
                'event_date' => now()->addWeeks(2)->next('Saturday')->toDateString(),
                'venue' => 'Neon Club',
                'city' => 'Bucharest',
                'sort_order' => 1,
            ],
            [
                'event_date' => now()->addWeeks(5)->next('Friday')->toDateString(),
                'venue' => 'Rooftop Session',
                'city' => 'Cluj',
                'sort_order' => 2,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function testimonials(): array
    {
        return [
            [
                'quote' => 'Energy from the first track to the last — our wedding dance floor never emptied.',
                'author' => 'Maria & Andrei',
                'role' => 'Wedding · Bucharest',
                'sort_order' => 1,
            ],
            [
                'quote' => 'Reads the room perfectly. Professional setup, on time, and the crowd stayed until close.',
                'author' => 'Club Neon',
                'role' => 'Resident night',
                'sort_order' => 2,
            ],
            [
                'quote' => 'We booked for a corporate summer party — classy warm-up, then peak-hour bangers. Would book again.',
                'author' => 'Elena D.',
                'role' => 'Corporate event planner',
                'sort_order' => 3,
            ],
            [
                'quote' => 'Transparent on availability and pricing over WhatsApp. The set matched exactly what we discussed.',
                'author' => 'Tomas K.',
                'role' => 'Private party host',
                'sort_order' => 4,
            ],
        ];
    }
}
