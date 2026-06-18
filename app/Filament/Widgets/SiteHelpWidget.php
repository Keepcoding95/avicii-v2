<?php

namespace App\Filament\Widgets;

use App\Support\SiteProfile;
use Filament\Widgets\Widget;

class SiteHelpWidget extends Widget
{
    protected static string $view = 'filament.widgets.site-help';

    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    public function siteUrl(): string
    {
        return url('/');
    }

    public function profileName(): string
    {
        return SiteProfile::active()?->name ?? 'Site';
    }

    public function isPublished(): bool
    {
        return (bool) SiteProfile::active()?->is_published;
    }
}
