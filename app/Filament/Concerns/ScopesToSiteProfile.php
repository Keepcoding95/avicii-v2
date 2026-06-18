<?php

namespace App\Filament\Concerns;

use App\Support\SiteProfile;
use Illuminate\Database\Eloquent\Builder;

trait ScopesToSiteProfile
{
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('dj_profile_id', SiteProfile::id());
    }
}
