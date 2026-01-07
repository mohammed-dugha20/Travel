<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Payments\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make(__('Payment Details'))
                    ->schema([
                        Select::make('booking_id')
                            ->label(__('Booking'))
                            ->relationship('booking', 'id')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn($record) => __("Booking #:id - :title", ['id' => $record->id, 'title' => $record->tripInventory->trip->title]))
                            ->helperText(__('The booking this payment is for.'))
                            ->columnSpan(1),

                        Select::make('payment_type')
                            ->label(__('Payment Type'))
                            ->required()
                            ->options([
                                'booking_office_profit' => __('Booking Office Profit'),
                                'platform_admin_profit' => __('Platform Admin Profit'),
                                'service_office_profit' => __('Service Office Profit'),
                            ])
                            ->helperText(__('Type of payment invoice.'))
                            ->columnSpan(1),

                        Select::make('recipient_office_id')
                            ->label(__('Recipient Office'))
                            ->relationship('recipientOffice', 'name')
                            ->searchable()
                            ->preload()
                            ->helperText(__('Office that receives this payment. Leave empty for Platform Admin.'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make(__('Transaction Information'))
                    ->schema([
                        TextInput::make('amount')
                            ->label(__('Amount'))
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->columnSpan(1),

                        TextInput::make('payment_method')
                            ->label(__('Payment Method'))
                            ->required()
                            ->maxLength(255)
                            ->helperText(__('e.g., Onsite Cash, Wallet Transfer, Card'))
                            ->columnSpan(1),

                        TextInput::make('transaction_id')
                            ->label(__('Transaction ID'))
                            ->maxLength(255)
                            ->helperText(__('External transaction ID for wallet/card payments.'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                \Filament\Schemas\Components\Section::make(__('Payment Status'))
                    ->schema([
                        Toggle::make('is_paid')
                            ->label(__('Paid'))
                            ->helperText(__('Mark this payment as paid or unpaid.'))
                            ->default(false)
                            ->reactive()
                            ->columnSpan(1),

                        DateTimePicker::make('paid_at')
                            ->label(__('Paid At'))
                            ->helperText(__('Date and time when payment was marked as paid.'))
                            ->columnSpan(1),

                        Textarea::make('notes')
                            ->label(__('Notes'))
                            ->helperText(__('Additional information about this payment.'))
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}






