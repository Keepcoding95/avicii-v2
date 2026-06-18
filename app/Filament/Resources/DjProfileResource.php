<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DjProfileResource\Pages;
use App\Models\DjProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DjProfileResource extends Resource
{
    protected static ?string $model = DjProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationLabel = 'Site profile';

    protected static ?string $modelLabel = 'DJ profile';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Brand')
                    ->schema([
                        Forms\Components\TextInput::make('name')->required()->maxLength(255),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Locked to DJ_SEED_SLUG in .env ('.config('dj.primary_slug', 'avicii').'). Ask a developer to change it.'),
                        Forms\Components\TextInput::make('tagline')->maxLength(255),
                        Forms\Components\Textarea::make('bio')->rows(4)->columnSpanFull(),
                        Forms\Components\TextInput::make('credibility_line')
                            ->label('Credibility line')
                            ->helperText('Short line under the hero headline.')
                            ->maxLength(255),
                        Forms\Components\ColorPicker::make('accent_color')->required(),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Media')
                    ->description('Uploads use the public disk. Event gallery video clips go in storage/app/public/videos/ (not here).')
                    ->schema([
                        Forms\Components\FileUpload::make('avatar_path')
                            ->label('Avatar / share image')
                            ->image()
                            ->directory('images/site')
                            ->visibility('public')
                            ->maxSize(5120),
                        Forms\Components\FileUpload::make('hero_deck_path')
                            ->label('Hero deck background (static)')
                            ->image()
                            ->directory('images/site/deck')
                            ->visibility('public')
                            ->helperText('Full-width deck photo behind the hero. JPG, PNG, or WebP only.')
                            ->maxSize(8192),
                        Forms\Components\FileUpload::make('hero_video_path')
                            ->label('Hero DJ frame')
                            ->directory('videos/site')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'video/mp4',
                                'video/webm',
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->helperText('Portrait clip in the neon frame (e.g. cinzica.mp4).')
                            ->maxSize(20480),
                        Forms\Components\TextInput::make('press_kit_url')
                            ->label('Press kit URL')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Booking')
                    ->schema([
                        Forms\Components\TextInput::make('whatsapp_number')->maxLength(20),
                        Forms\Components\Toggle::make('booking_enabled')->default(true),
                        Forms\Components\TextInput::make('booking_cta_label')->required()->maxLength(255),
                        Forms\Components\TextInput::make('booking_availability_text')->maxLength(255),
                        Forms\Components\Textarea::make('booking_message_template')
                            ->helperText('Placeholders: {name}, {event_type}, {date}, {location}, {guest_name}, {guests}, {budget}')
                            ->rows(8)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Forms\Components\Toggle::make('is_published')
                    ->default(true)
                    ->helperText('Only one profile can be live on the site. Saving as published unpublishes all others.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('tagline')->limit(40),
                Tables\Columns\IconColumn::make('is_published')->boolean(),
                Tables\Columns\IconColumn::make('booking_enabled')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDjProfiles::route('/'),
            'edit' => Pages\EditDjProfile::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}
