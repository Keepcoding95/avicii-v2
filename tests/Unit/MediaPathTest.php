<?php

namespace Tests\Unit;

use App\Support\MediaPath;
use Tests\TestCase;

class MediaPathTest extends TestCase
{
    public function test_url_resolves_public_path(): void
    {
        $this->assertNotNull(MediaPath::url('favicon.svg'));
    }

    public function test_exists_returns_false_for_missing_path(): void
    {
        $this->assertFalse(MediaPath::exists('images/does-not-exist.jpg'));
    }
}
