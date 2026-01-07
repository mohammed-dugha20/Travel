<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Office Rejected') }} - {{ config('app.name', 'Travel Agency') }}</title>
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

                <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-8 text-center">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-4">
                        <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-extrabold text-white mb-2">
                        {{ __('Application Rejected') }}
                    </h2>
                    <p class="text-red-50 text-lg">
                        {{ __('Your office registration was not approved') }}
                    </p>
                </div>

                <div class="px-6 py-8 sm:px-10 sm:py-10">

                    <div class="mb-8 p-6 bg-red-50 rounded-xl border border-red-200">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-semibold text-red-900 mb-1">
                                    {{ __('Why was my application rejected?') }}
                                </h3>
                                <p class="text-sm text-red-700">
                                    {{ __('Your application did not meet our verification requirements. This could be due to incomplete information, invalid credentials, or failure to meet our quality standards.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="prose prose-slate max-w-none mb-8">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">{{ __('What can you do?') }}</h3>

                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-bold text-blue-600">1</span>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Contact Support') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __('Reach out to our support team to understand the specific reasons for rejection.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-bold text-blue-600">2</span>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Review Requirements') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __('Make sure you have all necessary documentation and meet our partner criteria.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-bold text-blue-600">3</span>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-slate-700 font-medium">{{ __('Reapply') }}</p>
                                    <p class="text-sm text-slate-500">
                                        {{ __("Once you've addressed the issues, you're welcome to submit a new application.") }}
                                    </p>
                                </div>
                            </div>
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
                            {{ __('Contact Support') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>