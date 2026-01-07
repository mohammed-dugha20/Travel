<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Trips;

use App\Filament\PlatformAdmin\Resources\Trips\Pages\CreateTrip;
use App\Filament\PlatformAdmin\Resources\Trips\Pages\EditTrip;
use App\Filament\PlatformAdmin\Resources\Trips\Pages\ListTrips;
use App\Filament\PlatformAdmin\Resources\Trips\Pages\ViewTrip;
use App\Filament\PlatformAdmin\Resources\Trips\Schemas\TripForm;
use App\Filament\PlatformAdmin\Resources\Trips\Tables\TripsTable;
use App\Models\Trip;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function getNavigationLabel(): string
    {
        return __('Trips');
    }

    public static function getModelLabel(): string
    {
        return __('Trip');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Trips');
    }

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    // protected static ?string $navigationGroup = 'Travel Management';

    public static function form(Schema $schema): Schema
    {
        return TripForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripsTable::configure($table);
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
            'index' => ListTrips::route('/'),
            'create' => CreateTrip::route('/create'),
            'view' => ViewTrip::route('/{record}'),
            'edit' => EditTrip::route('/{record}/edit'),
        ];
    }
}

