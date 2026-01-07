<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Offices;

use App\Filament\PlatformAdmin\Resources\Offices\Pages\CreateOffice;
use App\Filament\PlatformAdmin\Resources\Offices\Pages\EditOffice;
use App\Filament\PlatformAdmin\Resources\Offices\Pages\ListOffices;
use App\Filament\PlatformAdmin\Resources\Offices\Schemas\OfficeForm;
use App\Filament\PlatformAdmin\Resources\Offices\Tables\OfficesTable;
use App\Models\Office;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OfficeResource extends Resource
{
    protected static ?string $model = Office::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function getNavigationLabel(): string
    {
        return __('Offices');
    }

    public static function getModelLabel(): string
    {
        return __('Office');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Offices');
    }

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    //protected static ?string $navigationGroup = 'Travel Management';

    public static function form(Schema $schema): Schema
    {
        return OfficeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OfficesTable::configure($table);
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
            'index' => ListOffices::route('/'),
            'create' => CreateOffice::route('/create'),
            'edit' => EditOffice::route('/{record}/edit'),
        ];
    }
}






