<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Payment Verification') }} - {{ __('Book') }} {{ $tripInventory->trip->title }}</title>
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

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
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
                <div class="step-item active">
                    <div class="step-circle">3</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-indigo-600">{{ __('Verify') }}</div>
                </div>
                <div class="step-item">
                    <div class="step-circle">4</div>
                    <div class="text-xs sm:text-sm font-medium mt-2 text-gray-500">{{ __('Review') }}</div>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="glass rounded-3xl shadow-2xl p-6 sm:p-8 fade-in">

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
                    class="text-3xl font-bold text-gray-900 mb-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                    {{ __('Verify Your Payment') }}
                </h2>
                <p class="text-gray-600 mb-8">{{ __('Please enter your transaction details to complete the booking') }}
                </p>

                <form action="{{ route('booking.payment-info.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Transaction ID --}}
                    <div class="mb-6">
                        <label for="transaction_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('Transaction ID') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="transaction_id" id="transaction_id"
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl transition-all"
                            placeholder="{{ __('Enter your payment transaction ID') }}" required
                            value="{{ old('transaction_id') }}">
                        <p class="mt-2 text-sm text-gray-500">
                            {{ __('This is the unique reference number you received after completing the payment') }}
                        </p>
                    </div>

                    {{-- Payment Proof (Optional) --}}
                    <div class="mb-8">
                        <label for="payment_proof" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('Payment Screenshot (Optional)') }}
                        </label>
                        <div
                            class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-indigo-400 transition-all">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                    viewBox="0 0 48 48">
                                    <path
                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="payment_proof"
                                        class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                        <span>{{ __('Upload a file') }}</span>
                                        <input id="payment_proof" name="payment_proof" type="file" class="sr-only"
                                            accept="image/*">
                                    </label>
                                    <p class="pl-1">{{ __('or drag and drop') }}</p>
                                </div>
                                <p class="text-xs text-gray-500">{{ __('PNG, JPG up to 2MB') }}</p>
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ __('Upload a screenshot of your payment confirmation for faster verification') }}
                        </p>
                    </div>

                    {{-- Info Box --}}
                    <div
                        class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 mb-8 border-2 border-indigo-100">
                        <div class="flex items-start">
                            <svg class="h-6 w-6 text-indigo-600 mr-3 flex-shrink-0 mt-0.5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-2">{{ __('Important Information') }}</h4>
                                <ul class="text-sm text-gray-700 space-y-1">
                                    <li>• {{ __('Your booking will be pending until payment is verified by our team') }}
                                    </li>
                                    <li>• {{ __('Verification usually takes 1-2 business hours') }}</li>
                                    <li>• {{ __('You will receive a confirmation email once verified') }}</li>
                                    <li>• {{ __('Make sure the transaction ID is accurate to avoid delays') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Navigation Buttons --}}
                    <div class="flex gap-4">
                        <a href="{{ route('booking.payment.show') }}"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 px-6 rounded-xl transition-all text-center">
                            ← {{ __('Back') }}
                        </a>
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:shadow-xl text-white font-bold py-4 px-6 rounded-xl transition-all transform hover:-translate-y-1">
                            {{ __('Continue to Review') }} →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // File upload preview
        document.getElementById('payment_proof').addEventListener('change', function (e) {
            const fileName = e.target.files[0]?.name;
            if (fileName) {
                const label = e.target.previousElementSibling;
                label.textContent = fileName;
            }
        });
    </script>
</body>

</html>