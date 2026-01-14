<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources;

use App\Filament\Office\Resources\TripResource\Pages;
use App\Models\Trip;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use BackedEnum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $navigationLabel = 'Trips';

    protected static ?string $modelLabel = 'Trip';

    protected static ?string $pluralModelLabel = 'Trips';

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

    protected static ?int $navigationSort = 1;

    /**
     * Scope all queries to the authenticated user's office
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('office_id', auth()->user()->office?->id);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Trip Details'))
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Title'))
                            ->required()
                            ->maxLength(255)
                            ->placeholder(__('e.g., Cairo to Luxor Tour'))
                            ->columnSpanFull(),

                        Select::make('status')
                            ->label(__('Status'))
                            ->options([
                                'draft' => __('Draft'),
                                'active' => __('Active'),
                                'inactive' => __('Inactive'),
                            ])
                            ->default('draft')
                            ->required()
                            ->native(false),

                        Textarea::make('description')
                            ->label(__('Description'))
                            ->rows(4)
                            ->columnSpanFull()
                            ->maxLength(65535)
                            ->placeholder(__('Enter a detailed description of the trip...')),
                    ])
                    ->columns(2),

                Section::make(__('Location & Duration'))
                    ->schema([
                        TextInput::make('destination')
                            ->label(__('Destination'))
                            ->required()
                            ->maxLength(255)
                            ->placeholder(__('e.g., Luxor, Egypt'))
                            ->columnSpan(1),

                        TextInput::make('duration')
                            ->label(__('Duration'))
                            ->required()
                            ->maxLength(255)
                            ->maxLength(255)
                            ->placeholder(__('e.g., 3 days, 5 hours'))
                            ->helperText(__('Enter the trip duration (e.g., "3 days" or "5 hours")'))
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Section::make(__('Trip Inventory'))
                    ->schema([
                        Repeater::make('inventories')
                            ->relationship('inventories')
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

                                TextInput::make('total_seats')
                                    ->label(__('Total Seats'))
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->helperText(__('Total number of seats available for this occurrence.'))
                                    ->live()
                                    ->afterStateUpdated(function (callable $get, callable $set, $state) {
                                        // Auto-set available_seats to total_seats when total_seats changes
                                        if ($state && !$get('available_seats')) {
                                            $set('available_seats', $state);
                                        }
                                    })
                                    ->columnSpan(1),

                                TextInput::make('available_seats')
                                    ->label(__('Available Seats'))
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText(__('Number of seats currently available.'))
                                    ->columnSpan(1),

                                // Prices nested within each inventory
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
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel(__('Add Inventory'))
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state): ?string =>
                                isset($state['start_date']) && isset($state['end_date'])
                                ? date('M d, Y H:i', strtotime($state['start_date'])) . ' - ' . date('M d, Y H:i', strtotime($state['end_date']))
                                : null
                            )
                            ->columnSpanFull(),
                    ])
                    ->description(__('Manage trip schedules, availability, and pricing for different dates.'))
                    ->collapsible()
                    ->collapsed(false),

                Section::make(__('Trip Photos'))
                    ->schema([
                        Repeater::make('photos')
                            ->relationship('photos')
                            ->schema([
                                FileUpload::make('path')
                                    ->label(__('Photo'))
                                    ->image()
                                    ->disk('public')
                                    ->directory('trips/photos')
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->maxSize(5120)
                                    ->required()
                                    ->columnSpanFull(),

                                Toggle::make('is_primary')
                                    ->label(__('Set as Primary Photo'))
                                    ->helperText(__('This photo will be displayed as the main trip image.'))
                                    ->inline(false)
                                    ->columnSpan(1),

                                TextInput::make('sort_order')
                                    ->label(__('Sort Order'))
                                    ->numeric()
                                    ->default(0)
                                    ->helperText(__('Photos will be displayed in ascending order.'))
                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->itemLabel(fn(array $state): ?string => $state['is_primary'] ?? false ? __('⭐ Primary Photo') : null)
                            ->addActionLabel(__('Add Photo'))
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(0),
                    ])
                    ->description(__('Upload and manage photos for this trip. You can set one photo as primary.'))
                    ->collapsible()
                    ->collapsed(fn(?Trip $record) => $record !== null && $record->photos()->count() > 0),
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

                TextColumn::make('title')
                    ->label(__('Title'))
                    ->sortable()
                    ->searchable()
                    ->limit(40),

                TextColumn::make('destination')
                    ->label(__('Destination'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('duration')
                    ->label(__('Duration'))
                    ->suffix(__(' days'))
                    ->sortable(),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('inventories_count')
                    ->label(__('Inventories'))
                    ->counts('inventories')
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
                        'active' => __('Active'),
                        'inactive' => __('Inactive'),
                    ]),
            ])
            ->actions([
                ViewAction::make(),
            ])
            ->bulkActions([
                //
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
            'index' => Pages\ListTrips::route('/'),
            'create' => Pages\CreateTrip::route('/create'),
            'view' => Pages\ViewTrip::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return true;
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

