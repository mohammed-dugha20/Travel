@php
    $settings = \App\Models\LandingPageSetting::first();

    // Default values if no settings record exists
    $heroTitle = $settings?->hero_title ?? 'Navigate Corporate Travel Like a Captain.';
    $heroSubtitle = $settings?->hero_subtitle ?? 'Streamline bookings, automate payments, and gain powerful insights. The all-in-one platform designed for modern travel agencies and corporate clients.';
    $heroCtaText = $settings?->hero_cta_text ?? 'Start Free Trial';
    $heroCtaUrl = $settings?->hero_cta_url ?? '#';

    $features = $settings?->features ?? [
        [
            'title' => 'Unified Payments',
            'description' => 'Handle deposits, full payments, and automated invoicing in one secure system.',
            'icon' => 'card', // Simplified for now
        ],
        [
            'title' => 'One-Click Booking',
            'description' => 'Instantly generate itineraries and manage reservations without switching tabs.',
            'icon' => 'cursor-click',
        ],
        [
            'title' => 'Real-time Analytics',
            'description' => 'Track performance with detailed dashboards for both agencies and corporate partners.',
            'icon' => 'chart-bar',
        ],
    ];

    $stats = $settings?->stats ?? [
        ['value' => '500+', 'label' => 'Agencies Onboarded'],
        ['value' => '10k+', 'label' => 'Trips Managed'],
        ['value' => '$50M+', 'label' => 'Transactions Processed'],
        ['value' => '99.9%', 'label' => 'Uptime Guarantee'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"
    class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trip Captain - Corporate Travel Management Simplified</title>
    <meta name="description"
        content="Streamline your B2B travel operations with Trip Captain. Unified payments, automated bookings, and powerful analytics.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: "#eff6ff",
                            100: "#dbeafe",
                            200: "#bfdbfe",
                            300: "#93c5fd",
                            400: "#60a5fa",
                            500: "#3b82f6",
                            600: "#2563eb",
                            700: "#1d4ed8",
                            800: "#1e40af",
                            900: "#1e3a8a",
                            950: "#172554",
                        },
                    },
                    fontFamily: {
                        sans: ["Inter", "system-ui", "sans-serif"],
                    },
                    animation: {
                        "fade-in-up": "fadeInUp 0.8s ease-out forwards",
                        "blob": "blob 7s infinite",
                    },
                    keyframes: {
                        fadeInUp: {
                            "0%": { opacity: "0", transform: "translateY(20px)" },
                            "100%": { opacity: "1", transform: "translateY(0)" },
                        },
                        blob: {
                            "0%": { transform: "translate(0px, 0px) scale(1)" },
                            "33%": { transform: "translate(30px, -50px) scale(1.1)" },
                            "66%": { transform: "translate(-20px, 20px) scale(0.9)" },
                            "100%": { transform: "translate(0px, 0px) scale(1)" },
                        }
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="antialiased bg-slate-50 text-slate-900 overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <span class="bg-brand-600 text-white p-2 rounded-lg font-bold text-xl">TC</span>
                    <span class="font-bold text-2xl tracking-tight text-slate-900">{{ __('Trip Captain') }}</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#features"
                        class="text-slate-600 hover:text-brand-600 font-medium transition">{{ __('Features') }}</a>
                    <a href="#solutions"
                        class="text-slate-600 hover:text-brand-600 font-medium transition">{{ __('Solutions') }}</a>
                    <a href="#pricing"
                        class="text-slate-600 hover:text-brand-600 font-medium transition">{{ __('Pricing') }}</a>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Home Link for Authenticated Users -->
                    @auth
                        <a href="{{ url('/home') }}"
                            class="font-semibold text-slate-600 hover:text-brand-600 transition">{{ __('Home') }}</a>
                    @endauth

                    <!-- Office Panel Links -->
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('filament.office.auth.login') }}"
                            class="font-semibold text-slate-600 hover:text-brand-600 transition">{{ __('Office Login') }}</a>
                        <a href="{{ route('office.register') }}"
                            class="font-semibold text-brand-600 hover:text-brand-700 transition">{{ __('Join as Office') }}</a>
                    </div>

                    <a href="#contact"
                        class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-full shadow-lg hover:shadow-brand-500/30 transition-all transform hover:-translate-y-0.5">{{ __('Get Started') }}</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">

                <!-- Hero Content -->
                <div class="lg:col-span-6 text-center lg:text-left mb-12 lg:mb-0 relative z-10">
                    <span
                        class="inline-block py-1 px-3 rounded-full bg-brand-100 text-brand-700 text-sm font-semibold mb-6 animate-fade-in-up"
                        style="animation-delay: 0.1s;">{{ __('Next-Gen B2B Travel Management') }}</span>
                    <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-slate-900 mb-6 leading-tight animate-fade-in-up"
                        style="animation-delay: 0.2s;">
                        {!! nl2br(e($heroTitle)) !!}
                    </h1>
                    <p class="text-xl text-slate-600 mb-8 animate-fade-in-up leading-relaxed"
                        style="animation-delay: 0.3s;">
                        {{ $heroSubtitle }}
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 animate-fade-in-up"
                        style="animation-delay: 0.4s;">
                        <a href="{{ $heroCtaUrl }}"
                            class="bg-brand-600 hover:bg-brand-700 text-white font-bold text-lg px-8 py-4 rounded-full shadow-xl hover:shadow-brand-500/40 transition-all transform hover:-translate-y-1">{{ $heroCtaText }}</a>
                        <a href="{{ route('office.register') }}"
                            class="bg-white hover:bg-slate-50 text-slate-700 font-bold text-lg px-8 py-4 rounded-full border border-slate-200 shadow-md hover:shadow-lg transition-all">{{ __('Become a Partner') }}</a>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="lg:col-span-6 relative animate-fade-in-up" style="animation-delay: 0.5s;">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white/50">
                        <div
                            class="absolute inset-0 bg-gradient-to-tr from-brand-600/20 to-transparent mix-blend-overlay z-10">
                        </div>
                        <img src="{{ asset('images/hero_travel_b2b.png') }}" alt="Corporate Travel Management"
                            class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700">
                    </div>

                    <!-- Floating Badge -->
                    <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-xl shadow-xl border border-slate-100 animate-bounce"
                        style="animation-duration: 3s;">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 p-2 rounded-full">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-slate-900">Verified Partner</div>
                                <div class="text-xs text-slate-500">Trusted by 500+ Agencies</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Background Blobs -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div
                class="absolute top-0 right-0 w-[800px] h-[800px] bg-brand-100/50 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-blue-100/50 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
            </div>
        </div>
    </div>

    <!-- UI Core Features Grid -->
    <div id="features" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">{{ __('Everything you need to scale') }}
                </h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                    {{ __('Powerful tools built directly into your workflow to save time and reduce errors.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($features as $feature)
                    <div
                        class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-xl hover:shadow-brand-500/10 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-brand-100 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <!-- Simplified Icon logic: In a real app, you might use dynamic components or SVG paths stored in DB -->
                            <svg class="w-7 h-7 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $feature['title'] ?? 'Feature Title' }}</h3>
                        <p class="text-slate-600">{{ $feature['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Stats/Trust Section -->
    <div class="py-20 bg-brand-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                @foreach($stats as $stat)
                    <div>
                        <div class="text-4xl font-extrabold text-brand-400 mb-2">{{ $stat['value'] ?? '0' }}</div>
                        <div class="text-brand-100 font-medium">{{ $stat['label'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <span class="text-2xl font-bold text-white mb-4 block">{{ __('Trip Captain') }}</span>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        {{ __('Empowering travel agencies with the tools they need to succeed in a digital world.') }}
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">{{ __('Product') }}</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('Features') }}</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('Pricing') }}</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('API') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">{{ __('Company') }}</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('About Us') }}</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('Careers') }}</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('Contact') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">{{ __('Legal') }}</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('Privacy') }}</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('Terms') }}</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">{{ __('Security') }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} Trip Captain. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-slate-500 hover:text-white transition"><span
                            class="sr-only">Twitter</span><svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84">
                            </path>
                        </svg></a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>