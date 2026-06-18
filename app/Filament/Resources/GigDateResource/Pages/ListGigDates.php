<?php

namespace App\Filament\Resources\GigDateResource\Pages;

use App\Filament\Resources\GigDateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGigDates extends ListRecords
{
    protected static string $resource = GigDateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
