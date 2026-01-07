<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Review Booking') }} - {{ $tripInventory->trip->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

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

        .step-item.completed:not(:last-child)::after,
        .step-item.active:not(:last-child)::after {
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
    </style>
</head>

<body class="antialiased bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen">

    <x-navbar />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Progress Steps --}}
        <div class="mb-8">
            <div class="flex items-center justify-between max-w-3xl mx-auto">
                <div class="step-item completed">
                    <div class="step-circle">✓</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-green-600">{{ __('Customer Info') }}</div>
                </div>
                <div class="step-item completed">
                    <div class="step-circle">✓</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-green-600">{{ __('Payment') }}</div>
                </div>
                <div class="step-item completed">
                    <div class="step-circle">✓</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-green-600">{{ __('Verify') }}</div>
                </div>
                <div class="step-item active">
                    <div class="step-circle">4</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-indigo-600">{{ __('Review') }}</div>
                </div>
            </div>
        </div>

        <div class="max-w-5xl mx-auto">
            <div class="glass rounded-3xl shadow-2xl p-6 sm:p-8 fade-in">

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                @endif

                <h2
                    class="text-3xl font-bold text-gray-900 mb-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                    {{ __('Review Your Booking') }}
                </h2>
                <p class="text-gray-600 mb-8">{{ __('Please review all details before confirming your booking') }}</p>

                {{-- Trip Information --}}
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="h-6 w-6 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        {{ __('Trip Information') }}
                    </h3>
                    <div
                        class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 border-2 border-indigo-100">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Trip Name') }}</p>
                                <p class="font-semibold text-gray-900">{{ $tripInventory->trip->title }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Destination') }}</p>
                                <p class="font-semibold text-gray-900">{{ $tripInventory->trip->destination }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Start Date') }}</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $tripInventory->start_date->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Duration') }}</p>
                                <p class="font-semibold text-gray-900">{{ $tripInventory->trip->duration }}
                                    {{ __('Days') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Organized By') }}</p>
                                <p class="font-semibold text-gray-900">{{ $tripInventory->trip->office->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Number of Seats') }}</p>
                                <p class="font-semibold text-gray-900">{{ $bookingData['number_of_seats'] }}
                                    {{ $bookingData['number_of_seats'] == 1 ? __('Seat') : __('Seats') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Passenger Information --}}
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="h-6 w-6 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        {{ __('Passenger Details') }}
                    </h3>
                    <div class="space-y-4">
                        @foreach($bookingData['customers'] as $index => $customer)
                            <div class="bg-white rounded-xl p-6 border-2 border-gray-100">
                                <h4 class="font-bold text-gray-900 mb-4 flex items-center">
                                    <span
                                        class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">
                                        {{ $index + 1 }}
                                    </span>
                                    {{ __('Passenger') }} {{ $index + 1 }}
                                </h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">{{ __('Full Name') }}</p>
                                        <p class="font-semibold text-gray-900">{{ $customer['first_name'] }}
                                            {{ $customer['last_name'] }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">{{ __('Email') }}</p>
                                        <p class="font-semibold text-gray-900 text-sm">{{ $customer['email'] }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">{{ __('Phone') }}</p>
                                        <p class="font-semibold text-gray-900">{{ $customer['phone_number'] }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">{{ __('Passenger Type') }}</p>
                                        <p class="font-semibold text-gray-900">{{ ucfirst($customer['passenger_type']) }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">{{ __('Seat Quality') }}</p>
                                        <p class="font-semibold text-gray-900">{{ ucfirst($customer['seat_quality']) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">{{ __('Price') }}</p>
                                        <p class="font-semibold text-indigo-600">${{ number_format($customer['price'], 2) }}
                                        </p>
                                    </div>
                                    @if(!empty($customer['national_id']))
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">{{ __('National ID') }}</p>
                                            <p class="font-semibold text-gray-900">{{ $customer['national_id'] }}</p>
                                        </div>
                                    @endif
                                    @if(!empty($customer['passport_number']))
                                        <div>
                                            <p class="text-xs text-gray-500 mb-1">{{ __('Passport Number') }}</p>
                                            <p class="font-semibold text-gray-900">{{ $customer['passport_number'] }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Payment Information --}}
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="h-6 w-6 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        {{ __('Payment Information') }}
                    </h3>
                    <div
                        class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border-2 border-green-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Transaction ID') }}</p>
                                <p class="font-mono font-semibold text-gray-900">{{ $bookingData['transaction_id'] }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Total Amount Paid') }}</p>
                                <p class="text-2xl font-bold text-green-600">
                                    ${{ number_format($bookingData['total_amount'], 2) }}</p>
                            </div>
                            @if(!empty($bookingData['payment_proof_path']))
                                <div class="md:col-span-2">
                                    <p class="text-sm text-gray-600 mb-2">{{ __('Payment Proof') }}</p>
                                    <img src="{{ asset('storage/' . $bookingData['payment_proof_path']) }}"
                                        alt="Payment Proof" class="max-w-xs rounded-lg border-2 border-green-300">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Terms and Conditions --}}
                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf

                    <div class="mb-8 bg-blue-50 rounded-2xl p-6 border-2 border-blue-200">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox" name="terms_accepted" value="1" required
                                class="mt-1 h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="ml-3 text-sm text-gray-700">
                                {{ __('I agree to the') }} <a href="#"
                                    class="text-indigo-600 hover:text-indigo-700 font-semibold">{{ __('terms and conditions') }}</a>.
                                {{ __('I understand that my booking is pending until payment verification is completed by the office. All information provided is accurate and complete.') }}
                            </span>
                        </label>
                    </div>

                    {{-- Navigation Buttons --}}
                    <div class="flex gap-4">
                        <a href="{{ route('booking.verify') }}"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 px-6 rounded-xl transition-all text-center">
                            ← {{ __('Back') }}
                        </a>
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 hover:shadow-xl text-white font-bold py-4 px-6 rounded-xl transition-all transform hover:-translate-y-1 flex items-center justify-center">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            {{ __('Confirm Booking') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>