<?php

namespace App\Support;

use App\Models\DjProfile;
use Illuminate\Database\Eloquent\Builder;

class SiteProfile
{
    public static function active(): ?DjProfile
    {
        return static::activeQuery()->first();
    }

    public static function activeQuery(): Builder
    {
        $slug = config('dj.primary_slug');

        if (filled($slug)) {
            $preferred = DjProfile::query()
                ->where('slug', $slug)
                ->where('is_published', true);

            if ($preferred->exists()) {
                return $preferred;
            }
        }

        return DjProfile::query()
            ->where('is_published', true)
            ->orderBy('id');
    }

    public static function id(): int
    {
        return (int) (static::active()?->id ?? DjProfile::query()->orderBy('id')->value('id'));
    }

    public static function model(): DjProfile
    {
        return static::active() ?? DjProfile::query()->orderBy('id')->firstOrFail();
    }
}
