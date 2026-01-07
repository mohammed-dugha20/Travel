<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources;

use App\Filament\Office\Resources\TripInventoryResource\Pages;
use App\Models\TripInventory;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use BackedEnum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TripInventoryResource extends Resource
{
    protected static ?string $model = TripInventory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Trip Inventories';

    protected static ?string $modelLabel = 'Trip Inventory';

    protected static ?string $pluralModelLabel = 'Trip Inventories';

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

    protected static ?int $navigationSort = 2;

    /**
     * Scope all queries to the authenticated user's office
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('trip', function (Builder $query): void {
                $office = auth()->user()->office;
                if ($office) {
                    $query->where('office_id', $office->id);
                }
            });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Trip Information'))
                    ->schema([
                        Select::make('trip_id')
                            ->label(__('Trip'))
                            ->relationship(
                                name: 'trip',
                                titleAttribute: 'title',
                                modifyQueryUsing: fn(Builder $query) =>
                                $query->where('office_id', auth()->user()->office?->id)
                            )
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
                                ? __(ucfirst($state['type'])) . ': $' . number_format((float) $state['price'], 2)
                                : null
                            )
                            ->columnSpanFull(),
                    ])
                    ->description(__('Define prices for different passenger types.')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('ID'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('trip.title')
                    ->label(__('Trip'))
                    ->sortable()
                    ->searchable()
                    ->limit(30),

                TextColumn::make('start_date')
                    ->label(__('Start Date'))
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label(__('End Date'))
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                TextColumn::make('total_seats')
                    ->label(__('Total Seats'))
                    ->sortable(),

                TextColumn::make('available_seats')
                    ->label(__('Available'))
                    ->sortable()
                    ->color(fn(int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state < 10 => 'warning',
                        default => 'success',
                    }),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        'canceled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('bookings_count')
                    ->label(__('Bookings'))
                    ->counts('bookings')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Created'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => __('Draft'),
                        'published' => __('Published'),
                        'canceled' => __('Canceled'),
                    ]),
                Tables\Filters\SelectFilter::make('trip')
                    ->relationship('trip', 'title'),
            ])
            ->actions([
                ViewAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('start_date', 'desc');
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
            'index' => Pages\ListTripInventories::route('/'),
            'create' => Pages\CreateTripInventory::route('/create'),
            'view' => Pages\ViewTripInventory::route('/{record}'),
        ];
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}

