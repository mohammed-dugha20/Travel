<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources;

use App\Filament\Office\Resources\BookingResource\Pages;
use App\Models\Booking;
use App\Models\BookingStatus;
use App\Models\TripInventory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use BackedEnum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static ?string $navigationLabel = 'Bookings';

    protected static ?string $modelLabel = 'Booking';

    protected static ?string $pluralModelLabel = 'Bookings';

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

    protected static ?int $navigationSort = 1;

    /**
     * Scope all queries to the authenticated user's office
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('bookingOffice', function (Builder $query): void {
                $office = auth()->user()->office;
                if ($office) {
                    $query->where('id', $office->id);
                }
            });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Booking Information'))
                    ->schema([
                        Select::make('trip_inventory_id')
                            ->label(__('Trip'))
                            ->relationship(
                                name: 'tripInventory',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn(Builder $query) =>
                                $query->whereHas(
                                    'trip',
                                    fn(Builder $q) =>
                                    $q->where('office_id', auth()->user()->office?->id)
                                )
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn(TripInventory $record) =>
                                $record->trip->title . ' - ' . $record->start_date->format('M d, Y')
                            )
                            ->required()
                            ->disabled(),

                        Select::make('status_id')
                            ->label(__('Status'))
                            ->relationship('status', 'name')
                            ->required()
                            ->disabled(),

                        Group::make([
                            TextInput::make('number_of_seats')
                                ->label(__('Number of Seats'))
                                ->numeric()
                                ->required()
                                ->disabled(),

                            TextInput::make('total_amount')
                                ->label(__('Total Amount'))
                                ->numeric()
                                ->prefix('$')
                                ->required()
                                ->disabled(),
                        ])->columns(2),

                        Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->with(['tripInventory.trip', 'bookingSeats.customer', 'status', 'payments']))
            ->columns([
                TextColumn::make('id')
                    ->label(__('ID'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('tripInventory.trip.title')
                    ->label(__('Trip'))
                    ->sortable()
                    ->searchable()
                    ->limit(30),

                TextColumn::make('tripInventory.start_date')
                    ->label(__('Departure Date'))
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('customer_name')
                    ->label(__('Customer'))
                    ->getStateUsing(function (Booking $record): string {
                        $primaryCustomer = $record->primaryCustomer();
                        if ($primaryCustomer) {
                            return $primaryCustomer->first_name . ' ' . $primaryCustomer->last_name;
                        }
                        return 'N/A';
                    })
                    ->searchable(false),

                TextColumn::make('number_of_seats')
                    ->label(__('Seats'))
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label(__('Amount'))
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('status.name')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Confirmed' => 'success',
                        'Cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label(__('Payment Status'))
                    ->badge()
                    ->getStateUsing(
                        fn(Booking $record): string =>
                        $record->payments()->where('is_paid', true)->exists()
                        ? __('Paid')
                        : __('Unpaid')
                    )
                    ->color(fn(string $state): string => match ($state) {
                        'Paid' => 'success',
                        'Unpaid' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label(__('Booked On'))
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->relationship('status', 'name'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListBookings::route('/'),
            'view' => Pages\ViewBooking::route('/{record}'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}

