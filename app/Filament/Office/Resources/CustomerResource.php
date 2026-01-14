<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources;

use App\Filament\Office\Resources\CustomerResource\Pages;
use App\Models\Customer;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use BackedEnum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Customers';

    protected static ?string $modelLabel = 'Customer';

    protected static ?string $pluralModelLabel = 'Customers';

    public static function getNavigationLabel(): string
    {
        return __('Customers');
    }

    public static function getModelLabel(): string
    {
        return __('Customer');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Customers');
    }

    protected static ?int $navigationSort = 2;

    /**
     * Scope all queries to customers from the authenticated user's office bookings
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('bookingSeats.booking.bookingOffice', function (Builder $query): void {
                $office = auth()->user()->office;
                if ($office) {
                    $query->where('id', $office->id);
                }
            })
            ->withCount('bookingSeats');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Customer Information'))
                    ->schema([
                        Group::make([
                            TextInput::make('first_name')
                                ->label(__('First Name'))
                                ->required()
                                ->maxLength(255),

                            TextInput::make('last_name')
                                ->label(__('Last Name'))
                                ->required()
                                ->maxLength(255),
                        ])->columns(2),

                        Group::make([
                            TextInput::make('phone_number')
                                ->label(__('Phone Number'))
                                ->tel()
                                ->required()
                                ->maxLength(255),

                            TextInput::make('email')
                                ->label(__('Email'))
                                ->email()
                                ->maxLength(255),
                        ])->columns(2),

                        Group::make([
                            TextInput::make('national_id')
                                ->label(__('National ID'))
                                ->maxLength(255),

                            TextInput::make('passport_number')
                                ->label(__('Passport Number'))
                                ->maxLength(255),
                        ])->columns(2),
                    ])
                    ->columns(1),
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

                TextColumn::make('first_name')
                    ->label(__('First Name'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('last_name')
                    ->label(__('Last Name'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('phone_number')
                    ->label(__('Phone'))
                    ->searchable()
                    ->copyable(),

                TextColumn::make('email')
                    ->label(__('Email'))
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('national_id')
                    ->label(__('National ID'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('passport_number')
                    ->label(__('Passport'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('booking_seats_count')
                    ->label(__('Bookings'))
                    ->counts('bookingSeats')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Registered'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'view' => Pages\ViewCustomer::route('/{record}'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}

