<?php

namespace Tests\Feature;

use App\Models\DjProfile;
use App\Models\Track;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DjSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_for_published_profile(): void
    {
        DjProfile::factory()->create([
            'name' => 'Neon DJ',
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Neon DJ', false);
    }

    public function test_homepage_shows_offline_when_unpublished(): void
    {
        DjProfile::factory()->unpublished()->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Transmission paused', false);
    }

    public function test_sitemap_lists_only_active_sections(): void
    {
        $profile = DjProfile::factory()->create(['is_published' => true]);
        Track::query()->create([
            'dj_profile_id' => $profile->id,
            'title' => 'Track',
            'soundcloud_url' => 'https://soundcloud.com/example/track',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee('#music', false);
        $response->assertDontSee('#gallery', false);
    }

    public function test_custom_404_page(): void
    {
        $this->get('/does-not-exist')
            ->assertNotFound()
            ->assertSee('Signal lost', false);
    }

    public function test_hero_deck_backdrop_is_static_picture_by_default(): void
    {
        $profile = DjProfile::factory()->create();

        $backdrop = $profile->heroDeckBackdrop();

        $this->assertContains($backdrop['type'], ['picture', 'image']);
        $this->assertArrayNotHasKey('mime', $backdrop);
    }
}
