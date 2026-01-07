<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Office Suspended') }} - {{ config('app.name', 'Travel Agency') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans bg-slate-50">

    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-2xl w-full">

            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-block">
                    <h1 class="font-bold text-3xl text-indigo-600 tracking-tight">
                        Trip<span class="text-slate-900">Captain</span>
                    </h1>
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

                <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-8 text-center">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-4">
                        <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-extrabold text-white mb-2">
                        {{ __('Office Suspended') }}
                    </h2>
                    <p class="text-orange-50 text-lg">
                        {{ __('Your office access has been temporarily suspended') }}
                    </p>
                </div>

                <div class="px-6 py-8 sm:px-10 sm:py-10">

                    <div class="mb-8 p-6 bg-orange-50 rounded-xl border border-orange-200">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-orange-600 flex-shrink-0 mt-0.5" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-semibold text-orange-900 mb-1">{{ __('Account Suspended') }}
                                </h3>
                                <p class="text-sm text-orange-700">
                                    {{ __('Your office account has been suspended due to policy violations or pending issues. You will not be able to access the dashboard or manage trips until this is resolved.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(auth()->user()->office)
                        <div class="mb-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div
                                        class="w-16 h-16 bg-slate-200 rounded-lg flex items-center justify-center opacity-50">
                                        @if(auth()->user()->office->logo_path)
                                            <img src="{{ asset('storage/' . auth()->user()->office->logo_path) }}"
                                                alt="{{ auth()->user()->office->name }}"
                                                class="w-full h-full object-cover rounded-lg grayscale">
                                        @else
                                            <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24"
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
                                    <p class="text-sm text-orange-600 font-medium mt-1">
                                        {{ __('Status') }}: {{ __('Suspended') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="prose prose-slate max-w-none mb-8">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">{{ __('How to resolve this?') }}</h3>

                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Contact Support Immediately') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __('Reach out to our support team to understand the reason for suspension and steps to resolve it.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Review Our Policies') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __('Make sure you understand and comply with our terms of service and partner guidelines.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Resolve Outstanding Issues') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __('Address any pending complaints, payment issues, or policy violations that led to the suspension.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="p-6 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl border border-indigo-100 mb-8">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd" />
                            </svg>
                            <p class="text-sm text-indigo-700">
                                <strong>{{ __('Important') }}:</strong>
                                {{ __('Suspensions can be lifted once the underlying issues are resolved. Please work with our support team.') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        <form action="{{ route('logout') }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full inline-flex justify-center items-center px-6 py-3 border border-slate-300 rounded-lg shadow-sm text-base font-medium text-slate-700 bg-white hover:bg-slate-50 transition-all">
                                {{ __('Sign Out') }}
                            </button>
                        </form>
                        <a href="mailto:support@tripcaptain.com"
                            class="flex-1 inline-flex justify-center items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-all">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ __('Contact Support') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>