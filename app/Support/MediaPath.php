<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaPath
{
    public static function exists(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return true;
        }

        return file_exists(public_path($path))
            || Storage::disk('public')->exists($path);
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return null;
    }

    /**
     * @return array{width: int, height: int}|null
     */
    public static function dimensions(?string $path): ?array
    {
        if (blank($path)) {
            return null;
        }

        $absolute = self::absolutePath($path);

        if (! $absolute || ! is_file($absolute)) {
            return null;
        }

        $size = @getimagesize($absolute);

        if (! $size) {
            return null;
        }

        return ['width' => $size[0], 'height' => $size[1]];
    }

    public static function absolutePath(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->path($path);
        }

        $public = public_path($path);

        return file_exists($public) ? $public : null;
    }
}
