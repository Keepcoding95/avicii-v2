<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\ScopesToSiteProfile;
use App\Filament\Resources\GigDateResource\Pages;
use App\Models\GigDate;
use App\Support\SiteProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GigDateResource extends Resource
{
    use ScopesToSiteProfile;

    protected static ?string $model = GigDate::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Upcoming dates';

    protected static ?string $navigationGroup = 'Site content';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('dj_profile_id')
                    ->default(fn () => SiteProfile::id())
                    ->required(),
                Forms\Components\DatePicker::make('event_date')
                    ->required()
                    ->helperText('Confirmed gigs automatically block this date on the booking calendar.'),
                Forms\Components\TextInput::make('venue')->required()->maxLength(255),
                Forms\Components\TextInput::make('city')->maxLength(255),
                Forms\Components\TextInput::make('url')->url()->maxLength(255),
                Forms\Components\TextInput::make('sort_order')->numeric()->default(0)->required(),
                Forms\Components\Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('venue'),
                Tables\Columns\TextColumn::make('city'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('event_date')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGigDates::route('/'),
            'create' => Pages\CreateGigDate::route('/create'),
            'edit' => Pages\EditGigDate::route('/{record}/edit'),
        ];
    }
}
