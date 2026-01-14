<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Bookings\Schemas;

use App\Models\TripInventory;
use App\Models\TripPrice;
use Filament\Forms\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make(__('Booking Details'))
                    ->schema([
                        Select::make('trip_inventory_id')
                            ->label(__('Trip Inventory'))
                            ->relationship('tripInventory', 'id')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function ($state, $set) {
                                // Clear price type and total amount when inventory changes
                                $set('price_type_id', null);
                                $set('total_amount', null);
                            })
                            ->getOptionLabelFromRecordUsing(fn($record) => "{$record->trip->title} - " . $record->start_date->format('M d, Y'))
                            ->helperText(__('Select the trip occurrence to book.'))
                            ->columnSpanFull(),

                        Select::make('price_type_id')
                            ->label(__('Price Type'))
                            ->required()
                            ->reactive()
                            ->dehydrated(false) // Don't save this field to the database
                            ->options(function ($get) {
                                $tripInventoryId = $get('trip_inventory_id');
                                if (!$tripInventoryId) {
                                    return [];
                                }

                                $prices = TripPrice::where('trip_inventory_id', $tripInventoryId)->get();
                                return $prices->mapWithKeys(function ($price) {
                                    return [$price->id => ucfirst($price->type) . ' - $' . number_format((int) $price->price, 2)];
                                });
                            })
                            ->afterStateUpdated(function ($state, $get, $set) {
                                // Calculate total amount when price type changes
                                $numberOfSeats = $get('number_of_seats');
                                if ($state && $numberOfSeats) {
                                    $tripPrice = TripPrice::find($state);
                                    if ($tripPrice) {
                                        $totalAmount = $numberOfSeats * $tripPrice->price;
                                        $set('total_amount', number_format($totalAmount, 2, '.', ''));
                                    }
                                }
                            })
                            ->helperText(function ($get) {
                                $tripInventoryId = $get('trip_inventory_id');
                                if (!$tripInventoryId) {
                                    return __('Please select a trip inventory first.');
                                }
                                $priceCount = TripPrice::where('trip_inventory_id', $tripInventoryId)->count();
                                return $priceCount > 0 ? __('Select a price type from :count available option(s).', ['count' => $priceCount]) : __('No prices available for this trip inventory.');
                            })
                            ->disabled(fn($get) => !$get('trip_inventory_id'))
                            ->columnSpanFull(),

                        Select::make('booking_office_id')
                            ->label(__('Booking Agency'))
                            ->relationship('bookingOffice', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->helperText(__('The agency making the sale.'))
                            ->columnSpan(1),

                        Select::make('booked_by_user_id')
                            ->label(__('Booked By (User)'))
                            ->relationship('bookedByUser', 'name')
                            ->searchable()
                            ->preload()
                            ->helperText(__('The user who created this booking (optional).'))
                            ->columnSpan(1),

                        Select::make('status_id')
                            ->label(__('Status'))
                            ->relationship('status', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make(__('Booking Information'))
                    ->schema([
                        TextInput::make('number_of_seats')
                            ->label(__('Number of Seats'))
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->reactive()
                            ->afterStateUpdated(function ($state, $get, $set) {
                                // Calculate total amount when number of seats changes
                                $priceTypeId = $get('price_type_id');
                                if ($state && $priceTypeId) {
                                    $tripPrice = TripPrice::find($priceTypeId);
                                    if ($tripPrice) {
                                        $totalAmount = $state * $tripPrice->price;
                                        $set('total_amount', number_format($totalAmount, 2, '.', ''));
                                    }
                                }
                            })




                            ->columnSpan(1),

                        TextInput::make('total_amount')
                            ->label(__('Total Amount'))
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->helperText(__('Automatically calculated based on number of seats and price type. You can override if needed.'))
                            ->columnSpan(1),

                        Textarea::make('notes')
                            ->label(__('Notes'))
                            ->rows(3)
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make(__('Payment Information'))
                    ->schema([
                        TextInput::make('transaction_id')
                            ->label(__('Transaction ID'))
                            ->maxLength(255)
                            ->helperText(__('Payment transaction reference number or ID'))
                            ->columnSpan(1),

                        FileUpload::make('payment_proof_path')
                            ->label(__('Payment Proof'))
                            ->disk('public')
                            ->directory('payment-proofs')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('250')
                            ->maxSize(5120) // 5MB
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])
                            ->helperText(__('Upload payment screenshot or proof (max 5MB). Supported formats: JPG, PNG, WEBP'))
                            ->columnSpan(1),

                        DateTimePicker::make('payment_verified_at')
                            ->label(__('Payment Verified At'))
                            ->disabled()
                            ->dehydrated()
                            ->displayFormat('M d, Y H:i')
                            ->helperText(__('Automatically set when admin verifies payment'))
                            ->columnSpan(1),

                        Select::make('payment_verified_by')
                            ->label(__('Payment Verified By'))
                            ->relationship('paymentVerifiedBy', 'name')
                            ->disabled()
                            ->dehydrated()
                            ->helperText(__('Admin who verified the payment'))
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}

