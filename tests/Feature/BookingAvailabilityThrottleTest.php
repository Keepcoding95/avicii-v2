<?php

namespace Tests\Feature;

use App\Models\DjProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAvailabilityThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_availability_endpoint_is_rate_limited(): void
    {
        DjProfile::factory()->create(['is_published' => true]);

        for ($i = 0; $i < 60; $i++) {
            $this->get(route('availability'))->assertOk();
        }

        $this->get(route('availability'))->assertStatus(429);
    }
}
