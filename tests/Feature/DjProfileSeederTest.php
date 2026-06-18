<?php

namespace Tests\Feature;

use App\Models\DjProfile;
use App\Models\GigDate;
use App\Models\SocialLink;
use App\Models\Testimonial;
use App\Models\Track;
use Database\Seeders\DjProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DjProfileSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_can_run_twice_without_duplicates(): void
    {
        $this->seed(DjProfileSeeder::class);

        $profileCount = DjProfile::query()->count();
        $trackCount = Track::query()->count();
        $socialCount = SocialLink::query()->count();
        $gigCount = GigDate::query()->count();
        $testimonialCount = Testimonial::query()->count();

        $this->seed(DjProfileSeeder::class);

        $this->assertSame($profileCount, DjProfile::query()->count());
        $this->assertSame($trackCount, Track::query()->count());
        $this->assertSame($socialCount, SocialLink::query()->count());
        $this->assertSame($gigCount, GigDate::query()->count());
        $this->assertSame($testimonialCount, Testimonial::query()->count());
    }
}
