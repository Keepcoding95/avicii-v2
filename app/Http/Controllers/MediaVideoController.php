<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaVideoController extends Controller
{
    /** @var list<string> */
    private const ALLOWED_EXTENSIONS = ['mp4', 'webm', 'ogg', 'ogv'];

    public function __invoke(string $file): BinaryFileResponse
    {
        $basename = basename($file);
        $extension = strtolower(pathinfo($basename, PATHINFO_EXTENSION));

        abort_unless(
            $basename === $file
            && in_array($extension, self::ALLOWED_EXTENSIONS, true),
            404
        );

        $base = realpath(storage_path('app/public/videos'));
        $target = $base ? realpath($base.DIRECTORY_SEPARATOR.$basename) : false;

        abort_unless($base && $target && str_starts_with($target, $base) && is_file($target), 404);

        return response()->file($target, [
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
