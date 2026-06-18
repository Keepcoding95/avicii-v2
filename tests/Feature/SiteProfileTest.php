<?php

namespace Tests\Feature;

use App\Models\DjProfile;
use App\Models\Track;
use App\Support\PublicSite;
use App\Support\SiteProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SiteProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_primary_slug_is_used_when_multiple_profiles_are_published(): void
    {
        Config::set('dj.primary_slug', 'preferred');

        DjProfile::factory()->create([
            'slug' => 'other',
            'name' => 'Other DJ',
            'is_published' => true,
        ]);

        DjProfile::factory()->create([
            'slug' => 'preferred',
            'name' => 'Preferred DJ',
            'is_published' => true,
        ]);

        $this->assertSame('Preferred DJ', SiteProfile::active()?->name);
        $this->assertSame('Preferred DJ', PublicSite::publishedProfile()?->name);
    }

    public function test_publishing_one_profile_unpublishes_others(): void
    {
        $first = DjProfile::factory()->create(['slug' => 'first', 'is_published' => true]);
        $second = DjProfile::factory()->create(['slug' => 'second', 'is_published' => false]);

        $second->update(['is_published' => true]);

        $first->refresh();
        $second->refresh();

        $this->assertFalse($first->is_published);
        $this->assertTrue($second->is_published);
    }

    public function test_filament_scoped_tracks_only_belong_to_active_profile(): void
    {
        Config::set('dj.primary_slug', 'live');

        $live = DjProfile::factory()->create(['slug' => 'live', 'is_published' => true]);
        $other = DjProfile::factory()->create(['slug' => 'other', 'is_published' => false]);

        Track::query()->create([
            'dj_profile_id' => $live->id,
            'title' => 'Live track',
            'soundcloud_url' => 'https://soundcloud.com/example/live',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Track::query()->create([
            'dj_profile_id' => $other->id,
            'title' => 'Other track',
            'soundcloud_url' => 'https://soundcloud.com/example/other',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $scoped = \App\Filament\Resources\TrackResource::getEloquentQuery()->pluck('title')->all();

        $this->assertSame(['Live track'], $scoped);
    }
}
