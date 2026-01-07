<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\TripInventories;

use App\Filament\PlatformAdmin\Resources\TripInventories\Pages\CreateTripInventory;
use App\Filament\PlatformAdmin\Resources\TripInventories\Pages\EditTripInventory;
use App\Filament\PlatformAdmin\Resources\TripInventories\Pages\ListTripInventories;
use App\Filament\PlatformAdmin\Resources\TripInventories\Pages\ViewTripInventory;
use App\Filament\PlatformAdmin\Resources\TripInventories\Schemas\TripInventoryForm;
use App\Filament\PlatformAdmin\Resources\TripInventories\Tables\TripInventoriesTable;
use App\Models\TripInventory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TripInventoryResource extends Resource
{
    protected static ?string $model = TripInventory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function getNavigationLabel(): string
    {
        return __('Trip Inventories');
    }

    public static function getModelLabel(): string
    {
        return __('Trip Inventory');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Trip Inventories');
    }

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'id';

    //protected static ?string $navigationGroup = 'Travel Management';

    public static function form(Schema $schema): Schema
    {
        return TripInventoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripInventoriesTable::configure($table);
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
            'index' => ListTripInventories::route('/'),
            'create' => CreateTripInventory::route('/create'),
            'view' => ViewTripInventory::route('/{record}'),
            'edit' => EditTripInventory::route('/{record}/edit'),
        ];
    }
}

