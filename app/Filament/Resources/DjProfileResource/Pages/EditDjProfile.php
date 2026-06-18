<?php

namespace App\Filament\Resources\DjProfileResource\Pages;

use App\Filament\Resources\DjProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDjProfile extends EditRecord
{
    protected static string $resource = DjProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view_site')
                ->label('View live site')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => url('/'))
                ->openUrlInNewTab(),
        ];
    }
}
