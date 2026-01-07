<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $trip->title }} - {{ config('app.name', 'Travel Agency') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans text-slate-800 bg-slate-50">

    {{-- Navbar --}}
    <x-navbar />


    {{-- Hero Image Gallery --}}
    <div class="relative bg-slate-900 h-96 lg:h-[500px]">
        @if($trip->photos->count() > 0)
            <img src="{{ asset('storage/' . $trip->photos->first()->path) }}" alt="{{ $trip->title }}" class="w-full h-full object-cover opacity-80">
        @else
            <div class="w-full h-full bg-gradient-to-br from-indigo-600 to-purple-700"></div>
        @endif
        
        {{-- Overlay Info --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent">
            <div class="absolute bottom-0 left-0 right-0 p-8">
                <div class="max-w-7xl mx-auto">
                    <div class="flex items-center text-sm text-white/90 mb-3">
                        <a href="{{ route('trips.index') }}" class="hover:text-white transition-colors">{{ __('All Trips') }}</a>
                        <svg class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span>{{ $trip->title }}</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white mb-4 drop-shadow-lg">
                        {{ $trip->title }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-4 text-white">
                        <div class="flex items-center bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="font-semibold">{{ $trip->destination }}</span>
                        </div>
                        <div class="flex items-center bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-semibold">{{ $trip->duration }} {{ __('Days') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Main Column --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Description --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">{{ __('About This Trip') }}</h2>
                    @if($trip->description)
                        <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $trip->description }}</p>
                    @else
                        <p class="text-slate-400 italic">{{ __('No description available.') }}</p>
                    @endif
                </div>

                {{-- Photo Gallery --}}
                @if($trip->photos->count() > 1)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                        <h2 class="text-2xl font-bold text-slate-900 mb-6">{{ __('Photo Gallery') }}</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($trip->photos as $photo)
                                <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden group cursor-pointer">
                                    <img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $trip->title }}" class="w-full h-48 object-cover transform group-hover:scale-110 transition-transform duration-500">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Office Info --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">{{ __('Organized By') }}</h2>
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="h-16 w-16 rounded-xl bg-slate-100 flex items-center justify-center overflow-hidden border-2 border-slate-200">
                                @if($trip->office->logo_path)
                                    <img src="{{ asset('storage/' . $trip->office->logo_path) }}" alt="{{ $trip->office->name }}" class="h-full w-full object-cover">
                                @else
                                    <span class="text-2xl font-bold text-slate-400">{{ substr($trip->office->name, 0, 1) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-slate-900">{{ $trip->office->name }}</h3>
                            @if($trip->office->description)
                                <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $trip->office->description }}</p>
                            @endif
                            <a href="{{ route('offices.show', $trip->office) }}" class="inline-flex items-center mt-3 text-sm font-medium text-indigo-600 hover:text-indigo-700">
                                {{ __('View Office Profile') }}
                                <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">{{ __('Trip Details') }}</h3>
                    
                    {{-- Pricing --}}
                    <div class="mb-6 pb-6 border-b border-slate-200">
                        @php
                            $minPrice = $trip->inventories->flatMap->prices->min('price');
                            $maxPrice = $trip->inventories->flatMap->prices->max('price');
                        @endphp
                        <p class="text-sm text-slate-500 uppercase font-medium mb-1">{{ __('Price Range') }}</p>
                        @if($minPrice)
                            <p class="text-3xl font-bold text-slate-900">
                                ${{ number_format($minPrice, 2) }}
                                @if($maxPrice && $maxPrice != $minPrice)
                                    <span class="text-lg text-slate-500">- ${{ number_format($maxPrice, 2) }}</span>
                                @endif
                            </p>
                            <p class="text-xs text-slate-500 mt-1">{{ __('per person') }}</p>
                        @else
                            <p class="text-lg italic text-slate-400">{{ __('Contact for pricing') }}</p>
                        @endif
                    </div>

                    {{-- Availability --}}
                    <div class="mb-6 pb-6 border-b border-slate-200">
                        @php
                            $totalSeats = $trip->inventories->sum('available_seats');
                        @endphp
                        <p class="text-sm text-slate-500 uppercase font-medium mb-2">{{ __('Availability') }}</p>
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-2xl font-bold {{ $totalSeats > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $totalSeats > 0 ? $totalSeats . ' ' . __('seats available') : __('Sold Out') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Trip Dates (if available) --}}
                    @if($trip->inventories->count() > 0)
                        <div class="mb-6">
                            <p class="text-sm text-slate-500 uppercase font-medium mb-3">{{ __('Available Dates') }}</p>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @foreach($trip->inventories->take(5) as $inventory)
                                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $inventory->start_date->format('M d, Y') }}</p>
                                            <p class="text-xs text-slate-500">{{ $inventory->available_seats }} {{ __('seats left') }}</p>
                                        </div>
                                        @php
                                            $inventoryMinPrice = $inventory->prices->min('price');
                                        @endphp
                                        @if($inventoryMinPrice)
                                            <p class="text-sm font-bold text-indigo-600">${{ number_format($inventoryMinPrice, 2) }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- CTA Button --}}
                    <div class="space-y-3">
                        @if($trip->inventories->where('available_seats', '>', 0)->count() > 0)
                            @php
                                $firstAvailableInventory = $trip->inventories->where('available_seats', '>', 0)->first();
                            @endphp
                            <a href="{{ route('booking.create', $firstAvailableInventory) }}" 
                               class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-6 rounded-xl transition-all transform hover:scale-105 shadow-lg hover:shadow-xl text-center">
                                {{ __('Book Now') }}
                            </a>
                        @else
                            <button disabled 
                                    class="w-full bg-gray-400 text-white font-bold py-4 px-6 rounded-xl cursor-not-allowed">
                                {{ __('Fully Booked') }}
                            </button>
                        @endif
                        <a href="{{ route('offices.show', $trip->office) }}" class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-3 px-6 rounded-xl transition-all">
                            {{ __('Contact Office') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Trips --}}
        @php
            $relatedTrips = \App\Models\Trip::where('status', 'active')
                ->where('id', '!=', $trip->id)
                ->where(function($q) use ($trip) {
                    $q->where('destination', $trip->destination)
                      ->orWhere('office_id', $trip->office_id);
                })
                ->with(['office', 'photos', 'inventories.prices'])
                ->take(3)
                ->get();
        @endphp

        @if($relatedTrips->count() > 0)
            <div class="mt-16">
                <h2 class="text-3xl font-bold text-slate-900 mb-8">{{ __('You Might Also Like') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($relatedTrips as $relatedTrip)
                        <div class="group relative bg-white rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-300 border border-slate-100 transform hover:-translate-y-1">
                            <div class="relative aspect-w-16 aspect-h-9 bg-slate-200 overflow-hidden h-48">
                                @if($relatedTrip->photos->count() > 0)
                                    <img src="{{ asset('storage/' . $relatedTrip->photos->first()->path) }}" alt="{{ $relatedTrip->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 bg-gradient-to-br from-slate-100 to-slate-200">
                                        <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-indigo-600">
                                    {{ $relatedTrip->duration }} Days
                                </div>
                            </div>

                            <div class="p-5">
                                <p class="text-xs font-semibold mb-2 text-indigo-600">{{ $relatedTrip->office->name }}</p>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors line-clamp-2 mb-2">
                                    <a href="{{ route('trips.show', $relatedTrip) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $relatedTrip->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-slate-600 flex items-center">
                                    <svg class="h-4 w-4 mr-1.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $relatedTrip->destination }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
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

</body>
</html>
