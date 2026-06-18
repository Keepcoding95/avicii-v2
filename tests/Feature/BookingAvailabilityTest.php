<?php

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\DjProfile;
use App\Models\GigDate;
use App\Support\BookingAvailability;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_gig_dates_are_blocked_for_booking(): void
    {
        $profile = DjProfile::factory()->create(['is_published' => true]);
        $date = now()->addWeek()->toDateString();

        GigDate::query()->create([
            'dj_profile_id' => $profile->id,
            'event_date' => $date,
            'venue' => 'Test Club',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->assertContains($date, BookingAvailability::blockedDates($profile));
        $this->assertTrue(BookingAvailability::isBlocked($profile, $date));
    }

    public function test_manual_blocked_dates_merge_with_gigs(): void
    {
        $profile = DjProfile::factory()->create(['is_published' => true]);
        $manual = now()->addDays(10)->toDateString();

        BlockedDate::query()->create([
            'dj_profile_id' => $profile->id,
            'block_date' => $manual,
            'is_active' => true,
        ]);

        $this->assertContains($manual, BookingAvailability::blockedDates($profile));
    }

    public function test_availability_api_returns_json(): void
    {
        DjProfile::factory()->create(['is_published' => true]);

        $this->getJson(route('availability'))
            ->assertOk()
            ->assertJsonStructure(['blocked', 'suggested']);
    }
}
