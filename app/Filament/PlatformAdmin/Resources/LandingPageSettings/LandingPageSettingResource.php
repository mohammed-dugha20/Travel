<?php

namespace App\Filament\PlatformAdmin\Resources\LandingPageSettings;

use App\Filament\PlatformAdmin\Resources\LandingPageSettings\Pages\CreateLandingPageSetting;
use App\Filament\PlatformAdmin\Resources\LandingPageSettings\Pages\EditLandingPageSetting;
use App\Filament\PlatformAdmin\Resources\LandingPageSettings\Pages\ListLandingPageSettings;
use App\Filament\PlatformAdmin\Resources\LandingPageSettings\Schemas\LandingPageSettingForm;
use App\Filament\PlatformAdmin\Resources\LandingPageSettings\Tables\LandingPageSettingsTable;
use App\Models\LandingPageSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LandingPageSettingResource extends Resource
{
    protected static ?string $model = LandingPageSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function getNavigationLabel(): string
    {
        return __('Landing Page Settings');
    }

    public static function getModelLabel(): string
    {
        return __('Landing Page Setting');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Landing Page Settings');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('System & Users');
    }

    protected static ?string $recordTitleAttribute = 'hero_title';

    public static function form(Schema $schema): Schema
    {
        return LandingPageSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LandingPageSettingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLandingPageSettings::route('/'),
            'create' => CreateLandingPageSetting::route('/create'),
            'edit' => EditLandingPageSetting::route('/{record}/edit'),
        ];
    }
}
