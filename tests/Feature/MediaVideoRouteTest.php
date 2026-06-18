<?php

namespace Tests\Feature;

use Tests\TestCase;

class MediaVideoRouteTest extends TestCase
{
    public function test_serves_video_file_from_storage(): void
    {
        $dir = storage_path('app/public/videos');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'test-media-route.mp4';
        $path = $dir.DIRECTORY_SEPARATOR.$filename;
        file_put_contents($path, 'not-a-real-mp4');

        try {
            $this->get(route('media.video', ['file' => $filename]))
                ->assertOk();
        } finally {
            @unlink($path);
        }
    }

    public function test_returns_404_for_missing_file(): void
    {
        $this->get(route('media.video', ['file' => 'does-not-exist-'.uniqid().'.mp4']))
            ->assertNotFound();
    }

    public function test_rejects_slashes_in_filename(): void
    {
        $this->get('/media/videos/subdir%2Fclip.mp4')
            ->assertNotFound();
    }

    public function test_rejects_non_video_extensions(): void
    {
        $dir = storage_path('app/public/videos');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'readme.txt';
        $path = $dir.DIRECTORY_SEPARATOR.$filename;
        file_put_contents($path, 'not a video');

        try {
            $this->get(route('media.video', ['file' => $filename]))
                ->assertNotFound();
        } finally {
            @unlink($path);
        }
    }
}
