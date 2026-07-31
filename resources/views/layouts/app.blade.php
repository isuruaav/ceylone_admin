<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO --}}
    <title>@yield('seo_title', 'Ceylon Chronicles Tours – Private Luxury Tours in Sri Lanka')</title>
    <meta name="description" content="@yield('seo_description', 'Explore Sri Lanka with a private chauffeur from just $85 per day.')">
    <meta name="keywords" content="@yield('seo_keywords', 'Sri Lanka private tours, luxury tours Sri Lanka')">
    <meta name="author" content="Ceylon Chronicles Tours">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('seo_url', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Ceylon Chronicles Tours">
    <meta property="og:title" content="@yield('seo_title', 'Ceylon Chronicles Tours')">
    <meta property="og:description" content="@yield('seo_description', 'Private luxury tours in Sri Lanka.')">
    <meta property="og:url" content="@yield('seo_url', url()->current())">
    <meta property="og:image" content="@yield('seo_image', asset('images/og-home.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="en_US">

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('seo_title', 'Ceylon Chronicles Tours')">
    <meta name="twitter:description" content="@yield('seo_description', 'Private luxury tours in Sri Lanka.')">
    <meta name="twitter:image" content="@yield('seo_image', asset('images/og-home.jpg'))">

    {{-- Geo --}}
    <meta name="geo.region" content="LK-1">
    <meta name="geo.placename" content="Colombo, Sri Lanka">
    <meta name="geo.position" content="6.927079;79.861244">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <meta name="theme-color" content="#1a4a2e">

    {{-- Schema.org --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "TravelAgency",
        "name": "Ceylon Chronicles Tours",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/logo.png') }}",
        "description": "Private luxury tours in Sri Lanka from $85 per day.",
        "address": { "@@type": "PostalAddress", "addressLocality": "Colombo", "addressCountry": "LK" },
        "priceRange": "$85 - $$$",
        "areaServed": { "@@type": "Country", "name": "Sri Lanka" },
        "aggregateRating": { "@@type": "AggregateRating", "ratingValue": "4.9", "reviewCount": "10000" }
    }
    </script>

    {{-- Performance --}}
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Styles & Fonts --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Signika+Negative:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <script src="{{ asset('js/tailwind.config.js') }}"></script>

    @stack('head')
</head>
<body class="bg-white">

{{-- ========== NAVIGATION ========== --}}
@php
$navLinks = [
    ['route' => 'home',     'label' => 'Home',     'icon' => 'fa-home'],
    ['route' => 'about',    'label' => 'About Us',  'icon' => 'fa-info-circle'],
    ['route' => 'services', 'label' => 'Services',  'icon' => 'fa-concierge-bell'],
    ['route' => 'luxury',   'label' => 'Luxury',    'icon' => 'fa-gem'],
    ['route' => 'faq',      'label' => 'FAQ',       'icon' => 'fa-question-circle'],
];
$currentRoute = request()->route()?->getName() ?? 'home';
@endphp

<nav class="fixed top-0 z-50 w-full transition-all duration-500" id="main-nav" aria-label="Main navigation">
    <div class="absolute inset-0 transition-all duration-500 border-b shadow-2xl bg-white/80 backdrop-blur-xl border-white/20" id="nav-bg"></div>

    <div class="relative px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}"
                class="relative z-10 flex items-center space-x-3 group"
                aria-label="Ceylon Chronicles Tours Homepage">
                <div class="w-[80px] h-[80px] sm:w-[90px] sm:h-[90px] relative">
                    <div class="absolute inset-0 transition-opacity duration-500 opacity-0 bg-gradient-to-br from-lime-green/20 to-dark-green/20 rounded-2xl blur-xl group-hover:opacity-100 animate-pulse" aria-hidden="true"></div>
                    <div class="relative flex items-center justify-center w-full h-full transition-all duration-500 transform group-hover:scale-105 group-hover:rotate-3">
                        <img src="{{ asset('images/logo.png') }}"
                            alt="Ceylon Chronicles Tours Logo"
                            class="object-contain w-full h-full filter drop-shadow-2xl"
                            width="90" height="90">
                    </div>
                </div>
                <div class="hidden md:block">
                    <span class="text-2xl font-bold text-transparent font-display bg-gradient-to-r from-dark-green via-lime-green to-dark-green bg-clip-text bg-size-200 animate-gradient">
                        Ceylon Chronicles Tours
                    </span>
                    <p class="text-xs font-medium tracking-wide text-forest-green">Private Luxury Sri Lanka Tours</p>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <div class="items-center hidden space-x-1 font-sans lg:flex">
                @foreach($navLinks as $link)
                    @php $isActive = ($currentRoute === $link['route']); @endphp
                    <a href="{{ route($link['route']) }}"
                        class="relative px-4 py-2 transition-all duration-300 nav-link group rounded-xl {{ $isActive ? 'active' : '' }}"
                        @if($isActive) aria-current="page" @endif>
                        <span class="relative z-10 text-sm font-semibold tracking-wide transition-colors {{ $isActive ? 'text-dark-green' : 'text-dark-green/80 group-hover:text-dark-green' }}">
                            {{ $link['label'] }}
                        </span>
                        <div class="absolute inset-0 transition-all duration-300 bg-gradient-to-br from-lime-green/10 to-dark-green/5 rounded-xl {{ $isActive ? 'scale-100 opacity-100' : 'scale-95 opacity-0' }}" aria-hidden="true"></div>
                        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 h-0.5 bg-gradient-to-r from-lime-green to-dark-green rounded-full transition-all duration-300 {{ $isActive ? 'w-1/2' : 'w-0' }}" aria-hidden="true"></div>
                    </a>
                @endforeach

                <div class="w-px h-8 mx-2 bg-gradient-to-b from-transparent via-forest-green/20 to-transparent" aria-hidden="true"></div>

                {{-- Book Now / Contact CTA --}}
                @php $isContactActive = ($currentRoute === 'contact'); @endphp
                <a href="{{ route('contact') }}"
                    class="relative px-6 py-3 ml-2 overflow-hidden text-sm font-bold text-white transition-all duration-300 rounded-full group/cta focus:outline-none focus:ring-2 focus:ring-lime-green focus:ring-offset-2 hover:shadow-2xl hover:shadow-lime-green/50 hover:scale-105 {{ $isContactActive ? 'ring-2 ring-lime-green ring-offset-2' : '' }}"
                    @if($isContactActive) aria-current="page" @endif>
                    <div class="absolute inset-0 bg-gradient-to-r from-lime-green via-forest-green to-forest-green bg-size-200 animate-gradient" aria-hidden="true"></div>
                    <span class="relative z-10 flex items-center space-x-2">
                        <span>{{ $isContactActive ? 'Contact Us' : 'Book Now' }}</span>
                        <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover/cta:translate-x-1" aria-hidden="true"></i>
                    </span>
                    <div class="absolute inset-0 transition-transform duration-700 translate-x-full group-hover/cta:translate-x-0 bg-gradient-to-r from-transparent via-white/30 to-transparent" aria-hidden="true"></div>
                </a>
            </div>

            {{-- Mobile Hamburger --}}
            <div class="z-10 flex items-center space-x-2 lg:hidden">
                <button id="mobile-menu-btn"
                    class="p-2.5 rounded-xl bg-gradient-to-br from-dark-green/10 to-forest-green/10 border border-dark-green/20 hover:border-dark-green/40 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-dark-green/50"
                    aria-label="Toggle navigation menu"
                    aria-expanded="false"
                    aria-controls="mobile-menu">
                    <div class="relative flex flex-col justify-between w-6 h-5" aria-hidden="true">
                        <span class="hamburger-line w-full h-0.5 bg-dark-green rounded-full transition-all duration-300"></span>
                        <span class="hamburger-line w-full h-0.5 bg-dark-green rounded-full transition-all duration-300"></span>
                        <span class="hamburger-line w-full h-0.5 bg-dark-green rounded-full transition-all duration-300"></span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    {{-- Scroll Progress Bar --}}
    <div class="absolute bottom-0 left-0 h-0.5 bg-gradient-to-r from-lime-green via-forest-green to-forest-green transition-all duration-300"
        id="scroll-progress" style="width:0%"
        role="progressbar" aria-label="Page scroll progress"
        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
</nav>

{{-- Mobile Overlay --}}
<div id="mobile-menu-overlay"
    class="fixed inset-0 z-40 invisible transition-all duration-500 opacity-0 bg-dark-green/60 backdrop-blur-md lg:hidden"
    aria-hidden="true"></div>

{{-- Mobile Menu --}}
<div id="mobile-menu"
    class="mobile-menu fixed top-0 right-0 h-full w-[340px] max-w-[90vw] bg-gradient-to-br from-dark-green via-forest-green-800 to-dark-green-900 shadow-2xl z-50 lg:hidden overflow-y-auto"
    role="dialog" aria-modal="true" aria-label="Mobile navigation menu">

    <div class="absolute w-64 h-64 rounded-full top-20 -right-20 bg-lime-green/20 blur-3xl" aria-hidden="true"></div>
    <div class="absolute w-64 h-64 rounded-full bottom-20 -left-20 bg-cream/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative flex flex-col h-full p-6">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold tracking-wide text-lime-green font-display">Menu</h2>
                <p class="mt-1 text-sm text-white/60">Ceylon Chronicles Tours</p>
            </div>
            <button id="close-menu-btn"
                class="p-3 transition-all duration-300 border rounded-xl bg-white/10 hover:bg-white/20 border-white/20 hover:border-white/40 focus:outline-none focus:ring-2 focus:ring-lime-green"
                aria-label="Close navigation menu">
                <i class="text-xl text-white fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-2" role="menu" aria-label="Mobile navigation">
            @foreach($navLinks as $link)
                @php
                    $isActive   = ($currentRoute === $link['route']);
                    $linkClass  = $isActive
                        ? 'bg-gradient-to-r from-lime-green/20 to-forest-green/10 border-lime-green/30 text-lime-green font-semibold'
                        : 'bg-white/5 hover:bg-white/10 border-white/10 hover:border-white/20 text-white font-medium';
                    $iconClass  = $isActive ? 'bg-lime-green/20' : 'bg-white/10';
                @endphp
                <a href="{{ route($link['route']) }}"
                    class="flex items-center px-5 py-4 space-x-4 transition-all duration-300 border mobile-nav-item rounded-2xl hover:translate-x-2 {{ $linkClass }}"
                    role="menuitem"
                    @if($isActive) aria-current="page" @endif>
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ $iconClass }}" aria-hidden="true">
                        <i class="text-lg fas {{ $link['icon'] }}"></i>
                    </div>
                    <span class="text-base">{{ $link['label'] }}</span>
                    <i class="ml-auto text-sm fas fa-chevron-right opacity-60" aria-hidden="true"></i>
                </a>
            @endforeach

            {{-- Contact link --}}
            @php
                $isContactActive  = ($currentRoute === 'contact');
                $contactLinkClass = $isContactActive
                    ? 'bg-gradient-to-r from-lime-green/20 to-forest-green/10 border-lime-green/30 text-lime-green font-semibold'
                    : 'bg-white/5 hover:bg-white/10 border-white/10 hover:border-white/20 text-white font-medium';
                $contactIconClass = $isContactActive ? 'bg-lime-green/20' : 'bg-white/10';
            @endphp
            <a href="{{ route('contact') }}"
                class="flex items-center px-5 py-4 space-x-4 transition-all duration-300 border mobile-nav-item rounded-2xl hover:translate-x-2 {{ $contactLinkClass }}"
                role="menuitem"
                @if($isContactActive) aria-current="page" @endif>
                <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ $contactIconClass }}" aria-hidden="true">
                    <i class="text-lg fas fa-envelope"></i>
                </div>
                <span class="text-base">Contact</span>
                <i class="ml-auto text-sm fas fa-chevron-right opacity-60" aria-hidden="true"></i>
            </a>
        </nav>

        <div class="mt-auto space-y-4">
            <div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent" aria-hidden="true"></div>
            <a href="{{ route('contact') }}"
                class="flex items-center justify-center px-6 py-4 space-x-3 text-base font-bold text-white transition-all duration-300 shadow-2xl rounded-2xl bg-gradient-to-r from-lime-green to-forest-green-600 shadow-lime-green/30 hover:shadow-lime-green/50 hover:scale-105"
                aria-label="Book your Sri Lanka tour now">
                <i class="text-lg fas fa-calendar-check" aria-hidden="true"></i>
                <span>Book Now</span>
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
            <div class="flex items-center justify-center pt-2 space-x-4">
                <a href="#" class="flex items-center justify-center w-10 h-10 transition-all duration-300 border rounded-full bg-white/10 hover:bg-white/20 border-white/20 hover:scale-110" aria-label="Follow us on Facebook">
                    <i class="text-sm text-white fab fa-facebook-f" aria-hidden="true"></i>
                </a>
                <a href="#" class="flex items-center justify-center w-10 h-10 transition-all duration-300 border rounded-full bg-white/10 hover:bg-white/20 border-white/20 hover:scale-110" aria-label="Follow us on Instagram">
                    <i class="text-sm text-white fab fa-instagram" aria-hidden="true"></i>
                </a>
                <a href="https://wa.me/94XXXXXXXXX" target="_blank" rel="noopener noreferrer"
                    class="flex items-center justify-center w-10 h-10 transition-all duration-500 border rounded-full bg-white/10 hover:bg-white/20 border-white/20 hover:scale-110" aria-label="Chat with us on WhatsApp">
                    <i class="text-sm text-white fab fa-whatsapp" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</div>
{{-- ========== END NAVIGATION ========== --}}


{{-- ========== PAGE CONTENT ========== --}}
@yield('content')


{{-- ========== FOOTER ========== --}}
<footer class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-forest-green-900 to-gray-900">
    <div class="absolute inset-0 opacity-5" aria-hidden="true">
        <div class="absolute rounded-full top-20 right-20 w-96 h-96 bg-lime-green blur-3xl"></div>
        <div class="absolute rounded-full bottom-20 left-20 w-80 h-80 bg-lime-green blur-3xl"></div>
    </div>
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>

    <div class="relative z-10 py-16 lg:py-20">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid gap-12 mb-12 md:grid-cols-2 lg:grid-cols-4">

                {{-- Company Info --}}
                <div>
                    <div class="flex items-center mb-6 space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Ceylon Chronicles Tours Logo"
                            class="object-contain w-12 h-12" width="48" height="48" loading="lazy">
                        <span class="text-xl font-bold text-white font-display">Ceylon Chronicles Tours</span>
                    </div>
                    <p class="mb-6 leading-relaxed text-gray-400">
                        Private luxury tours in Sri Lanka from just $85/day. Transparent pricing, personalized service.
                    </p>
                    <div class="flex gap-3">
                        @foreach([
                            ['#',                         'fa-facebook-f', 'Facebook'],
                            ['#',                         'fa-instagram',  'Instagram'],
                            ['https://wa.me/94XXXXXXXXX', 'fa-whatsapp',   'WhatsApp'],
                            ['#',                         'fa-youtube',    'YouTube'],
                        ] as [$href, $icon, $label])
                        <a href="{{ $href }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center justify-center transition-all duration-300 rounded-full w-11 h-11 bg-gradient-to-br from-lime-green to-forest-green-600 hover:scale-110"
                            aria-label="{{ $label }}">
                            <i class="text-white fab {{ $icon }}" aria-hidden="true"></i>
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="flex items-center gap-2 mb-6 text-lg font-bold text-white">
                        <span class="w-1 h-6 rounded-full bg-lime-green" aria-hidden="true"></span>
                        Quick Links
                    </h3>
                    <ul class="space-y-3">
                        @foreach([
                            ['home',     'Home'],
                            ['about',    'About Us'],
                            ['services', 'Services'],
                            ['luxury',   'Luxury Experience'],
                            ['faq',      'FAQ'],
                            ['contact',  'Contact'],
                        ] as [$routeName, $routeLabel])
                        <li>
                            <a href="{{ route($routeName) }}"
                                class="flex items-center gap-2 text-gray-400 transition-all duration-300 group hover:text-white">
                                <i class="text-xs transition-all duration-300 opacity-0 fas fa-chevron-right text-lime-green group-hover:opacity-100" aria-hidden="true"></i>
                                <span class="transition-transform duration-300 group-hover:translate-x-1">{{ $routeLabel }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Popular Tours --}}
                <div>
                    <h3 class="flex items-center gap-2 mb-6 text-lg font-bold text-white">
                        <span class="w-1 h-6 rounded-full bg-lime-green" aria-hidden="true"></span>
                        Popular Tours
                    </h3>
                    <ul class="space-y-3">
                        @foreach([
                            'Cultural Heritage Tours',
                            'Hill Country Scenic Tours',
                            'Wildlife Safari',
                            'Beach & Relaxation',
                            'Honeymoon Tours',
                            'Family Packages',
                        ] as $tour)
                        <li>
                            <a href="{{ route('services') }}"
                                class="flex items-center gap-2 text-gray-400 transition-colors duration-300 hover:text-white group">
                                <i class="text-xs fas fa-map-pin text-lime-green group-hover:scale-125" aria-hidden="true"></i>
                                <span>{{ $tour }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Contact Info --}}
                <div>
                    <h3 class="flex items-center gap-2 mb-6 text-lg font-bold text-white">
                        <span class="w-1 h-6 rounded-full bg-lime-green" aria-hidden="true"></span>
                        Contact Info
                    </h3>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex items-start gap-3">
                            <i class="flex-shrink-0 mt-1 fas fa-map-marker-alt text-lime-green" aria-hidden="true"></i>
                            <span>Colombo, Sri Lanka</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="flex-shrink-0 mt-1 fas fa-phone text-lime-green" aria-hidden="true"></i>
                            <a href="tel:+94XXXXXXXXX" class="transition-colors hover:text-white">+94 XX XXX XXXX</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="flex-shrink-0 mt-1 fas fa-envelope text-lime-green" aria-hidden="true"></i>
                            <a href="mailto:info@@ceylonchroniclestours.com"
                                class="break-all transition-colors hover:text-white">
                                info@@ceylonchroniclestours.com
                            </a>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="flex-shrink-0 mt-1 fab fa-whatsapp text-green-400" aria-hidden="true"></i>
                            <a href="https://wa.me/94XXXXXXXXX" target="_blank" rel="noopener noreferrer"
                                class="transition-colors hover:text-white">WhatsApp 24/7</a>
                        </li>
                    </ul>
                    <div class="p-4 mt-6 border rounded-xl bg-lime-green/10 border-lime-green/20">
                        <p class="mb-1 text-xs font-semibold text-lime-green">Starting From</p>
                        <p class="text-2xl font-bold text-white">
                            $85 <span class="text-sm font-normal text-gray-400">/ day</span>
                        </p>
                        <p class="text-xs text-gray-400">or $1 per kilometer</p>
                    </div>
                </div>
            </div>

            {{-- Footer Bottom --}}
            <div class="pt-8 border-t border-gray-800">
                <div class="flex flex-col items-center justify-between gap-4 lg:flex-row">
                    <p class="text-sm text-gray-400">
                        &copy; {{ date('Y') }} Ceylon Chronicles Tours. All rights reserved.
                    </p>
                    <p class="text-sm text-gray-500">
                        Private Luxury Tours in Sri Lanka | From $85 Per Day
                    </p>
                    <a href="https://www.isdtechhub.lk" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-4 py-2 transition-all duration-300 border rounded-full bg-white/5 hover:bg-white/10 border-white/10 hover:border-lime-green/40">
                        <i class="text-xs fas fa-code text-lime-green/70" aria-hidden="true"></i>
                        <span class="text-xs text-gray-500">Designed &amp; Developed by</span>
                        <span class="text-xs font-semibold text-lime-green/70">
                            ISD Tech Hub <span class="font-normal text-gray-600">(Pvt) Ltd</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

{{-- WhatsApp Float --}}
<a href="https://wa.me/94XXXXXXXXX" target="_blank" rel="noopener noreferrer"
    class="fixed z-50 flex items-center justify-center w-14 h-14 transition-all duration-300 bg-green-500 rounded-full shadow-2xl bottom-6 left-6 hover:bg-green-600 hover:scale-110 floating"
    aria-label="Chat on WhatsApp">
    <i class="text-2xl text-white fab fa-whatsapp" aria-hidden="true"></i>
</a>

{{-- Scroll To Top --}}
<button id="backToTop"
    class="fixed z-50 items-center justify-center invisible transition-all duration-500 opacity-0 w-14 h-14 bottom-24 right-6 group"
    aria-label="Scroll to top">
    <svg class="absolute inset-0 w-full h-full -rotate-90" viewBox="0 0 56 56" aria-hidden="true">
        <circle cx="28" cy="28" r="24" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="3"></circle>
        <circle id="scroll-ring" cx="28" cy="28" r="24" fill="none"
            stroke="url(#ringGradient)" stroke-width="3" stroke-linecap="round"
            stroke-dasharray="150.796" stroke-dashoffset="150.796"
            style="transition:stroke-dashoffset 0.2s ease;"></circle>
        <defs>
            <linearGradient id="ringGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%"   stop-color="#6bd938"/>
                <stop offset="100%" stop-color="#2d7a3a"/>
            </linearGradient>
        </defs>
    </svg>
    <div class="absolute inset-1.5 flex items-center justify-center transition-all duration-300 rounded-full bg-dark-green/90 backdrop-blur-sm group-hover:bg-dark-green shadow-lg">
        <i class="text-sm text-white fas fa-arrow-up group-hover:-translate-y-0.5" aria-hidden="true"></i>
    </div>
</button>

{{-- JS --}}
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/security.js') }}"></script>
<script>
(function () {
    const btn  = document.getElementById('backToTop');
    const ring = document.getElementById('scroll-ring');
    const C    = 150.796;
    if (!btn || !ring) return;

    function update() {
        const s = window.scrollY;
        const d = document.documentElement.scrollHeight - window.innerHeight;
        ring.style.strokeDashoffset = C * (1 - (d > 0 ? Math.min(s / d, 1) : 0));
        if (s > 300) {
            btn.classList.remove('opacity-0', 'invisible');
            btn.classList.add('opacity-100', 'visible', 'flex');
        } else {
            btn.classList.remove('opacity-100', 'visible', 'flex');
            btn.classList.add('opacity-0', 'invisible');
        }
    }

    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    window.addEventListener('scroll', update, { passive: true });
    update();
})();
</script>

@stack('scripts')
</body>
</html>