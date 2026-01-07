<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Payment') }} - {{ __('Book') }} {{ $tripInventory->trip->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .7; }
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
                <div class="step-item active">
                    <div class="step-circle">2</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-indigo-600">{{ __('Payment') }}</div>
                </div>
                <div class="step-item">
                    <div class="step-circle">3</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-gray-500">{{ __('Verify') }}</div>
                </div>
                <div class="step-item">
                    <div class="step-circle">4</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-gray-500">{{ __('Review') }}</div>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Main Content --}}
            <div class="lg:col-span-2">
                <div class="glass rounded-3xl shadow-2xl p-6 sm:p-8 fade-in">
                    
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        {{ __('Complete Your Payment') }}
                    </h2>
                    <p class="text-gray-600 mb-8">{{ __('Scan the QR code below to pay for your booking') }}</p>
                    
                    {{-- Payment Instructions --}}
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 mb-8 border-2 border-indigo-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <svg class="h-6 w-6 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ __('Payment Instructions') }}
                        </h3>
                        <ol class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="bg-indigo-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 text-sm flex-shrink-0 mt-0.5">1</span>
                                <span>{{ __('Open your mobile wallet app (e.g., PayPal, Venmo, Cash App, or your bank\'s app)') }}</span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-indigo-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 text-sm flex-shrink-0 mt-0.5">2</span>
                                <span>{{ __('Scan the QR code below to initiate the payment') }}</span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-indigo-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 text-sm flex-shrink-0 mt-0.5">3</span>
                                <span>{{ __('Enter the exact amount shown:') }} <strong class="text-indigo-600">${{ number_format($bookingData['total_amount'], 2) }}</strong></span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-indigo-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 text-sm flex-shrink-0 mt-0.5">4</span>
                                <span>{{ __('Complete the payment and save the transaction ID') }}</span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-indigo-600 text-white rounded-full w-6 h-6 flex items-center justify-center mr-3 text-sm flex-shrink-0 mt-0.5">5</span>
                                <span>{{ __('Click "Continue" below and enter your transaction ID') }}</span>
                            </li>
                        </ol>
                    </div>
                    
                    {{-- QR Code Display --}}
                    <div class="bg-white rounded-2xl p-8 mb-8 text-center border-4 border-indigo-100">
                        @if($walletQrCode)
                            <div class="inline-block p-4 bg-white rounded-xl shadow-lg">
                                <img src="{{ asset('storage/' . $walletQrCode) }}" 
                                     alt="Payment QR Code" 
                                     class="w-64 h-64 mx-auto">
                            </div>
                            <p class="text-sm text-gray-500 mt-4">{{ __('Scan this QR code with your mobile wallet') }}</p>
                        @else
                            <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-xl p-8 border-2 border-red-200">
                                <svg class="h-16 w-16 text-red-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <h3 class="text-lg font-bold text-red-800 mb-2">{{ __('QR Code Not Available') }}</h3>
                                <p class="text-red-600">{{ __('The payment QR code has not been configured yet. Please contact support.') }}</p>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Amount Display --}}
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 mb-8 border-2 border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ __('Total Amount to Pay') }}</p>
                                <p class="text-4xl font-bold text-green-600">${{ number_format($bookingData['total_amount'], 2) }}</p>
                            </div>
                            <div class="pulse-animation">
                                <svg class="h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Navigation Buttons --}}
                    <div class="flex gap-4">
                        <a href="{{ route('booking.create', $tripInventory) }}" 
                           class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 px-6 rounded-xl transition-all text-center">
                            ← {{ __('Back') }}
                        </a>
                        <a href="{{ route('booking.verify') }}" 
                           class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:shadow-xl text-white font-bold py-4 px-6 rounded-xl transition-all text-center transform hover:-translate-y-1">
                            {{ __('I\'ve Completed Payment') }} →
                        </a>
                    </div>
                </div>
            </div>
            
            {{-- Sidebar - Booking Summary --}}
            <div class="lg:col-span-1">
                <div class="glass rounded-3xl shadow-2xl p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">{{ __('Booking Summary') }}</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Trip') }}</p>
                            <p class="font-semibold text-gray-900">{{ $tripInventory->trip->title }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Date') }}</p>
                            <p class="font-semibold text-gray-900">{{ $tripInventory->start_date->format('M d, Y') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Number of Passengers') }}</p>
                            <p class="font-semibold text-gray-900">{{ $bookingData['number_of_seats'] }} {{ $bookingData['number_of_seats'] == 1 ? __('Person') : __('People') }}</p>
                        </div>
                        
                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-900">{{ __('Total') }}</span>
                                <span class="text-2xl font-bold text-indigo-600">${{ number_format($bookingData['total_amount'], 2) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Passengers List --}}
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-semibold text-gray-900 mb-3">{{ __('Passengers') }}</h4>
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @foreach($bookingData['customers'] as $index => $customer)
                                <div class="bg-gray-50 rounded-lg p-3 text-sm">
                                    <p class="font-semibold text-gray-900">{{ $customer['first_name'] }} {{ $customer['last_name'] }}</p>
                                    <p class="text-gray-600 text-xs">{{ ucfirst($customer['passenger_type']) }} • {{ ucfirst($customer['seat_quality']) }}</p>
                                    <p class="text-indigo-600 font-semibold text-xs mt-1">${{ number_format($customer['price'], 2) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
