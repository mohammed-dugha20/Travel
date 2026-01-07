<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Book') }} {{ $tripInventory->trip->title }} - {{ config('app.name', 'Travel Agency') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Glassmorphism styles */
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Progress step styles */
        .step-item {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }

        .step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 100%;
            height: 3px;
            background: #e5e7eb;
            z-index: -1;
        }

        .step-item.active:not(:last-child)::after,
        .step-item.completed:not(:last-child)::after {
            background: linear-gradient(to right, #6366f1, #8b5cf6);
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #9ca3af;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .step-item.active .step-circle {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            transform: scale(1.1);
        }

        .step-item.completed .step-circle {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        /* Smooth transitions */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Input focus styles */
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* Button hover effects */
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        /* Loading spinner */
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="antialiased bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen">

    {{-- Navbar --}}
    <x-navbar />

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Progress Steps --}}
        <div class="mb-8">
            <div class="flex items-center justify-between max-w-3xl mx-auto">
                <div class="step-item active" data-step="1">
                    <div class="step-circle">1</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-indigo-600">{{ __('Customer Info') }}</div>
                </div>
                <div class="step-item" data-step="2">
                    <div class="step-circle">2</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-gray-500">{{ __('Payment') }}</div>
                </div>
                <div class="step-item" data-step="3">
                    <div class="step-circle">3</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-gray-500">{{ __('Verify') }}</div>
                </div>
                <div class="step-item" data-step="4">
                    <div class="step-circle">4</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-gray-500">{{ __('Review') }}</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Main Form Area --}}
            <div class="lg:col-span-2">
                <div class="glass rounded-3xl shadow-2xl p-6 sm:p-8 fade-in">

                    {{-- Error Messages --}}
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">
                                        {{ __('Please correct the following errors:') }}
                                    </h3>
                                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <h2
                        class="text-3xl font-bold text-gray-900 mb-6 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        {{ __('Customer Information') }}
                    </h2>

                    <form action="{{ route('booking.customer-info.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="trip_inventory_id" value="{{ $tripInventory->id }}">

                        {{-- Number of Seats --}}
                        <div class="mb-6">
                            <label for="number_of_seats" class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Number of Seats') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="number_of_seats" id="number_of_seats"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all"
                                required onchange="updatePassengerForms()">
                                <option value="">{{ __('Select number of seats') }}</option>
                                @for ($i = 1; $i <= min(10, $tripInventory->available_seats); $i++)
                                    <option value="{{ $i }}" {{ old('number_of_seats') == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 1 ? __('Seat') : __('Seats') }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        {{-- Passenger Forms Container --}}
                        <div id="passengersContainer" class="space-y-6">
                            <!-- Passenger forms will be dynamically added here -->
                        </div>

                        {{-- Submit Button --}}
                        <div class="mt-8 flex gap-4">
                            <a href="{{ route('trips.show', $tripInventory->trip) }}"
                                class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 px-6 rounded-xl transition-all text-center">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit"
                                class="flex-1 btn-primary text-white font-bold py-4 px-6 rounded-xl shadow-lg flex items-center justify-center"
                                id="submitBtn">
                                <span id="btnText">{{ __('Continue to Payment') }}</span>
                                <svg class="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sidebar - Trip Summary --}}
            <div class="lg:col-span-1">
                <div class="glass rounded-3xl shadow-2xl p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">{{ __('Trip Summary') }}</h3>

                    {{-- Trip Image --}}
                    @if($tripInventory->trip->photos->count() > 0)
                        <div class="mb-4 rounded-xl overflow-hidden">
                            <img src="{{ asset('storage/' . $tripInventory->trip->photos->first()->path) }}"
                                alt="{{ $tripInventory->trip->title }}" class="w-full h-40 object-cover">
                        </div>
                    @endif

                    <h4 class="font-bold text-lg text-gray-900 mb-2">{{ $tripInventory->trip->title }}</h4>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-center text-gray-600">
                            <svg class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $tripInventory->trip->destination }}</span>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <svg class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $tripInventory->start_date->format('M d, Y') }}</span>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <svg class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $tripInventory->trip->duration }} {{ __('Days') }}</span>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <svg class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>{{ $tripInventory->available_seats }} {{ __('seats available') }}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-600">{{ __('Price Range') }}</span>
                        </div>
                        @php
                            $minPrice = $tripInventory->prices->min('price');
                            $maxPrice = $tripInventory->prices->max('price');
                        @endphp
                        <div class="text-2xl font-bold text-indigo-600">
                            ${{ number_format($minPrice, 2) }}
                            @if($maxPrice && $maxPrice != $minPrice)
                                <span class="text-lg text-gray-500">- ${{ number_format($maxPrice, 2) }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ __('per person') }}</p>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200" id="totalAmountSection" style="display: none;">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-semibold text-gray-900">{{ __('Total Amount') }}</span>
                            <span class="text-2xl font-bold text-indigo-600" id="totalAmount">$0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tripPrices = @json($tripInventory->prices->pluck('price', 'type'));

        function updatePassengerForms() {
            const numSeats = parseInt(document.getElementById('number_of_seats').value) || 0;
            const container = document.getElementById('passengersContainer');
            container.innerHTML = '';

            for (let i = 0; i < numSeats; i++) {
                const passengerForm = createPassengerForm(i);
                container.innerHTML += passengerForm;
            }

            updateTotalAmount();
        }

        function createPassengerForm(index) {
            return `
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 border-2 border-indigo-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <span class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">
                            ${index + 1}
                        </span>
                        {{ __('Passenger') }} ${index + 1}
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('First Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="customers[${index}][first_name]" 
                                   class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all"
                                   required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Last Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="customers[${index}][last_name]" 
                                   class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all"
                                   required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Phone Number') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="customers[${index}][phone_number]" 
                                   class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all"
                                   required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Email') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="customers[${index}][email]" 
                                   class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all"
                                   required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('National ID') }}
                            </label>
                            <input type="text" name="customers[${index}][national_id]" 
                                   class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Passport Number') }}
                            </label>
                            <input type="text" name="customers[${index}][passport_number]" 
                                   class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Passenger Type') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="customers[${index}][passenger_type]" 
                                    class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all"
                                    required>
                                <option value="adult">{{ __('Adult') }}</option>
                                <option value="child">{{ __('Child') }}</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                {{ __('Seat Quality') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="customers[${index}][seat_quality]" 
                                    class="seat-quality-select w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-indigo-500 transition-all"
                                    required onchange="updatePrice(${index}, this.value)">
                                <option value="">{{ __('Select seat quality') }}</option>
                                ${Object.keys(tripPrices).map(type =>
                `<option value="${type}" data-price="${tripPrices[type]}">
                                        ${type.charAt(0).toUpperCase() + type.slice(1)} - $${parseFloat(tripPrices[type]).toFixed(2)}
                                    </option>`
            ).join('')}
                            </select>
                            <input type="hidden" name="customers[${index}][price]" id="price_${index}" value="0">
                        </div>
                    </div>
                </div>
            `;
        }

        function updatePrice(index, seatQuality) {
            const price = tripPrices[seatQuality] || 0;
            document.getElementById(`price_${index}`).value = price;
            updateTotalAmount();
        }

        function updateTotalAmount() {
            let total = 0;
            const priceInputs = document.querySelectorAll('input[name*="[price]"]');
            priceInputs.forEach(input => {
                total += parseFloat(input.value) || 0;
            });

            const totalAmountSection = document.getElementById('totalAmountSection');
            const totalAmountElement = document.getElementById('totalAmount');

            if (total > 0) {
                totalAmountSection.style.display = 'block';
                totalAmountElement.textContent = '$' + total.toFixed(2);
            } else {
                totalAmountSection.style.display = 'none';
            }
        }

        // Form submission handling
        document.getElementById('bookingForm').addEventListener('submit', function (e) {
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');

            submitBtn.disabled = true;
            btnText.innerHTML = '<div class="spinner mx-auto"></div>';
        });

        // Initialize with old values if validation failed
        @if(old('number_of_seats'))
            document.getElementById('number_of_seats').value = '{{ old('number_of_seats') }}';
            updatePassengerForms();
        @endif
    </script>
</body>

</html>