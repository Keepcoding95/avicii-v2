<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\ScopesToSiteProfile;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use App\Support\SiteProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    use ScopesToSiteProfile;

    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationLabel = 'Testimonials';

    protected static ?string $navigationGroup = 'Site content';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('dj_profile_id')
                    ->default(fn () => SiteProfile::id())
                    ->required(),
                Forms\Components\Textarea::make('quote')->required()->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('author')->required()->maxLength(255),
                Forms\Components\TextInput::make('role')->maxLength(255),
                Forms\Components\FileUpload::make('avatar_path')
                    ->label('Photo')
                    ->image()
                    ->directory('images/testimonials')
                    ->visibility('public')
                    ->helperText('Optional. Leave empty for an auto-generated portrait.')
                    ->maxSize(2048),
                Forms\Components\TextInput::make('sort_order')->numeric()->default(0)->required(),
                Forms\Components\Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quote')->limit(50),
                Tables\Columns\TextColumn::make('author'),
                Tables\Columns\TextColumn::make('role'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
