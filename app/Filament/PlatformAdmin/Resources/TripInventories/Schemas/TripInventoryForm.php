<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\TripInventories\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TripInventoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Trip Information'))
                    ->schema([
                        Select::make('trip_id')
                            ->label(__('Trip'))
                            ->relationship('trip', 'title')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->helperText(__('The trip product this inventory belongs to.'))
                            ->columnSpanFull(),
                    ]),

                Section::make(__('Schedule'))
                    ->schema([
                        DateTimePicker::make('start_date')
                            ->label(__('Start Date & Time'))
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d H:i')
                            ->seconds(false)
                            ->columnSpan(1),

                        DateTimePicker::make('end_date')
                            ->label(__('End Date & Time'))
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d H:i')
                            ->seconds(false)
                            ->after('start_date')
                            ->columnSpan(1),

                        Select::make('status')
                            ->label(__('Status'))
                            ->options([
                                'draft' => __('Draft'),
                                'published' => __('Published'),
                                'canceled' => __('Canceled'),
                            ])
                            ->default('draft')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make(__('Seat Management'))
                    ->schema([
                        TextInput::make('total_seats')
                            ->label(__('Total Seats'))
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->helperText(__('Total number of seats available for this occurrence.'))
                            ->columnSpan(1),

                        TextInput::make('available_seats')
                            ->label(__('Available Seats'))
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->helperText(__('Number of seats currently available.'))
                            ->columnSpan(1),


                    ])
                    ->columns(2),

                Section::make(__('Trip Prices'))
                    ->schema([
                        Repeater::make('prices')
                            ->relationship('prices')
                            ->schema([
                                Select::make('type')
                                    ->label(__('Price Type'))
                                    ->options([
                                        'adult' => __('Adult'),
                                        'child' => __('Child'),
                                        'infant' => __('Infant'),
                                        'senior' => __('Senior'),
                                    ])
                                    ->required()
                                    ->distinct()
                                    ->columnSpan(1),

                                TextInput::make('price')
                                    ->label(__('Price'))
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->prefix('$')
                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel(__('Add Price Type'))
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state): ?string =>
                                isset($state['type']) && isset($state['price'])
                                ? ucfirst($state['type']) . ': $' . number_format((float) $state['price'], 2)
                                : null
                            )
                            ->columnSpanFull(),
                    ])
                    ->description(__('Define prices for different passenger types.')),
            ]);
    }
}

