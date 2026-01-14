<?php

declare(strict_types=1);

namespace App\Filament\Office\Pages;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\BookingStatus;
use App\Models\Customer;
use App\Models\SeatQuality;
use App\Models\TripInventory;
use App\Models\TripPrice;
use App\Models\Payment;

use BackedEnum;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Illuminate\Support\Facades\DB;
class OnsiteBooking extends Page implements HasForms
{
    use InteractsWithForms;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-plus-circle';

    protected string $view = 'filament.office.pages.onsite-booking';

    protected static ?string $navigationLabel = 'New Onsite Booking';

    protected static ?string $title = 'Create Onsite Booking';

    public static function getNavigationLabel(): string
    {
        return __('New Onsite Booking');
    }

    public function getTitle(): string
    {
        return __('Create Onsite Booking');
    }

    protected static ?int $navigationSort = 0;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    /**
     * Calculate price for a single passenger based on type and seat quality
     */
    private function calculatePassengerPrice(int|string|null $inventoryId, string $passengerType, string $seatQualityName): float
    {
        if (!$inventoryId) {
            return 0;
        }

        $inventoryId = (int) $inventoryId;

        // Get base price from TripPrice
        $tripPrice = TripPrice::where('trip_inventory_id', $inventoryId)
            ->where('type', $passengerType)
            ->first();

        // Get seat quality multiplier
        $seatQuality = SeatQuality::where('name', $seatQualityName)
            ->where('is_active', true)
            ->first();

        if ($tripPrice && $seatQuality) {
            $basePrice = $tripPrice->price;
            $multiplier = $seatQuality->percentage_multiplier / 100;
            return $basePrice * $multiplier;
        }

        return 0;
    }

    /**
     * Calculate total amount with detailed passenger breakdown
     */
    private function calculateTotalWithDetails(int|string|null $inventoryId, array $passengers): array
    {
        if (!$inventoryId) {
            return [
                'total' => 0,
                'details' => [],
            ];
        }

        $inventoryId = (int) $inventoryId;
        $totalAmount = 0;
        $passengerDetails = [];

        foreach ($passengers as $passenger) {
            $passengerType = $passenger['passenger_type'] ?? null;
            $seatQualityName = $passenger['seat_quality'] ?? 'standard';

            if (!$passengerType) {
                continue;
            }

            // Get base price from TripPrice
            $tripPrice = TripPrice::where('trip_inventory_id', $inventoryId)
                ->where('type', $passengerType)
                ->first();

            // Get seat quality multiplier
            $seatQuality = SeatQuality::where('name', $seatQualityName)
                ->where('is_active', true)
                ->first();

            if ($tripPrice && $seatQuality) {
                $basePrice = $tripPrice->price;
                $multiplier = $seatQuality->percentage_multiplier / 100;
                $finalPrice = $basePrice * $multiplier;
                $totalAmount += $finalPrice;

                $passengerDetails[] = [
                    'name' => ($passenger['first_name'] ?? '') . ' ' . ($passenger['last_name'] ?? ''),
                    'passenger_type' => ucfirst($passengerType),
                    'seat_quality' => $seatQuality->display_name,
                    'base_price' => $basePrice,
                    'multiplier' => $seatQuality->percentage_multiplier,
                    'final_price' => $finalPrice,
                ];
            }
        }

        return [
            'total' => $totalAmount,
            'details' => $passengerDetails,
        ];
    }

    protected function recalculateTotal(callable $get, callable $set): void
    {
        $inventoryId = $get('trip_inventory_id');
        $passengers = $get('passengers') ?? [];

        if (!$inventoryId || empty($passengers)) {
            $set('total_amount', null);
            return;
        }

        $result = $this->calculateTotalWithDetails($inventoryId, $passengers);
        $set('total_amount', $result['total'] > 0 ? $result['total'] : null);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make(__('Trip Selection'))
                        ->schema([
                            Select::make('trip_inventory_id')
                                ->label(__('Select Trip'))
                                ->options(function (): array {
                                    return TripInventory::query()
                                        ->whereHas('trip', function ($query) {
                                            $query->where('office_id', auth()->user()->office?->id);
                                        })
                                        ->where('status', 'published')
                                        ->where('available_seats', '>', 0)
                                        ->with('trip')
                                        ->get()
                                        ->mapWithKeys(function (TripInventory $inventory) {
                                            return [
                                                $inventory->id => sprintf(
                                                    '%s - %s (Available: %d seats)',
                                                    $inventory->trip->title,
                                                    $inventory->start_date->format('M d, Y'),
                                                    $inventory->available_seats
                                                )
                                            ];
                                        })
                                        ->toArray();
                                })
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (callable $get, callable $set, ?string $state): void {
                                    // Reset dependent fields
                                    $set('number_of_seats', null);
                                    $set('total_amount', null);
                                    // Recalculate total if passengers exist
                                    $this->recalculateTotal($get, $set);
                                })
                                ->searchable(),

                            TextInput::make('number_of_seats')
                                ->label(__('Number of Seats'))
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->live(debounce: 500)
                                ->rules([
                                    function (callable $get) {
                                        return function (string $attribute, $value, $fail) use ($get) {
                                            $inventoryId = $get('trip_inventory_id');
                                            if ($inventoryId) {
                                                $inventory = TripInventory::find($inventoryId);
                                                if ($inventory && $value > $inventory->available_seats) {
                                                    $fail(__('Only :count seats are available.', ['count' => $inventory->available_seats]));
                                                }

                                            }
                                        };
                                    }
                                ]),

                            Placeholder::make('total_amount_display')
                                ->label(__('Total Amount'))
                                ->content(function (callable $get): string {
                                    $inventoryId = $get('trip_inventory_id');
                                    $passengers = $get('passengers') ?? [];

                                    if (!$inventoryId || empty($passengers)) {
                                        return 'N/A';
                                    }

                                    $result = $this->calculateTotalWithDetails($inventoryId, $passengers);
                                    return $result['total'] > 0 ? '$' . number_format($result['total'], 2) : 'N/A';
                                }),

                            // Hidden field to store calculated total
                            TextInput::make('total_amount')
                                ->hidden()
                                ->dehydrated(),
                        ])
                        ->columns(2),

                    Wizard\Step::make(__('Passenger Details'))
                        ->schema([
                            Placeholder::make('step2_total_breakdown')
                                ->label(__('Price Breakdown'))
                                ->content(function (callable $get): \Illuminate\Contracts\Support\Htmlable {
                                    $inventoryId = $get('trip_inventory_id');
                                    $passengers = $get('passengers') ?? [];

                                    if (!$inventoryId || empty($passengers)) {
                                        return new \Illuminate\Support\HtmlString('<div class="rounded-lg bg-gray-50 p-4"><p class="text-sm text-gray-500">' . __('Add passenger details to see price breakdown') . '</p></div>');
                                    }

                                    $result = $this->calculateTotalWithDetails($inventoryId, $passengers);
                                    $passengerDetails = $result['details'];
                                    $total = $result['total'];

                                    $breakdown = '<div class="rounded-lg bg-gray-50 p-4 space-y-3">';

                                    if (!empty($passengerDetails)) {
                                        $breakdown .= '<div class="space-y-2">';
                                        foreach ($passengerDetails as $index => $detail) {
                                            $breakdown .= '<div class="flex justify-between items-center text-sm border-b border-gray-200 pb-2">';
                                            $breakdown .= '<span class="font-medium">' . ($index + 1) . '. ' . htmlspecialchars($detail['name'] ?: __('Passenger') . ' ' . ($index + 1)) . '</span>';
                                            $breakdown .= '<span class="text-gray-600">';
                                            $breakdown .= htmlspecialchars($detail['passenger_type'] . ' + ' . $detail['seat_quality']);
                                            $breakdown .= ' <span class="font-semibold text-gray-900">$' . number_format((float) $detail['final_price'], 2) . '</span>';
                                            $breakdown .= '</span>';
                                            $breakdown .= '</div>';
                                        }
                                        $breakdown .= '</div>';
                                    }

                                    $breakdown .= '<div class="flex justify-between items-center pt-2 border-t-2 border-gray-300">';
                                    $breakdown .= '<span class="text-lg font-bold text-gray-900">' . __('Total Amount') . ':</span>';
                                    $breakdown .= '<span class="text-xl font-bold text-primary-600">$' . number_format($total, 2) . '</span>';
                                    $breakdown .= '</div>';

                                    $breakdown .= '</div>';

                                    return new \Illuminate\Support\HtmlString($breakdown);
                                })
                                ->columnSpanFull(),

                            Repeater::make('passengers')
                                ->label(__('Passenger Information'))
                                ->schema([
                                    TextInput::make('first_name')
                                        ->label(__('First Name'))
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('last_name')
                                        ->label(__('Last Name'))
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('phone_number')
                                        ->label(__('Phone Number'))
                                        ->tel()
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('national_id')
                                        ->label(__('National ID'))
                                        ->maxLength(255)
                                        ->helperText(__('National identification number')),

                                    TextInput::make('passport_number')
                                        ->label(__('Passport Number'))
                                        ->maxLength(255)
                                        ->helperText(__('Passport number (if applicable)')),

                                    Select::make('passenger_type')
                                        ->label(__('Passenger Type'))
                                        ->options(function (callable $get): array {
                                            $inventoryId = $get('../../trip_inventory_id');
                                            if (!$inventoryId) {
                                                return [];
                                            }

                                            return TripPrice::where('trip_inventory_id', $inventoryId)
                                                ->pluck('type', 'type')
                                                ->map(fn($type) => __(ucfirst($type)))
                                                ->toArray();
                                        })
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(function (callable $get, callable $set): void {
                                            $this->recalculateTotal($get, $set);
                                        })
                                        ->helperText(__('Select the passenger category (Adult, Child, etc.)'))
                                        ->rules([
                                            function (callable $get) {
                                                return function (string $attribute, $value, $fail) use ($get) {
                                                    $inventoryId = $get('../../trip_inventory_id');
                                                    if ($inventoryId) {
                                                        $exists = TripPrice::where('trip_inventory_id', $inventoryId)
                                                            ->where('type', $value)
                                                            ->exists();
                                                        if (!$exists) {
                                                            $fail(__('The selected passenger type is not available for this trip.'));
                                                        }
                                                    }
                                                };
                                            }
                                        ]),

                                    Select::make('seat_quality')
                                        ->label(__('Seat Quality'))
                                        ->options(function (): array {
                                            return SeatQuality::active()
                                                ->ordered()
                                                ->pluck('display_name', 'name')
                                                ->toArray();
                                        })
                                        ->default('standard')
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(function (callable $get, callable $set): void {
                                            $this->recalculateTotal($get, $set);
                                        })
                                        ->helperText(__('Select the seat quality (affects final price)'))
                                        ->rules([
                                            function () {
                                                return function (string $attribute, $value, $fail) {
                                                    $exists = SeatQuality::where('name', $value)
                                                        ->where('is_active', true)
                                                        ->exists();
                                                    if (!$exists) {
                                                        $fail(__('The selected seat quality is not available.'));
                                                    }
                                                };
                                            }
                                        ]),
                                ])
                                ->columns(2)
                                ->defaultItems(1)
                                ->minItems(function (callable $get): int {
                                    return (int) ($get('number_of_seats') ?? 1);
                                })
                                ->maxItems(function (callable $get): int {
                                    return (int) ($get('number_of_seats') ?? 1);
                                })
                                ->reorderable(false)
                                ->collapsible()
                                ->live()
                                ->afterStateUpdated(function (callable $get, callable $set): void {
                                    $this->recalculateTotal($get, $set);
                                })
                                ->itemLabel(
                                    fn(array $state): ?string =>
                                    isset($state['first_name']) && isset($state['last_name'])
                                    ? "{$state['first_name']} {$state['last_name']}"
                                    : null
                                )
                                ->required(),
                        ]),

                    Wizard\Step::make(__('Confirmation & Payment'))
                        ->schema([
                            Placeholder::make('booking_summary')
                                ->label(__('Booking Summary'))
                                ->content(function (callable $get): \Illuminate\Contracts\Support\Htmlable {
                                    $inventoryId = $get('trip_inventory_id');
                                    $numberOfSeats = $get('number_of_seats');
                                    $passengers = $get('passengers') ?? [];

                                    if (!$inventoryId) {
                                        return new \Illuminate\Support\HtmlString('<p>' . __('No trip selected') . '</p>');
                                    }

                                    $inventory = TripInventory::with('trip')->find($inventoryId);

                                    if (!$inventory) {
                                        return new \Illuminate\Support\HtmlString('<p>' . __('Trip inventory not found') . '</p>');
                                    }

                                    // Calculate total and get passenger details
                                    $result = $this->calculateTotalWithDetails($inventoryId, $passengers);
                                    $calculatedTotal = $result['total'];
                                    $passengerDetails = $result['details'];

                                    $summary = '<div class="space-y-2">';
                                    $summary .= '<p><strong>' . __('Trip') . ':</strong> ' . htmlspecialchars($inventory->trip->title) . '</p>';
                                    $summary .= '<p><strong>' . __('Departure') . ':</strong> ' . htmlspecialchars($inventory->start_date->format('M d, Y H:i')) . '</p>';
                                    $summary .= '<p><strong>' . __('Return') . ':</strong> ' . htmlspecialchars($inventory->end_date->format('M d, Y H:i')) . '</p>';
                                    $summary .= '<p><strong>' . __('Number of Seats') . ':</strong> ' . htmlspecialchars((string) ($numberOfSeats ?? 'N/A')) . '</p>';
                                    $summary .= '<p><strong>' . __('Total Amount') . ':</strong> $' . number_format((float) $calculatedTotal, 2) . '</p>';

                                    if (!empty($passengerDetails)) {
                                        $summary .= '<p><strong>' . __('Passengers') . ':</strong></p>';
                                        $summary .= '<ul class="list-disc list-inside space-y-1">';
                                        foreach ($passengerDetails as $detail) {
                                            $summary .= '<li>' . htmlspecialchars($detail['name']) . ' - ' . htmlspecialchars($detail['passenger_type'] . ' + ' . $detail['seat_quality']);
                                            $summary .= ' ($' . number_format((float) $detail['base_price'], 2) . ' × ' . number_format((float) $detail['multiplier'], 0) . '% = $' . number_format((float) $detail['final_price'], 2) . ')';
                                            $summary .= '</li>';
                                        }
                                        $summary .= '</ul>';
                                    }

                                    $summary .= '</div>';

                                    return new \Illuminate\Support\HtmlString($summary);
                                })
                                ->columnSpanFull(),

                            Placeholder::make('payment_method_info')
                                ->label(__('Payment Method'))
                                ->content(new \Illuminate\Support\HtmlString('<strong>' . __('Onsite Cash Payment') . '</strong>'))
                                ->columnSpanFull(),

                            Placeholder::make('confirmation_note')
                                ->label(__('Note'))
                                ->content(__('By clicking "Submit Booking", you confirm that the payment has been received in cash and the booking will be created.'))
                                ->columnSpanFull(),

                            Placeholder::make('submit_button_placeholder')
                                ->label('')
                                ->content(new \Illuminate\Support\HtmlString('
                                    <div class="mt-6 flex justify-end">
                                        <button 
                                            type="submit"
                                            class="fi-btn fi-btn-color-success fi-btn-size-lg inline-flex items-center justify-center gap-x-1 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold shadow-sm transition duration-75 focus:outline-none focus:ring-2 focus:ring-offset-0 disabled:pointer-events-none disabled:opacity-70 bg-success-600 text-white hover:bg-success-500 focus:ring-success-600 dark:bg-success-500 dark:hover:bg-success-400 dark:focus:ring-success-500"
                                        >
                                            ' . __('Submit Booking') . '
                                        </button>
                                    </div>
                                '))
                                ->columnSpanFull(),
                        ]),
                ])
                    ->skippable(false),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        try {
            // Validate office exists
            if (!auth()->user()->office || !auth()->user()->office->id) {
                throw new \Exception(__('Office information is missing. Please ensure you are assigned to an office.'));
            }

            DB::transaction(function () use ($data) {
                // Get confirmed booking status
                $confirmedStatus = BookingStatus::where('name', 'Confirmed')->first();
                if (!$confirmedStatus) {
                    throw new \Exception('Confirmed booking status not found. Please ensure booking statuses are seeded.');
                }

                // Calculate total amount using the centralized method
                $inventoryId = $data['trip_inventory_id'];
                $result = $this->calculateTotalWithDetails($inventoryId, $data['passengers']);
                $totalAmount = $result['total'];

                // Step 1: Create Booking
                $booking = Booking::create([
                    'trip_inventory_id' => $data['trip_inventory_id'],
                    'booking_office_id' => auth()->user()->office->id,
                    'booked_by_user_id' => auth()->id(),
                    'status_id' => $confirmedStatus->id,
                    'number_of_seats' => $data['number_of_seats'],
                    'total_amount' => $totalAmount,
                    'notes' => __('Onsite cash booking'),
                ]);

                // Step 2: Create Customers and BookingSeats
                foreach ($data['passengers'] as $passengerData) {
                    // Find or create customer by phone number
                    $customer = Customer::firstOrCreate(
                        ['phone_number' => $passengerData['phone_number']],
                        [
                            'first_name' => $passengerData['first_name'],
                            'last_name' => $passengerData['last_name'],
                            'national_id' => $passengerData['national_id'] ?? null,
                            'passport_number' => $passengerData['passport_number'] ?? null,
                            'office_id' => auth()->user()->office->id,
                        ]
                    );

                    // Update customer if national_id or passport_number are provided and different
                    if (isset($passengerData['national_id']) && $passengerData['national_id'] !== $customer->national_id) {
                        $customer->national_id = $passengerData['national_id'];
                    }
                    if (isset($passengerData['passport_number']) && $passengerData['passport_number'] !== $customer->passport_number) {
                        $customer->passport_number = $passengerData['passport_number'];
                    }
                    if ($customer->isDirty()) {
                        $customer->save();
                    }

                    // Calculate price for this passenger
                    $passengerType = $passengerData['passenger_type'] ?? null;
                    $seatQualityName = $passengerData['seat_quality'] ?? 'standard';

                    if (!$passengerType) {
                        continue;
                    }

                    $pricePaid = $this->calculatePassengerPrice($inventoryId, $passengerType, $seatQualityName);

                    // Create booking seat
                    BookingSeat::create([
                        'booking_id' => $booking->id,
                        'customer_id' => $customer->id,
                        'passenger_type' => $passengerType,
                        'seat_quality' => $seatQualityName,
                        'price_paid' => $pricePaid,
                    ]);
                }

                // Note: Payment creation is now handled automatically by BookingObserver
                // The observer will create three payment records:
                // 1. Booking office profit
                // 2. Platform admin profit
                // 3. Service office profit
            });

            Notification::make()
                ->success()
                ->title(__('Booking Created Successfully'))
                ->body(__('The onsite booking has been created and payment has been confirmed.'))
                ->send();

            // Redirect to bookings list
            $this->redirect(route('filament.office.resources.bookings.index'));

        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title(__('Booking Failed'))
                ->body(__('An error occurred while creating the booking: :message', ['message' => $e->getMessage()]))
                ->send();
        }
    }
}

