<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $office->name }} - {{ config('app.name', 'Travel Agency') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans text-slate-800 bg-slate-50">

    {{-- Navbar --}}
    <x-navbar />


    {{-- Cover Image & Header --}}
    <div class="relative bg-slate-900 h-64 sm:h-80 lg:h-96">
        @if($office->cover_image_path)
            <img src="{{ asset('storage/' . $office->cover_image_path) }}" alt="{{ $office->name }} cover" class="w-full h-full object-cover opacity-70">
        @else
            <div class="w-full h-full bg-gradient-to-br from-indigo-600 to-purple-700"></div>
        @endif
        
        {{-- Office Logo & Name Overlay --}}
        <div class="absolute bottom-0 left-0 right-0 transform translate-y-1/2">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-end space-x-5">
                    <div class="flex-shrink-0">
                        <div class="relative h-24 w-24 sm:h-32 sm:w-32 rounded-2xl bg-white shadow-xl border-4 border-white overflow-hidden">
                            @if($office->logo_path)
                                <img src="{{ asset('storage/' . $office->logo_path) }}" alt="{{ $office->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600">
                                    <span class="text-4xl font-bold text-white">{{ substr($office->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex-1 min-w-0 pb-5">
                        <h1 class="text-2xl sm:text-3xl font-bold text-white drop-shadow-lg">{{ $office->name }}</h1>
                        <div class="mt-2 flex flex-wrap items-center gap-3">
                            @if($reviewsCount > 0)
                                <div class="flex items-center bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="h-4 w-4 {{ $i <= round($averageRating) ? 'text-yellow-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="ml-2 text-sm font-semibold text-slate-700">{{ number_format($averageRating, 1) }}</span>
                                    <span class="ml-1 text-sm text-slate-500">({{ $reviewsCount }})</span>
                                </div>
                            @endif
                            @if($office->established_at)
                                <span class="bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm text-slate-700">
                                    {{ __('Est.') }} {{ $office->established_at->format('Y') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20 sm:mt-24 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Main Column --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- About Section --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">{{ __('About') }}</h2>
                    @if($office->description)
                        <p class="text-slate-600 leading-relaxed">{{ $office->description }}</p>
                    @else
                        <p class="text-slate-400 italic">{{ __('No description available.') }}</p>
                    @endif
                    
                    @if($office->address)
                        <div class="mt-6 flex items-start">
                            <svg class="h-5 w-5 text-slate-400 mt-0.5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-slate-600">{{ $office->address }}</span>
                        </div>
                    @endif

                    {{-- Stats --}}
                    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div class="bg-slate-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-indigo-600">{{ $totalTripsCount }}</div>
                            <div class="text-sm text-slate-600 mt-1">{{ __('Active Trips') }}</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 text-center">
                            <div class="text-3xl font-bold text-indigo-600">{{ $reviewsCount }}</div>
                            <div class="text-sm text-slate-600 mt-1">{{ __('Reviews') }}</div>
                        </div>
                        @if($reviewsCount > 0)
                            <div class="bg-slate-50 rounded-xl p-4 text-center">
                                <div class="text-3xl font-bold text-indigo-600">{{ number_format($averageRating, 1) }}</div>
                                <div class="text-sm text-slate-600 mt-1">{{ __('Avg Rating') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Latest Trips Section --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-slate-900">{{ __('Latest Trips') }}</h2>
                        @if($totalTripsCount > 6)
                            <a href="{{ route('trips.index', ['office_id' => $office->id]) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">{{ __('View all') }} &rarr;</a>
                        @endif
                    </div>

                    @if($office->trips->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($office->trips as $trip)
                                <div class="group relative bg-slate-50 rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300 border border-slate-100">
                                    <div class="aspect-w-16 aspect-h-9 bg-slate-200 overflow-hidden h-48">
                                        @if($trip->photos->count() > 0)
                                            <img src="{{ asset('storage/' . $trip->photos->first()->path) }}" alt="{{ $trip->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400 bg-slate-100">
                                                <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-xs font-semibold text-indigo-600">
                                            {{ $trip->duration }} {{ __('Days') }}
                                        </div>
                                    </div>

                                    <div class="p-4">
                                        <h3 class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors line-clamp-1">
                                            {{ $trip->title }}
                                        </h3>
                                        <p class="text-sm text-slate-500 mt-1 flex items-center">
                                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ $trip->destination }}
                                        </p>
                                        
                                        <div class="mt-4 flex items-center justify-between">
                                            <div>
                                                @php
                                                    $minPrice = $trip->inventories->flatMap->prices->min('price');
                                                @endphp
                                                @if($minPrice)
                                                    <p class="text-sm font-bold text-slate-900">${{ number_format($minPrice, 2) }}</p>
                                                @else
                                                    <p class="text-xs italic text-slate-400">{{ __('Price varies') }}</p>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                @php
                                                    $totalSeats = $trip->inventories->sum('available_seats');
                                                @endphp
                                                <p class="text-xs font-semibold {{ $totalSeats > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $totalSeats > 0 ? $totalSeats . ' ' . __('seats') : __('Sold Out') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 bg-slate-50 rounded-xl border-2 border-dashed border-slate-200">
                            <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-slate-900">{{ __('No trips available') }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ __("This office hasn't posted any trips yet.") }}</p>
                        </div>
                    @endif
                </div>

                {{-- Reviews Section --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">{{ __('Reviews') }}</h2>

                    @if($office->reviewsReceived->count() > 0)
                        <div class="space-y-6">
                            @foreach($office->reviewsReceived as $review)
                                <div class="border-b border-slate-100 pb-6 last:border-0 last:pb-0">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-center space-x-3">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                                <span class="text-sm font-bold text-white">{{ substr($review->reviewer->name ?? 'A', 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-900">{{ $review->reviewer->name ?? 'Anonymous' }}</p>
                                                <p class="text-sm text-slate-500">{{ $review->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($review->comment)
                                        <p class="mt-3 text-slate-600 leading-relaxed">{{ $review->comment }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 bg-slate-50 rounded-xl border-2 border-dashed border-slate-200">
                            <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-slate-900">{{ __('No reviews yet') }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ __('Be the first to review this office.') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sticky top-20">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">{{ __('Contact Information') }}</h3>
                    
                    @if($office->contacts->count() > 0)
                        <div class="space-y-4">
                            @foreach($office->contacts->groupBy('type') as $type => $contacts)
                                <div>
                                    <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">{{ ucfirst($type) }}</h4>
                                    <div class="space-y-2">
                                        @foreach($contacts as $contact)
                                            <div class="flex items-start">
                                                @if($type === 'phone')
                                                    <svg class="h-5 w-5 text-indigo-600 mr-3 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                    </svg>
                                                @elseif($type === 'email')
                                                    <svg class="h-5 w-5 text-indigo-600 mr-3 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                @else
                                                    <svg class="h-5 w-5 text-indigo-600 mr-3 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                                    </svg>
                                                @endif
                                                <div class="flex-1">
                                                    @if($contact->label)
                                                        <p class="text-xs text-slate-500">{{ $contact->label }}</p>
                                                    @endif
                                                    <p class="text-sm text-slate-900 font-medium break-all">{{ $contact->value }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <p class="mt-2 text-sm text-slate-500">{{ __('No contact information available.') }}</p>
                        </div>
                    @endif
                </div>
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
                        <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="text-slate-400 hover:text-slate-300">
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
