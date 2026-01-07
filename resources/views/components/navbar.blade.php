{{-- Navbar Component --}}
@if(!isset($alpineLoaded))
    @php $alpineLoaded = true; @endphp
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endif

<div x-data="{ mobileMenuOpen: false }">
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo and Primary Nav --}}
                <div class="flex">
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                            @auth('web')
                                @if(auth()->user()->office && auth()->user()->office->logo_path)
                                    <div
                                        class="h-10 w-10 rounded-full overflow-hidden border-2 border-indigo-100 group-hover:border-indigo-300 transition-colors">
                                        <img src="{{ asset('storage/' . auth()->user()->office->logo_path) }}"
                                            alt="{{ auth()->user()->office->name }}" class="h-full w-full object-cover">
                                    </div>
                                    <span class="font-bold text-xl text-slate-900 hidden sm:block">
                                        {{ auth()->user()->office->name }}
                                    </span>
                                @else
                                    <span class="font-bold text-2xl text-indigo-600 tracking-tight">
                                        Trip<span class="text-slate-900">Captain</span>
                                    </span>
                                @endif
                            @else
                                <span class="font-bold text-2xl text-indigo-600 tracking-tight">
                                    Trip<span class="text-slate-900">Captain</span>
                                </span>
                            @endauth
                        </a>
                    </div>

                    {{-- Desktop Navigation Links --}}
                    <div class="hidden md:ms-8 md:flex md:gap-1">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all
                                  {{ request()->routeIs('home') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }}">
                            <svg class="w-4 h-4 me-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            {{ __('Home') }}
                        </a>
                        <a href="{{ route('home') }}#offices"
                            class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all text-slate-600 hover:text-indigo-600 hover:bg-slate-50">
                            <svg class="w-4 h-4 me-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            {{ __('Offices') }}
                        </a>
                        <a href="{{ route('trips.index') }}"
                            class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all
                                  {{ request()->routeIs('trips.*') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }}">
                            <svg class="w-4 h-4 me-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ __('Trips') }}
                        </a>
                    </div>
                </div>

                {{-- Secondary Nav & Actions --}}
                <div class="flex items-center gap-4">
                    {{-- Language Switcher --}}
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open"
                            class="flex items-center gap-1 px-2 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <span>
                                @if(app()->getLocale() == 'ar') 🇸🇦
                                @elseif(app()->getLocale() == 'km') 🇰🇭
                                @else 🇺🇸
                                @endif
                            </span>
                            <span class="hidden sm:inline-block uppercase">{{ app()->getLocale() }}</span>
                            <svg class="w-4 h-4 text-slate-400" :class="{ 'rotate-180': open }" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        {{-- Dropdown --}}
                        <div x-show="open" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="absolute end-0 mt-2 w-32 rounded-lg shadow-lg bg-white/95 backdrop-blur-md ring-1 ring-black ring-opacity-5 overflow-hidden z-50 transform origin-top-right text-left rtl:text-right"
                            style="display: none;">
                            <div class="py-1">
                                <a href="{{ route('lang.switch', 'en') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 {{ app()->getLocale() == 'en' ? 'bg-indigo-50 text-indigo-600' : '' }}">
                                    🇺🇸 English
                                </a>
                                <a href="{{ route('lang.switch', 'ar') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 {{ app()->getLocale() == 'ar' ? 'bg-indigo-50 text-indigo-600' : '' }}">
                                    🇸🇦 العربية
                                </a>
                                <a href="{{ route('lang.switch', 'km') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 {{ app()->getLocale() == 'km' ? 'bg-indigo-50 text-indigo-600' : '' }}">
                                    🇰🇭 ភាសាខ្មែរ
                                </a>
                            </div>
                        </div>
                    </div>
                    @auth('web')
                        {{-- Authenticated User Menu --}}
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open"
                                class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                @if(auth()->user()->office && auth()->user()->office->logo_path)
                                    <div class="h-8 w-8 rounded-full overflow-hidden border-2 border-slate-200">
                                        <img src="{{ asset('storage/' . auth()->user()->office->logo_path) }}"
                                            alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                                    </div>
                                @else
                                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <span class="text-sm font-semibold text-indigo-600">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </span>
                                    </div>
                                @endif
                                <span class="hidden sm:block">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            {{-- Dropdown Menu --}}
                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                class="absolute end-0 mt-2 w-56 rounded-lg shadow-lg bg-white/95 backdrop-blur-md ring-1 ring-black ring-opacity-5 overflow-hidden"
                                style="display: none;">
                                <div class="px-4 py-3 border-b border-slate-100">
                                    <p class="text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                                    @if(auth()->user()->office)
                                        <p class="text-xs text-indigo-600 mt-1 font-medium">{{ auth()->user()->office->name }}
                                        </p>
                                    @endif
                                </div>
                                <div class="py-1">
                                    <a href="{{ url('/office') }}"
                                        class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                                        <svg class="w-4 h-4 me-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                        </svg>
                                        {{ __('Dashboard') }}
                                    </a>
                                    <a href="{{ url('/office/edit-office-profile') }}"
                                        class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                                        <svg class="w-4 h-4 me-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        {{ __('Profile') }}
                                    </a>
                                </div>
                                <div class="border-t border-slate-100">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4 me-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            {{ __('Sign Out') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Guest Actions --}}
                        <div class="hidden sm:flex items-center gap-3">
                            <a href="{{ url('/office/login') }}"
                                class="text-slate-600 hover:text-indigo-600 text-sm font-medium transition-colors">
                                {{ __('Office Login') }}
                            </a>
                            <a href="{{ route('office.register') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-sm hover:shadow-md">
                                <svg class="w-4 h-4 me-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                                {{ __('Sign Up') }}
                            </a>
                        </div>
                    @endauth

                    {{-- Mobile Menu Button --}}
                    <div class="md:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                            class="inline-flex items-center justify-center p-2 rounded-md text-slate-600 hover:text-indigo-600 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 transition-colors">
                            <span class="sr-only">Open main menu</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
            class="md:hidden border-t border-slate-200 bg-white" style="display: none;">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }} transition-colors">
                    Home
                </a>
                <a href="{{ route('home') }}#offices"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-600 hover:text-indigo-600 hover:bg-slate-50 transition-colors">
                    Offices
                </a>
                <a href="{{ route('trips.index') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('trips.*') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }} transition-colors">
                    Trips
                </a>
            </div>

            @auth('web')
                <div class="pt-4 pb-3 border-t border-slate-200">
                    <div class="flex items-center px-5">
                        @if(auth()->user()->office && auth()->user()->office->logo_path)
                            <div class="h-10 w-10 rounded-full overflow-hidden border-2 border-slate-200">
                                <img src="{{ asset('storage/' . auth()->user()->office->logo_path) }}"
                                    alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                            </div>
                        @else
                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-lg font-semibold text-indigo-600">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </div>
                        @endif
                        <div class="ml-3">
                            <div class="text-base font-medium text-slate-900">{{ auth()->user()->name }}</div>
                            <div class="text-sm text-slate-500">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="mt-3 px-2 space-y-1">
                        <a href="{{ url('/office') }}"
                            class="block px-3 py-2 rounded-md text-base font-medium text-slate-600 hover:text-indigo-600 hover:bg-slate-50 transition-colors">
                            Dashboard
                        </a>
                        <a href="{{ url('/office/edit-office-profile') }}"
                            class="block px-3 py-2 rounded-md text-base font-medium text-slate-600 hover:text-indigo-600 hover:bg-slate-50 transition-colors">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50 transition-colors">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Mobile Language Switcher --}}
                <div class="pt-4 pb-3 border-t border-slate-200 px-2 space-y-1">
                    <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Language</p>
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium {{ app()->getLocale() == 'en' ? 'text-indigo-600 bg-indigo-50' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }} transition-colors">
                        🇺🇸 English
                    </a>
                    <a href="{{ route('lang.switch', 'ar') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium {{ app()->getLocale() == 'ar' ? 'text-indigo-600 bg-indigo-50' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }} transition-colors">
                        🇸🇦 العربية
                    </a>
                    <a href="{{ route('lang.switch', 'km') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium {{ app()->getLocale() == 'km' ? 'text-indigo-600 bg-indigo-50' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }} transition-colors">
                        🇰🇭 ភាសាខ្មែរ
                    </a>
                </div>
            @else
                <div class="pt-4 pb-3 border-t border-slate-200 px-2 space-y-1">
                    <a href="{{ url('/office/login') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-slate-600 hover:text-indigo-600 hover:bg-slate-50 transition-colors">
                        Office Login
                    </a>
                    <a href="{{ route('office.register') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                        Sign Up
                    </a>
                </div>
            @endauth
        </div>
    </nav>
</div>