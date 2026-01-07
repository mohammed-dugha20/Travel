<?php

declare(strict_types=1);

namespace App\Filament\PlatformAdmin\Resources\Trips\Schemas;

use App\Models\Trip;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TripForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Trip Details'))
                    ->schema([
                        Select::make('office_id')
                            ->label(__('Travel Agency'))
                            ->relationship('office', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->helperText(__('The agency offering this trip.'))
                            ->columnSpan(1),

                        Select::make('status')
                            ->label(__('Status'))
                            ->options([
                                'draft' => __('Draft'),
                                'active' => __('Active'),
                                'inactive' => __('Inactive'),
                            ])
                            ->default('draft')
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('title')
                            ->label(__('Trip Title'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label(__('Description'))
                            ->rows(4)
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make(__('Location & Duration'))
                    ->schema([
                        TextInput::make('destination')
                            ->label(__('Destination'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1),

                        TextInput::make('duration')
                            ->label(__('Duration'))
                            ->helperText(__('e.g., "3 Days / 2 Nights"'))
                            ->maxLength(255)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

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
}

