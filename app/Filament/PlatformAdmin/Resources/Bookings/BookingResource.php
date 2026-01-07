<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Bookings;

use App\Filament\PlatformAdmin\Resources\Bookings\Pages\CreateBooking;
use App\Filament\PlatformAdmin\Resources\Bookings\Pages\EditBooking;
use App\Filament\PlatformAdmin\Resources\Bookings\Pages\ListBookings;
use App\Filament\PlatformAdmin\Resources\Bookings\Schemas\BookingForm;
use App\Filament\PlatformAdmin\Resources\Bookings\Tables\BookingsTable;
use App\Models\Booking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function getNavigationLabel(): string
    {
        return __('Bookings');
    }

    public static function getModelLabel(): string
    {
        return __('Booking');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Bookings');
    }

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'id';

    // protected static UnitEnum|string|null $navigationGroup = 'Booking Management';

    public static function form(Schema $schema): Schema
    {
        return BookingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingsTable::configure($table);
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
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'edit' => EditBooking::route('/{record}/edit'),
        ];
    }
}






