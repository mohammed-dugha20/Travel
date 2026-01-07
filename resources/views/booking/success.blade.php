<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Booking Confirmed') }} - {{ config('app.name', 'Travel Agency') }}</title>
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

        .success-animation {
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .confetti {
            animation: confetti 3s ease-out infinite;
        }

        @keyframes confetti {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }
    </style>
</head>

<body class="antialiased bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 min-h-screen">

    <x-navbar />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Success Icon --}}
        <div class="text-center mb-8 success-animation">
            <div
                class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full shadow-2xl mb-6">
                <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-4">
                {{ __('Booking Confirmed!') }}
            </h1>
            <p class="text-xl text-gray-600 mb-2">{{ __('Your booking has been successfully submitted') }}</p>
            <p class="text-lg text-gray-500">{{ __('Booking Reference:') }} <span
                    class="font-mono font-bold text-indigo-600">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
            </p>
        </div>

        {{-- Main Content --}}
        <div class="glass rounded-3xl shadow-2xl p-6 sm:p-8 mb-8">

            {{-- Important Notice --}}
            <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-2xl p-6 mb-8 border-2 border-yellow-200">
                <div class="flex items-start">
                    <svg class="h-6 w-6 text-yellow-600 mr-3 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ __('What Happens Next?') }}</h3>
                        <ul class="text-sm text-gray-700 space-y-2">
                            <li class="flex items-start">
                                <span class="text-yellow-600 mr-2">•</span>
                                <span>{{ __('Your booking is currently') }} <strong>{{ __('pending verification') }}</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-yellow-600 mr-2">•</span>
                                <span>{{ __('Our team will verify your payment within') }} <strong>{{ __('1-2 business hours') }}</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-yellow-600 mr-2">•</span>
                                <span>{{ __('You will receive a confirmation email at') }}
                                    <strong>{{ $booking->bookingSeats->first()->customer->email }}</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-yellow-600 mr-2">•</span>
                                <span>{{ __('Please save your booking reference number for future correspondence') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Booking Summary --}}
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ __('Booking Summary') }}</h2>

                <div
                    class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 border-2 border-indigo-100 mb-6">
                    <h3 class="font-semibold text-gray-900 mb-4">{{ __('Trip Details') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">{{ __('Trip Name') }}</p>
                            <p class="font-semibold text-gray-900">{{ $booking->tripInventory->trip->title }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">{{ __('Destination') }}</p>
                            <p class="font-semibold text-gray-900">{{ $booking->tripInventory->trip->destination }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">{{ __('Start Date') }}</p>
                            <p class="font-semibold text-gray-900">
                                {{ $booking->tripInventory->start_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">{{ __('Duration') }}</p>
                            <p class="font-semibold text-gray-900">{{ $booking->tripInventory->trip->duration }} {{ __('Days') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600">{{ __('Number of Passengers') }}</p>
                            <p class="font-semibold text-gray-900">{{ $booking->number_of_seats }}
                                {{ $booking->number_of_seats == 1 ? __('Person') : __('People') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">{{ __('Total Amount') }}</p>
                            <p class="text-2xl font-bold text-indigo-600">
                                ${{ number_format($booking->total_amount, 2) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 border-2 border-gray-100 mb-6">
                    <h3 class="font-semibold text-gray-900 mb-4">{{ __('Passengers') }}</h3>
                    <div class="space-y-3">
                        @foreach($booking->bookingSeats as $index => $seat)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $seat->customer->first_name }}
                                        {{ $seat->customer->last_name }}</p>
                                    <p class="text-sm text-gray-600">{{ ucfirst($seat->passenger_type) }} •
                                        {{ ucfirst($seat->seat_quality) }}</p>
                                </div>
                                <p class="font-semibold text-indigo-600">${{ number_format($seat->price_paid, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border-2 border-green-200">
                    <h3 class="font-semibold text-gray-900 mb-4">{{ __('Payment Information') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">{{ __('Transaction ID') }}</p>
                            <p class="font-mono font-semibold text-gray-900">{{ $booking->transaction_id }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">{{ __('Status') }}</p>
                            <p class="font-semibold text-yellow-600">{{ ucfirst($booking->status->name) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('trips.index') }}"
                    class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:shadow-xl text-white font-bold py-4 px-6 rounded-xl transition-all text-center transform hover:-translate-y-1">
                    {{ __('Browse More Trips') }}
                </a>
                <a href="{{ route('home') }}"
                    class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 px-6 rounded-xl transition-all text-center">
                    {{ __('Back to Home') }}
                </a>
            </div>
        </div>

        {{-- Contact Information --}}
        <div class="glass rounded-2xl p-6 text-center">
            <h3 class="font-semibold text-gray-900 mb-2">{{ __('Need Help?') }}</h3>
            <p class="text-gray-600 mb-4">{{ __('If you have any questions about your booking, please contact the office:') }}</p>
            <p class="font-semibold text-indigo-600">{{ $booking->tripInventory->trip->office->name }}</p>
            @if($booking->tripInventory->trip->office->phone)
                <p class="text-gray-600">{{ __('Phone:') }} {{ $booking->tripInventory->trip->office->phone }}</p>
            @endif
            @if($booking->tripInventory->trip->office->email)
                <p class="text-gray-600">{{ __('Email:') }} {{ $booking->tripInventory->trip->office->email }}</p>
            @endif>
        </div>
    </div>

    <script>
        // Print functionality
        function printBooking() {
            window.print();
        }
    </script>
</body>

</html>