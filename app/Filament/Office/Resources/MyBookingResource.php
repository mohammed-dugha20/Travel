<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources;

use App\Filament\Office\Resources\MyBookingResource\Pages;
use App\Models\Booking;
use App\Models\TripInventory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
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

class MyBookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'My Bookings';

    protected static ?string $modelLabel = 'My Booking';

    protected static ?string $pluralModelLabel = 'My Bookings';

    public static function getNavigationLabel(): string
    {
        return __('My Bookings');
    }

    public static function getModelLabel(): string
    {
        return __('My Booking');
    }

    public static function getPluralModelLabel(): string
    {
        return __('My Bookings');
    }

    protected static ?int $navigationSort = 2;

    /**
     * Scope all queries to bookings created by the authenticated user
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('booked_by_user_id', auth()->id());

    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Booking Information'))
                    ->schema([
                        TextInput::make('trip_inventory_id')
                            ->label(__('Trip'))
                            ->formatStateUsing(function ($state, $record) {
                                if (!$record || !$record->tripInventory || !$record->tripInventory->trip) {
                                    return 'N/A';
                                }
                                return $record->tripInventory->trip->title . ' - ' . $record->tripInventory->start_date->format('M d, Y');
                            })
                            ->disabled(),

                        TextInput::make('status_name')
                            ->label(__('Status'))
                            ->formatStateUsing(fn($state, $record) => $record?->status?->name ?? 'N/A')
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

                        Group::make([
                            TextInput::make('created_at')
                                ->label(__('Booked On'))
                                ->disabled()
                                ->formatStateUsing(fn($state, $record) => $record?->created_at?->format('M d, Y H:i') ?? 'N/A'),

                            TextInput::make('booked_by_name')
                                ->label(__('Booked By'))
                                ->formatStateUsing(fn($state, $record) => $record?->bookedByUser?->name ?? 'N/A')
                                ->disabled(),
                        ])->columns(2),

                        Textarea::make('notes')
                            ->label(__('Notes'))
                            ->rows(3)
                            ->columnSpanFull()
                            ->disabled(),
                    ])
                    ->columns(2),

                Section::make(__('Trip Details'))
                    ->schema([
                        TextInput::make('trip_title')
                            ->label(__('Trip Title'))
                            ->formatStateUsing(fn($state, $record) => $record?->tripInventory?->trip?->title ?? 'N/A')
                            ->disabled(),

                        Group::make([
                            TextInput::make('tripInventory.start_date')
                                ->label(__('Departure Date'))
                                ->disabled()
                                ->formatStateUsing(fn($state, $record) => $record?->tripInventory?->start_date?->format('M d, Y') ?? 'N/A'),

                            TextInput::make('tripInventory.end_date')
                                ->label(__('Return Date'))
                                ->disabled()
                                ->formatStateUsing(fn($state, $record) => $record?->tripInventory?->end_date?->format('M d, Y') ?? 'N/A'),
                        ])->columns(2),

                        Group::make([
                            TextInput::make('price_per_person')
                                ->label(__('Price Per Person'))
                                ->disabled()
                                ->prefix('$')
                                ->formatStateUsing(function ($state, $record) {
                                    if (!$record || !$record->tripInventory || !$record->tripInventory->prices) {
                                        return '0.00';
                                    }
                                    // Get the first price (you may need to filter by type if there are multiple price types)
                                    $price = $record->tripInventory->prices->first();
                                    return $price ? number_format((float) $price->price, 2) : '0.00';
                                }),

                            TextInput::make('available_seats')
                                ->label(__('Available Seats'))
                                ->formatStateUsing(fn($state, $record) => $record?->tripInventory?->available_seats ?? 'N/A')
                                ->disabled(),
                        ])->columns(2),

                        Textarea::make('trip_description')
                            ->label(__('Trip Description'))
                            ->formatStateUsing(fn($state, $record) => $record?->tripInventory?->trip?->description ?? 'No description')
                            ->rows(3)
                            ->columnSpanFull()
                            ->disabled(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make(__('Payment Information'))
                    ->schema([
                        TextInput::make('transaction_id')
                            ->label(__('Transaction ID'))
                            ->disabled()
                            ->columnSpanFull(),

                        Group::make([
                            TextInput::make('payment_verified_at')
                                ->label(__('Payment Verified At'))
                                ->disabled()
                                ->formatStateUsing(fn($state, $record) => $record?->payment_verified_at?->format('M d, Y H:i') ?? __('Not Verified')),

                            TextInput::make('paymentVerifiedBy.name')
                                ->label(__('Verified By'))
                                ->disabled()
                                ->formatStateUsing(fn($state) => $state ?: __('N/A')),
                        ])->columns(2),

                        TextInput::make('payment_proof_path')
                            ->label(__('Payment Proof'))
                            ->disabled()
                            ->formatStateUsing(fn($state) => $state ? __('Uploaded') : __('No proof uploaded'))
                            ->helperText(fn($state) => $state ? __('Payment screenshot/proof has been uploaded') : null),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make(__('Customer Information'))
                    ->schema([
                        Textarea::make('passengers_info')
                            ->label(__('Passengers'))
                            ->formatStateUsing(function ($record) {
                                if (!$record || !$record->bookingSeats) {
                                    return __('No customers found');
                                }

                                $customers = $record->bookingSeats()
                                    ->with('customer')
                                    ->get()
                                    ->map(function ($bookingSeat, $index) {
                                        $customer = $bookingSeat->customer;
                                        if (!$customer) {
                                            return null;
                                        }

                                        $info = ($index + 1) . '. ' . $customer->first_name . ' ' . $customer->last_name;

                                        $details = [];
                                        if ($customer->email) {
                                            $details[] = 'Email: ' . $customer->email;
                                        }
                                        if ($customer->phone) {
                                            $details[] = 'Phone: ' . $customer->phone;
                                        }
                                        if ($customer->passport_number) {
                                            $details[] = 'Passport: ' . $customer->passport_number;
                                        }

                                        if (!empty($details)) {
                                            $info .= ' (' . implode(', ', $details) . ')';
                                        }

                                        return $info;
                                    })
                                    ->filter()
                                    ->join("\n");

                                return $customers ?: __('No customers found');
                            })
                            ->rows(5)
                            ->disabled()
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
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
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading(__('No bookings yet'))
            ->emptyStateDescription(__('You haven\'t created any bookings yet.'));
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
            'index' => Pages\ListMyBookings::route('/'),
            'view' => Pages\ViewMyBooking::route('/{record}'),
        ];
    }
}
