<?php

namespace App\Filament\Resources\GigDateResource\Pages;

use App\Filament\Resources\GigDateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGigDate extends EditRecord
{
    protected static string $resource = GigDateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
