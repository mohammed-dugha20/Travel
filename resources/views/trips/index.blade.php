<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('All Trips') }} - {{ config('app.name', 'Travel Agency') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-slide-down {
            animation: slideDown 0.3s ease-out;
        }
        
        /* Smooth transitions for filters */
        .filter-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="antialiased font-sans text-slate-800 bg-gradient-to-br from-slate-50 via-white to-indigo-50 min-h-screen">

    {{-- Navbar --}}
    <x-navbar />


    {{-- Hero Section --}}
    <div class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="text-center">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight drop-shadow-lg">
                    {{ __('Discover Your Next Adventure') }}
                </h1>
                <p class="mt-4 text-xl sm:text-2xl text-indigo-100 max-w-3xl mx-auto">
                    {{ __('Explore :count amazing trips from verified travel partners', ['count' => $trips->total()]) }}
                </p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-slate-50 to-transparent"></div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="lg:grid lg:grid-cols-4 lg:gap-8">
            
            {{-- Filters Sidebar --}}
            <aside class="hidden lg:block lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-slate-900 mb-6 flex items-center">
                        <svg class="h-5 w-5 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        {{ __('Filters') }}
                    </h2>

                    <form method="GET" action="{{ route('trips.index') }}" class="space-y-6">
                        {{-- Search --}}
                        <div>
                            <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Search') }}</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                   placeholder="{{ __('Trip name or destination...') }}" 
                                   class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                        </div>

                        {{-- Destination --}}
                        <div>
                            <label for="destination" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Destination') }}</label>
                            <select name="destination" id="destination" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all">
                                <option value="">{{ __('All Destinations') }}</option>
                                @foreach($destinations as $dest)
                                    <option value="{{ $dest }}" {{ request('destination') == $dest ? 'selected' : '' }}>{{ $dest }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Duration Range --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Duration (Days)') }}</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_duration" placeholder="{{ __('Min') }}" value="{{ request('min_duration') }}" 
                                       class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                <input type="number" name="max_duration" placeholder="{{ __('Max') }}" value="{{ request('max_duration') }}" 
                                       class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            </div>
                        </div>

                        {{-- Price Range --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Price Range ($)') }}</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_price" placeholder="{{ __('Min') }}" value="{{ request('min_price') }}" 
                                       class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                <input type="number" name="max_price" placeholder="{{ __('Max') }}" value="{{ request('max_price') }}" 
                                       class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="space-y-2 pt-4 border-t border-slate-200">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg transition-all transform hover:scale-105 shadow-md hover:shadow-lg">
                                {{ __('Apply Filters') }}
                            </button>
                            <a href="{{ route('trips.index') }}" class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                                {{ __('Clear All') }}
                            </a>
                        </div>
                    </form>
                </div>
            </aside>

            {{-- Main Content Area --}}
            <main class="lg:col-span-3">
                {{-- Mobile Filter Toggle & Sort --}}
                <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center justify-between sm:justify-start gap-4">
                        <button onclick="toggleMobileFilters()" class="lg:hidden inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-lg shadow-sm text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            {{ __('Filters') }}
                        </button>
                        <p class="text-sm text-slate-600">
                            <span class="font-semibold text-slate-900">{{ $trips->total() }}</span> {{ __('trips found') }}
                        </p>
                    </div>

                    {{-- Sort Dropdown --}}
                    <form method="GET" action="{{ route('trips.index') }}" class="flex-shrink-0">
                        @foreach(request()->except('sort_by') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <select name="sort_by" onchange="this.form.submit()" class="px-4 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm font-medium transition-all">
                            <option value="latest" {{ request('sort_by') == 'latest' ? 'selected' : '' }}>{{ __('Latest First') }}</option>
                            <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                            <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                            <option value="duration_short" {{ request('sort_by') == 'duration_short' ? 'selected' : '' }}>{{ __('Duration: Short to Long') }}</option>
                            <option value="duration_long" {{ request('sort_by') == 'duration_long' ? 'selected' : '' }}>{{ __('Duration: Long to Short') }}</option>
                            <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>{{ __('Title: A-Z') }}</option>
                        </select>
                    </form>
                </div>

                {{-- Trips Grid --}}
                @if($trips->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        @foreach($trips as $trip)
                            <div class="group relative bg-white rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-300 border border-slate-100 transform hover:-translate-y-1">
                                {{-- Trip Image --}}
                                <div class="relative aspect-w-16 aspect-h-9 bg-slate-200 overflow-hidden h-56">
                                    @if($trip->photos->count() > 0)
                                        <img src="{{ asset('storage/' . $trip->photos->first()->path) }}" 
                                             alt="{{ $trip->title }}" 
                                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400 bg-gradient-to-br from-slate-100 to-slate-200">
                                            <svg class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    {{-- Duration Badge --}}
                                    <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-full text-xs font-bold text-indigo-600 shadow-lg">
                                        {{ $trip->duration }} {{ __('Days') }}
                                    </div>

                                    {{-- Gradient Overlay --}}
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>

                                {{-- Trip Details --}}
                                <div class="p-5">
                                    {{-- Office Name --}}
                                    <p class="text-xs font-semibold mb-2">
                                        <a href="{{ route('offices.show', $trip->office) }}" class="text-indigo-600 hover:text-indigo-700 hover:underline">
                                            {{ $trip->office->name ?? __('Unknown Office') }}
                                        </a>
                                    </p>

                                    {{-- Trip Title --}}
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors line-clamp-2 mb-2">
                                        <a href="{{ route('trips.show', $trip) }}">
                                            <span class="absolute inset-0"></span>
                                            {{ $trip->title }}
                                        </a>
                                    </h3>

                                    {{-- Destination --}}
                                    <p class="text-sm text-slate-600 flex items-center mb-4">
                                        <svg class="h-4 w-4 mr-1.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $trip->destination }}
                                    </p>

                                    {{-- Price & Availability --}}
                                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                        <div>
                                            @php
                                                $minPrice = $trip->inventories->flatMap->prices->min('price');
                                            @endphp
                                            <p class="text-xs text-slate-500 uppercase font-medium">{{ __('From') }}</p>
                                            <p class="text-xl font-bold text-slate-900">
                                                @if($minPrice)
                                                    ${{ number_format($minPrice, 2) }}
                                                @else
                                                    <span class="text-sm italic text-slate-400">{{ __('Price varies') }}</span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            @php
                                                $totalSeats = $trip->inventories->sum('available_seats');
                                            @endphp
                                            <p class="text-xs text-slate-500 uppercase font-medium">{{ __('Seats') }}</p>
                                            <p class="text-sm font-bold {{ $totalSeats > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $totalSeats > 0 ? $totalSeats . ' ' . __('left') : __('Sold Out') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-8">
                        {{ $trips->links() }}
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="text-center py-20 bg-white rounded-2xl border-2 border-dashed border-slate-200 shadow-sm">
                        <svg class="mx-auto h-16 w-16 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-4 text-xl font-semibold text-slate-900">{{ __('No trips found') }}</h3>
                        <p class="mt-2 text-slate-600">{{ __('Try adjusting your filters or search criteria') }}</p>
                        <a href="{{ route('trips.index') }}" class="mt-6 inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition-all transform hover:scale-105 shadow-md">
                            {{ __('Clear Filters') }}
                        </a>
                    </div>
                @endif
            </main>
        </div>
    </div>

    {{-- Mobile Filters Modal --}}
    <div id="mobileFilters" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden lg:hidden">
        <div class="fixed inset-y-0 right-0 max-w-sm w-full bg-white shadow-2xl overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-900">{{ __('Filters') }}</h2>
                    <button onclick="toggleMobileFilters()" class="text-slate-400 hover:text-slate-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form method="GET" action="{{ route('trips.index') }}" class="space-y-6">
                    {{-- Search --}}
                    <div>
                        <label for="mobile-search" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Search') }}</label>
                        <input type="text" name="search" id="mobile-search" value="{{ request('search') }}" 
                               placeholder="{{ __('Trip name or destination...') }}" 
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    </div>

                    {{-- Destination --}}
                    <div>
                        <label for="mobile-destination" class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Destination') }}</label>
                        <select name="destination" id="mobile-destination" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <option value="">{{ __('All Destinations') }}</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest }}" {{ request('destination') == $dest ? 'selected' : '' }}>{{ $dest }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Duration Range --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Duration (Days)') }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_duration" placeholder="{{ __('Min') }}" value="{{ request('min_duration') }}" 
                                   class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <input type="number" name="max_duration" placeholder="{{ __('Max') }}" value="{{ request('max_duration') }}" 
                                   class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Price Range ($)') }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" placeholder="{{ __('Min') }}" value="{{ request('min_price') }}" 
                                   class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <input type="number" name="max_price" placeholder="{{ __('Max') }}" value="{{ request('max_price') }}" 
                                   class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="space-y-2 pt-4 border-t border-slate-200">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition-all shadow-md">
                            {{ __('Apply Filters') }}
                        </button>
                        <a href="{{ route('trips.index') }}" class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium py-3 px-4 rounded-lg transition-all">
                            {{ __('Clear All') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-slate-900 mt-16">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 md:flex md:items-center md:justify-between lg:px-8">
            <div class="flex justify-center space-x-6 md:order-2">
                <a href="#" class="text-slate-400 hover:text-slate-300 transition-colors">
                    <span class="sr-only">Facebook</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="text-slate-400 hover:text-slate-300 transition-colors">
                    <span class="sr-only">Instagram</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465C9.673 2.013 10.03 2 12.428 2h-.113zM12.314 4H12.3c-2.28 0-2.63.01-3.614.053-.9.04-1.398.195-1.758.334a2.91 2.91 0 00-1.08.704 2.91 2.91 0 00-.704 1.08c-.139.36-.294.858-.334 1.758-.044.984-.052 1.341-.052 3.658 0 2.335.008 2.692.052 3.676.04.9.195 1.398.334 1.758a2.9 2.9 0 00.704 1.08 2.9 2.9 0 001.08.704c.36.139.858.294 1.758.334.984.045 1.342.053 3.655.053 2.316 0 2.673-.008 3.658-.052.9-.04 1.398-.195 1.758-.334a2.91 2.91 0 001.08-.704 2.91 2.91 0 00.704-1.08c.139-.36.294-.858.334-1.758.045-.984.053-1.341.053-3.655 0-2.316-.008-2.673-.053-3.658-.04-.9-.195-1.398-.334-1.758a2.9 2.9 0 00-.704-1.08 2.91 2.91 0 00-1.08-.704c-.36-.139-.858-.294-1.758-.334-1.016-.045-1.332-.053-3.816-.053zM12.314 6.882a5.118 5.118 0 110 10.236 5.118 5.118 0 010-10.236zm0 1.8a3.318 3.318 0 100 6.637 3.318 3.318 0 000-6.637zm5.503-4.175a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            <div class="mt-8 md:mt-0 md:order-1">
                <p class="text-center text-base text-slate-400">&copy; {{ date('Y') }} {{ __('TripCaptain. All rights reserved.') }}</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileFilters() {
            const modal = document.getElementById('mobileFilters');
            modal.classList.toggle('hidden');
        }

        // Close mobile filters when clicking outside
        document.getElementById('mobileFilters')?.addEventListener('click', function(e) {
            if (e.target === this) {
                toggleMobileFilters();
            }
        });
    </script>
</body>
</html>
