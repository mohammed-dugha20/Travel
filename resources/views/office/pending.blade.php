<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Office Pending Approval') }} - {{ config('app.name', 'Travel Agency') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        @keyframes pulse-slow {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .animate-pulse-slow {
            animation: pulse-slow 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="antialiased font-sans bg-slate-50">

    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-2xl w-full">

            {{-- Header --}}
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-block">
                    <h1 class="font-bold text-3xl text-indigo-600 tracking-tight">
                        Trip<span class="text-slate-900">Captain</span>
                    </h1>
                </a>
            </div>

            {{-- Main Card --}}
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

                {{-- Status Banner --}}
                <div class="gradient-bg px-6 py-8 text-center">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-4 animate-float">
                        <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-extrabold text-white mb-2">
                        {{ __('Office Pending Approval') }}
                    </h2>
                    <p class="text-amber-50 text-lg">
                        {{ __('Your registration is under review') }}
                    </p>
                </div>

                {{-- Content --}}
                <div class="px-6 py-8 sm:px-10 sm:py-10">

                    {{-- Office Info --}}
                    @if(auth()->user()->office)
                        <div class="mb-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center">
                                        @if(auth()->user()->office->logo_path)
                                            <img src="{{ asset('storage/' . auth()->user()->office->logo_path) }}"
                                                alt="{{ auth()->user()->office->name }}"
                                                class="w-full h-full object-cover rounded-lg">
                                        @else
                                            <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xl font-bold text-slate-900">
                                        {{ auth()->user()->office->name }}
                                    </h3>
                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ __('Registered on') }} {{ auth()->user()->office->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Status Message --}}
                    <div class="prose prose-slate max-w-none">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">{{ __('What happens next?') }}</h3>

                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-amber-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Review Process') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __('Our team is currently reviewing your office registration and verifying the provided information.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Email Notification') }}</p>
                                    <p class="text-sm text-slate-500">{{ __('You will receive an email at') }}
                                        <strong>{{ auth()->user()->email }}</strong>
                                        {{ __('once your office is approved.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Dashboard Access') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __("Once approved, you'll gain full access to your office dashboard to manage trips, bookings, and customers.") }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Timeline --}}
                    <div
                        class="mt-8 p-6 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl border border-indigo-100">
                        <div class="flex items-center space-x-3 mb-3">
                            <svg class="w-5 h-5 text-indigo-600 animate-pulse-slow" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd" />
                            </svg>
                            <h4 class="text-sm font-semibold text-indigo-900">{{ __('Typical Review Time') }}</h4>
                        </div>
                        <p class="text-sm text-indigo-700">
                            {{ __('Most office registrations are reviewed within') }}
                            <strong>{{ __('24-48 hours') }}</strong>. {{ __('We appreciate your patience!') }}
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        <form action="{{ route('logout') }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full inline-flex justify-center items-center px-6 py-3 border border-slate-300 rounded-lg shadow-sm text-base font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                {{ __('Sign Out') }}
                            </button>
                        </form>
                        <a href="{{ route('home') }}"
                            class="flex-1 inline-flex justify-center items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            {{ __('Back to Home') }}
                        </a>
                    </div>

                    {{-- Support Info --}}
                    <div class="mt-8 pt-6 border-t border-slate-200 text-center">
                        <p class="text-sm text-slate-500">
                            {{ __('Have questions? Contact us at') }}
                            <a href="mailto:support@tripcaptain.com"
                                class="text-indigo-600 hover:text-indigo-700 font-medium">
                                support@tripcaptain.com
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>