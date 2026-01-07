<?php

declare(strict_types=1);

namespace App\Filament\Office\Resources;

use App\Filament\Office\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Forms\Components\Checkbox;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use BackedEnum;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = 'My Payments';

    protected static ?string $modelLabel = 'Payment';

    protected static ?string $pluralModelLabel = 'Payments';

    public static function getNavigationLabel(): string
    {
        return __('My Payments');
    }

    public static function getModelLabel(): string
    {
        return __('Payment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Payments');
    }

    protected static ?int $navigationSort = 3;

    /**
     * Scope all queries to payments where the authenticated user's office is the recipient
     */
    public static function getEloquentQuery(): Builder
    {
        $office = auth()->user()->office;

        return parent::getEloquentQuery()
            ->where(function (Builder $query) use ($office) {
                if ($office) {
                    // Show payments where this office is the recipient
                    // OR payments from bookings made by this office
                    $query->where('recipient_office_id', $office->id)
                        ->orWhereHas('booking', function (Builder $q) use ($office) {
                        $q->where('booking_office_id', $office->id);
                    });
                }
            });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(__('Payment Information'))
                    ->schema([
                        TextInput::make('booking_id')
                            ->label(__('Booking ID'))
                            ->numeric()
                            ->disabled(),

                        TextInput::make('payment_type')
                            ->label(__('Payment Type'))
                            ->formatStateUsing(fn($state) => match ($state) {
                                'booking_office_profit' => __('Booking Office Profit'),
                                'platform_admin_profit' => __('Platform Admin Profit'),
                                'service_office_profit' => __('Service Office Profit'),
                                default => $state,
                            })
                            ->disabled(),

                        Group::make([
                            TextInput::make('amount')
                                ->label(__('Amount'))
                                ->numeric()
                                ->prefix('$')
                                ->disabled(),

                            TextInput::make('payment_method')
                                ->label(__('Payment Method'))
                                ->disabled(),
                        ])->columns(2),

                        Group::make([
                            TextInput::make('recipientOffice.name')
                                ->label(__('Recipient Office'))
                                ->default(__('Platform Admin'))
                                ->disabled(),

                            Checkbox::make('is_paid')
                                ->label(__('Paid'))
                                ->disabled(),
                        ])->columns(2),

                        Textarea::make('notes')
                            ->label('Notes')
                            ->disabled()
                            ->rows(2),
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

                TextColumn::make('payment_type')
                    ->label(__('Type'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'booking_office_profit' => 'success',
                        'platform_admin_profit' => 'warning',
                        'service_office_profit' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'booking_office_profit' => __('Booking Office'),
                        'platform_admin_profit' => __('Platform Admin'),
                        'service_office_profit' => __('Service Office'),
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('booking_id')
                    ->label(__('Booking ID'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('booking.tripInventory.trip.title')
                    ->label(__('Trip'))
                    ->limit(30)
                    ->sortable()
                    ->searchable(),

                TextColumn::make('recipientOffice.name')
                    ->label(__('Recipient'))
                    ->default(__('Platform Admin'))
                    ->badge()
                    ->color('cyan'),

                TextColumn::make('amount')
                    ->label(__('Amount'))
                    ->money('USD')
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('payment_method')
                    ->label(__('Method'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Onsite Cash', 'Commission' => 'success',
                        'Service Fee' => 'info',
                        'Bank Transfer' => 'purple',
                        'Credit Card' => 'warning',
                        default => 'gray',
                    })
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('is_paid')
                    ->label(__('Status'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_type')
                    ->label(__('Payment Type'))
                    ->options([
                        'booking_office_profit' => __('Booking Office Profit'),
                        'platform_admin_profit' => __('Platform Admin Profit'),
                        'service_office_profit' => __('Service Office Profit'),
                    ]),

                Tables\Filters\TernaryFilter::make('is_paid')
                    ->label(__('Payment Status'))
                    ->placeholder(__('All'))
                    ->trueLabel(__('Paid'))
                    ->falseLabel(__('Unpaid')),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->options([
                        'Commission' => __('Commission'),
                        'Service Fee' => __('Service Fee'),
                        'Onsite Cash' => __('Onsite Cash'),
                        'Bank Transfer' => __('Bank Transfer'),
                        'Credit Card' => __('Credit Card'),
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
            'index' => Pages\ListPayments::route('/'),
            'view' => Pages\ViewPayment::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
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
