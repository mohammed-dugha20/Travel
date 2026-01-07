<?php

declare(strict_types=1);

namespace App\Filament\Office\Pages;

use App\Filament\Office\Resources\TripResource;
use App\Models\Trip;
use App\Models\TripInventory;
use App\Models\TripPhoto;
use App\Models\TripPrice;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Wizard;
use Illuminate\Support\Facades\DB;

class CreateCompleteTrip extends Page implements HasForms
{
    use InteractsWithForms;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-map';

    protected string $view = 'filament.office.pages.create-complete-trip';

    protected static ?string $navigationLabel = 'Create Complete Trip';

    protected static ?string $title = 'Create Complete Trip';

    public static function getNavigationLabel(): string
    {
        return __('Create Complete Trip');
    }

    public function getTitle(): string
    {
        return __('Create Complete Trip');
    }

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Wizard\Step::make(__('Trip Details'))
                        ->schema([
                            Section::make('Trip Information')
                                ->heading(__('Trip Information'))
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
                                        ->native(false)
                                        ->columnSpan(1),

                                    TextInput::make('destination')
                                        ->label(__('Destination'))
                                        ->required()
                                        ->maxLength(255)
                                        ->placeholder(__('e.g., Luxor, Egypt'))
                                        ->columnSpan(1),

                                    TextInput::make('duration')
                                        ->label(__('Duration'))
                                        ->maxLength(255)
                                        ->placeholder(__('e.g., 3 days, 5 hours'))
                                        ->helperText(__('Enter the trip duration (e.g., "3 days" or "5 hours")'))
                                        ->columnSpanFull(),

                                    Textarea::make('description')
                                        ->label(__('Description'))
                                        ->rows(4)
                                        ->columnSpanFull()
                                        ->maxLength(65535)
                                        ->placeholder(__('Enter a detailed description of the trip...')),
                                ])
                                ->columns(2),
                        ]),

                    Wizard\Step::make(__('Trip Inventory'))
                        ->schema([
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

                                    Select::make('inventory_status')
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


                                ])
                                ->columns(2),
                        ]),

                    Wizard\Step::make(__('Trip Prices'))
                        ->schema([
                            Section::make(__('Pricing Configuration'))
                                ->description(__('Define prices for different passenger types. At least one price type is required.'))
                                ->schema([
                                    Repeater::make('prices')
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
                                        ->required()
                                        ->minItems(1),
                                ]),
                        ]),

                    Wizard\Step::make(__('Trip Photos'))
                        ->schema([
                            Section::make('Trip Photos')
                                ->heading(__('Trip Photos'))
                                ->description(__('Upload and manage photos for this trip. You can set one photo as primary.'))
                                ->schema([
                                    Repeater::make('photos')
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
                                ]),

                            Placeholder::make('confirmation_note')
                                ->label(__('Note'))
                                ->content(__('By clicking "Create Trip", you confirm that all information is correct and the trip will be created.'))
                                ->columnSpanFull(),

                            Placeholder::make('submit_button_placeholder')
                                ->label('')
                                ->content(new \Illuminate\Support\HtmlString('
                                    <div class="mt-6 flex justify-end">
                                        <button 
                                            type="submit"
                                            class="fi-btn fi-btn-color-success fi-btn-size-lg inline-flex items-center justify-center gap-x-1 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold shadow-sm transition duration-75 focus:outline-none focus:ring-2 focus:ring-offset-0 disabled:pointer-events-none disabled:opacity-70 bg-success-600 text-white hover:bg-success-500 focus:ring-success-600 dark:bg-success-500 dark:hover:bg-success-400 dark:focus:ring-success-500"
                                        >
                                            ' . __('Create Trip') . '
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
                throw new \Exception('Office information is missing. Please ensure you are assigned to an office.');
            }

            DB::transaction(function () use ($data) {
                // Step 1: Create Trip
                $trip = Trip::create([
                    'office_id' => auth()->user()->office->id,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'status' => $data['status'] ?? 'draft',
                    'destination' => $data['destination'],
                    'duration' => $data['duration'] ?? null,
                ]);

                // Step 2: Create TripInventory
                $tripInventory = TripInventory::create([
                    'trip_id' => $trip->id,
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'total_seats' => $data['total_seats'],
                    'available_seats' => $data['available_seats'],
                    'status' => $data['inventory_status'] ?? 'draft',
                ]);

                // Step 3: Create TripPrice records
                if (isset($data['prices']) && is_array($data['prices'])) {
                    foreach ($data['prices'] as $priceData) {
                        TripPrice::create([
                            'trip_inventory_id' => $tripInventory->id,
                            'type' => $priceData['type'],
                            'price' => $priceData['price'],
                        ]);
                    }
                }

                // Step 4: Create TripPhoto records
                if (isset($data['photos']) && is_array($data['photos'])) {
                    foreach ($data['photos'] as $photoData) {
                        TripPhoto::create([
                            'trip_id' => $trip->id,
                            'path' => $photoData['path'],
                            'is_primary' => $photoData['is_primary'] ?? false,
                            'sort_order' => $photoData['sort_order'] ?? 0,
                        ]);
                    }
                }
            });

            Notification::make()
                ->success()
                ->title(__('Trip Created Successfully'))
                ->body(__('The trip has been created with inventory, prices, and photos.'))
                ->send();

            // Redirect to trips list
            $this->redirect(TripResource::getUrl('index'));

        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title(__('Trip Creation Failed'))
                ->body(__('An error occurred while creating the trip: :message', ['message' => $e->getMessage()]))
                ->send();
        }
    }
}

