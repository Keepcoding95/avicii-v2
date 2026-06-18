<?php

namespace Tests\Feature;

use App\Models\DjProfile;
use App\Models\SocialLink;
use App\Models\Track;
use App\Support\PublicSite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_profile_is_returned_with_relations(): void
    {
        $profile = DjProfile::factory()->create(['is_published' => true]);
        Track::query()->create([
            'dj_profile_id' => $profile->id,
            'title' => 'Track A',
            'soundcloud_url' => 'https://soundcloud.com/example/track',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $loaded = PublicSite::publishedProfile();

        $this->assertNotNull($loaded);
        $this->assertSame($profile->id, $loaded->id);
        $this->assertCount(1, $loaded->tracks);
    }

    public function test_unpublished_profile_is_not_returned(): void
    {
        DjProfile::factory()->unpublished()->create();

        $this->assertNull(PublicSite::publishedProfile());
    }

    public function test_nav_sections_include_music_when_tracks_exist(): void
    {
        $profile = DjProfile::factory()->create(['is_published' => true]);
        SocialLink::query()->create([
            'dj_profile_id' => $profile->id,
            'platform' => 'instagram',
            'label' => 'Instagram',
            'url' => 'https://instagram.com/testdj',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $loaded = PublicSite::publishedProfile();
        $tracks = [['title' => 'A', 'subtitle' => '', 'soundcloud_url' => 'https://soundcloud.com/x', 'is_featured' => false, 'embed_url' => 'https://w.soundcloud.com/player/?url=x']];
        $sections = PublicSite::navSections($loaded, $tracks, true);

        $ids = array_column($sections, 'id');

        $this->assertContains('music', $ids);
        $this->assertContains('channels', $ids);
        $this->assertContains('booking', $ids);
    }
}
