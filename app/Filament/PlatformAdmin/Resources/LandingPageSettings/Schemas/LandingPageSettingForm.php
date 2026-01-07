<?php

namespace App\Filament\PlatformAdmin\Resources\LandingPageSettings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LandingPageSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make(__('Hero Section'))
                    ->schema([
                        TextInput::make('hero_title')
                            ->label(__('Hero Title'))
                            ->required()
                            ->default('Navigate Corporate Travel Like a Captain.')
                            ->columnSpanFull(),
                        Textarea::make('hero_subtitle')
                            ->label(__('Hero Subtitle'))
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('hero_cta_text')
                            ->label(__('CTA Button Text'))
                            ->required()
                            ->default('Start Free Trial'),
                        TextInput::make('hero_cta_url')
                            ->label(__('CTA Button URL'))
                            ->url()
                            ->placeholder('https://...'),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make(__('Features'))
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('features')
                            ->schema([
                                TextInput::make('title')->label(__('Title'))->required(),
                                Textarea::make('description')->label(__('Description'))->rows(2)->required(),
                                // For icon, we'll keep it simple as text name of heroicon or svg path for now, 
                                // or a simple text input.
                                TextInput::make('icon')->label(__('Icon (SVG or Heroicon Name)'))
                                    ->helperText(__('e.g. heroicon-o-check-circle')),
                            ])
                            ->columns(3)
                            ->columnSpanFull(),
                    ]),

                \Filament\Schemas\Components\Section::make(__('Stats'))
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('stats')
                            ->schema([
                                TextInput::make('value')->label(__('Value (e.g. 500+)'))->required(),
                                TextInput::make('label')->label(__('Label (e.g. Agencies Onboarded)'))->required(),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
