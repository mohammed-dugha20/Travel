<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Travel Agency') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans text-slate-800 bg-slate-50">

    {{-- Navbar --}}
    <x-navbar />


   {{-- Hero Section --}}
    <div class="relative bg-white flex flex-col lg:flex-row lg:min-h-[85vh] overflow-hidden">
        {{-- Text Section --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center py-12 px-4 sm:px-6 lg:py-16 lg:px-8 z-10 bg-white">
            <div class="max-w-xl w-full">
                <div class="text-center lg:text-start">
                    <h1 class="text-4xl tracking-tight font-extrabold text-slate-900 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">{{ __('Draft your next') }}</span>
                        <span class="block text-indigo-600 xl:inline">{{ __('adventure today') }}</span>
                    </h1>
                    <p class="mt-3 text-base text-slate-500 sm:mt-5 sm:text-lg md:mt-5 md:text-xl">
                        {{ __('Discover curated trips from top-rated offices. Whether it\'s a weekend getaway or a month-long expedition, we have the perfect itinerary for you.') }}
                    </p>

                    {{-- Search Box --}}
                    <div class="mt-8 sm:mt-10 sm:flex sm:justify-center lg:justify-start">
                        <div class="relative rounded-md shadow-sm min-w-[300px]">
                            <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" name="search" id="search"
                                class="focus:ring-indigo-500 focus:border-indigo-500 block w-full ps-10 sm:text-sm border-slate-300 rounded-md py-3 bg-slate-50"
                                placeholder="{{ __('Where do you want to go?') }}">
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ms-3">
                            <button type="button"
                                class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-3 md:text-lg transition-all">
                                {{ __('Search') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Image Section --}}
        <div class="relative w-full h-64 sm:h-72 md:h-96 lg:h-auto lg:w-1/2">
            <img class="absolute inset-0 w-full h-full object-cover"
                src="{{ asset('images/hero.png') }}"
                alt="Travel landscape">
        </div>
    </div>
    {{-- Feature: Offices Grid --}}
    <div id="offices" class="bg-slate-50 py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base font-semibold text-indigo-600 tracking-wide uppercase">{{ __('Trusted Partners') }}</h2>
                <p class="mt-1 text-4xl font-extrabold text-slate-900 sm:text-5xl sm:tracking-tight lg:text-6xl">{{ __('Top Offices') }}</p>
                <p class="max-w-xl mt-5 mx-auto text-xl text-slate-500">{{ __('Explore trips from our verified travel partners.') }}
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @forelse($offices as $office)
                    <div
                        class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow duration-300 group">
                        <div class="p-6 text-center">
                            <div
                                class="mx-auto h-24 w-24 rounded-full bg-slate-100 flex items-center justify-center mb-4 overflow-hidden border-2 border-slate-100 group-hover:border-indigo-100 transition-colors">
                                @if($office->logo_path)
                                    <img src="{{ asset('storage/' . $office->logo_path) }}" alt="{{ $office->name }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <span class="text-3xl font-bold text-slate-400">{{ substr($office->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <h3 class="text-lg font-medium text-slate-900">{{ $office->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500 line-clamp-2">
                                {{ $office->description ?? __('Providing excellent travel experiences.') }}
                            </p>
                            <div class="mt-4">
                                <a href="{{ route('offices.show', $office) }}"
                                    class="text-sm font-medium text-indigo-600 hover:text-indigo-500">{{ __('View Profile') }}
                                    &rarr;</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10">
                        <p class="text-slate-500">{{ __('No offices found at the moment. Please check back later.') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Feature: Trips Grid --}}
    <div id="trips" class="bg-white py-16 sm:py-24 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:items-center md:justify-between">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ __('Latest Trips') }}</h2>
                    <p class="mt-3 text-lg text-slate-500">{{ __('Book your seat for upcoming adventures.') }}</p>
                </div>
                <div class="mt-4 flex md:mt-0">
                    <a href="{{ route('trips.index') }}"
                        class="hidden sm:block ms-3 px-4 py-2 border border-slate-300 rounded-md shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('View all trips') }}
                    </a>
                </div>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                @forelse($trips as $trip)
                    <div
                        class="group relative bg-slate-50 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 border border-slate-100">
                        <div
                            class="aspect-w-16 aspect-h-9 bg-slate-200 group-hover:opacity-90 transition-opacity overflow-hidden h-64">
                            @if($trip->photos->count() > 0)
                                <img src="{{ asset('storage/' . $trip->photos->first()->path) }}" alt="{{ $trip->title }}"
                                    class="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 bg-slate-100">
                                    <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div
                                class="absolute top-4 end-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-indigo-600 shadow-sm">
                                {{ $trip->duration }} {{ __('Days') }}
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-sm font-medium mb-1">
                                        <a href="{{ route('offices.show', $trip->office) }}"
                                            class="text-indigo-600 hover:text-indigo-700 hover:underline">
                                            {{ $trip->office->name ?? __('Unknown Office') }}
                                        </a>
                                    </p>
                                    <h3
                                        class="mt-1 text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">
                                        <a href="{{ route('trips.show', $trip) }}">
                                            <span class="absolute inset-0"></span>
                                            {{ $trip->title }}
                                        </a>
                                    </h3>
                                    <p class="text-sm text-slate-500 mt-1 flex items-center">
                                        <svg class="h-4 w-4 me-1 text-slate-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $trip->destination }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                                <div>
                                    @php
                                        // Simple logic to find the lowest price
                                        $minPrice = $trip->inventories->flatMap->prices->min('price');
                                    @endphp
                                    <p class="text-xs text-slate-500 uppercase font-medium">{{ __('Starting from') }}</p>
                                    <p class="text-lg font-bold text-slate-900">
                                        @if($minPrice)
                                            ${{ number_format($minPrice, 2) }}
                                        @else
                                            <span class="text-sm italic text-slate-400">{{ __('Price varies') }}</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="text-end">
                                    @php
                                        $totalSeats = $trip->inventories->sum('available_seats');
                                    @endphp
                                    <p class="text-xs text-slate-500 uppercase font-medium">{{ __('Availability') }}</p>
                                    <p
                                        class="text-sm font-semibold {{ $totalSeats > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $totalSeats > 0 ? $totalSeats . ' ' . __('seats left') : __('Sold Out') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full text-center py-20 bg-slate-50 rounded-xl border-2 border-dashed border-slate-200">
                        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-slate-900">{{ __('No trips available') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Check back soon for new adventures.') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10 sm:hidden">
                <a href="{{ route('trips.index') }}"
                    class="block w-full px-4 py-3 border border-slate-300 rounded-md shadow-sm text-center text-sm font-medium text-slate-700 bg-white hover:bg-slate-50">{{ __('View all trips') }}</a>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-slate-900">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 md:flex md:items-center md:justify-between lg:px-8">
            <div class="flex justify-center space-x-6 md:order-2">
                <a href="#" class="text-slate-400 hover:text-slate-300">
                    <span class="sr-only">Facebook</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="text-slate-400 hover:text-slate-300">
                    <span class="sr-only">Instagram</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465C9.673 2.013 10.03 2 12.428 2h-.113zM12.314 4H12.3c-2.28 0-2.63.01-3.614.053-.9.04-1.398.195-1.758.334a2.91 2.91 0 00-1.08.704 2.91 2.91 0 00-.704 1.08c-.139.36-.294.858-.334 1.758-.044.984-.052 1.341-.052 3.658 0 2.335.008 2.692.052 3.676.04.9.195 1.398.334 1.758a2.9 2.9 0 00.704 1.08 2.9 2.9 0 001.08.704c.36.139.858.294 1.758.334.984.045 1.342.053 3.655.053 2.316 0 2.673-.008 3.658-.052.9-.04 1.398-.195 1.758-.334a2.91 2.91 0 001.08-.704 2.91 2.91 0 00.704-1.08c.139-.36.294-.858.334-1.758.045-.984.053-1.341.053-3.655 0-2.316-.008-2.673-.053-3.658-.04-.9-.195-1.398-.334-1.758a2.9 2.9 0 00-.704-1.08 2.91 2.91 0 00-1.08-.704c-.36-.139-.858-.294-1.758-.334-1.016-.045-1.332-.053-3.816-.053zM12.314 6.882a5.118 5.118 0 110 10.236 5.118 5.118 0 010-10.236zm0 1.8a3.318 3.318 0 100 6.637 3.318 3.318 0 000-6.637zm5.503-4.175a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            <div class="mt-8 md:mt-0 md:order-1">
                <p class="text-center text-base text-slate-400">&copy; {{ date('Y') }} TripCaptain. {{ __('All rights reserved.') }}
                </p>
            </div>
        </div>
    </footer>

</body>

</html>