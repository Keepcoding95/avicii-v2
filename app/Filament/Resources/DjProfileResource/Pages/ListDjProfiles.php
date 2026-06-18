<?php

namespace App\Filament\Resources\DjProfileResource\Pages;

use App\Filament\Resources\DjProfileResource;
use App\Support\SiteProfile;
use Filament\Resources\Pages\ListRecords;

class ListDjProfiles extends ListRecords
{
    protected static string $resource = DjProfileResource::class;

    public function mount(): void
    {
        parent::mount();

        $profile = SiteProfile::active() ?? SiteProfile::model();

        $this->redirect(DjProfileResource::getUrl('edit', ['record' => $profile]));
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
