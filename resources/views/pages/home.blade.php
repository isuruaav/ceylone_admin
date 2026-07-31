@extends('layouts.app')

@section('title', 'Home — Travel Ceylon')

@section('content')

{{-- ========== HERO SECTION ========== --}}
<section id="hero"
    class="relative flex items-center justify-center min-h-screen overflow-hidden"
    style="min-height: 100dvh;"
    aria-label="Hero section">

    {{-- Background --}}
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-dark-green-900">
            <img src="{{ $hero?->bg_image ? asset('storage/' . $hero->bg_image) : asset('web/images/hero-bg.jpg') }}"
                alt="Sri Lanka landscape"
                class="object-cover w-full h-full scale-110 blur-2xl opacity-60"
                loading="eager">
        </div>
        <video id="hero-video"
            class="object-cover w-full h-full"
            autoplay muted loop playsinline preload="auto"
            poster="https://images.unsplash.com/photo-1566552881560-0be862a7c445?w=1920&q=80"
            aria-hidden="true">
                {{-- video --}}
            @if($hero?->video_mp4)
                <source src="{{ asset('storage/' . $hero->video_mp4) }}" type="video/mp4">
            @else
                <source src="{{ asset('video/ceylone_signature.mp4') }}" type="video/mp4">
            @endif
            @if($hero->video_webm)
                <source src="{{ asset('storage/' . $hero->video_webm) }}" type="video/webm">
            @else
                <source src="{{ asset('video/ceylone_signature.webm') }}" type="video/webm">
            @endif
        </video>
        <div class="absolute inset-0 hero-overlay"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-dark-green-900/40"></div>
        <div class="absolute rounded-full top-20 right-20 w-96 h-96 bg-lime-green/10 blur-3xl animate-float opacity-30"></div>
        <div class="absolute rounded-full bottom-40 left-20 w-80 h-80 bg-dark-green-300/10 blur-3xl animate-pulse-slow opacity-30"></div>
    </div>

    {{-- Content --}}
    <div class="relative z-10 w-full max-w-5xl px-4 mx-auto text-center sm:px-6 lg:px-8 py-24 sm:py-32">

        {{-- Badge --}}
        <div class="inline-flex items-center px-4 py-2 mb-6 sm:mb-8 space-x-2 border rounded-full opacity-0 glass-badge border-white/30 animate-fade-in-up">
            <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
            <span class="font-sans text-xs sm:text-sm font-semibold tracking-wider uppercase text-white/90">
                {{ $hero->badge_text }}
            </span>
        </div>

        {{-- H1 --}}
        <h1 class="mb-5 text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight text-white opacity-0 font-display animate-fade-in-up delay-100">
            {{ $hero->heading_line1 }}
            <span class="block mt-2 text-lime-green drop-shadow-[0_0_30px_rgba(107,217,56,0.6)] animate-shimmer">
                {{ $hero->heading_line2 }}
            </span>
        </h1>

        {{-- Subtitle --}}
        <p class="max-w-3xl mx-auto mb-5 text-base sm:text-lg md:text-xl font-light leading-relaxed opacity-0 text-white/90 font-body animate-fade-in-up delay-200 drop-shadow-lg">
            {{ $hero->subtitle }}
        </p>

        {{-- Description --}}
        <p class="max-w-2xl mx-auto mb-8 sm:mb-10 text-sm sm:text-base font-light leading-relaxed opacity-0 text-white/70 font-body animate-fade-in-up delay-200">
            {{ $hero->description }}
        </p>

        {{-- Trust Badges --}}
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 mb-8 sm:mb-10 opacity-0 animate-fade-in-up delay-200">
            <span class="flex items-center gap-1.5 text-xs sm:text-sm text-white/80 font-sans">
                <i class="fas fa-check-circle text-lime-green"></i> {{ $hero->trust_badge_1 }}
            </span>
            <span class="hidden w-px h-4 sm:block bg-white/30"></span>
            <span class="flex items-center gap-1.5 text-xs sm:text-sm text-white/80 font-sans">
                <i class="fas fa-check-circle text-lime-green"></i> {{ $hero->trust_badge_2 }}
            </span>
            <span class="hidden w-px h-4 sm:block bg-white/30"></span>
            <span class="flex items-center gap-1.5 text-xs sm:text-sm text-white/80 font-sans">
                <i class="fas fa-check-circle text-lime-green"></i> {{ $hero->trust_badge_3 }}
            </span>
        </div>

        {{-- CTA Buttons --}}
        <div class="flex flex-col items-center justify-center gap-3 sm:gap-4 mb-10 sm:mb-12 opacity-0 sm:flex-row animate-fade-in-up delay-300">
            <a href="{{ route('contact') }}"
                class="relative w-full sm:w-auto inline-flex items-center justify-center px-7 sm:px-9 py-3 sm:py-4 overflow-hidden font-sans text-sm sm:text-base font-bold text-white transition-all duration-300 rounded-full group btn-shimmer hover:scale-105"
                aria-label="Plan your private Sri Lanka journey">
                <span class="relative z-10 flex items-center gap-2">
                    <i class="fas fa-map-marked-alt"></i>
                    {{ $hero->btn_primary_text }}
                    <i class="fas fa-arrow-right opacity-0 group-hover:opacity-100 transition-all duration-300 group-hover:translate-x-1"></i>
                </span>
                <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
            </a>
            <a href="https://wa.me/{{ $hero->btn_whatsapp_number }}"
                target="_blank" rel="noopener noreferrer"
                class="relative w-full sm:w-auto inline-flex items-center justify-center px-7 sm:px-9 py-3 sm:py-4 font-sans text-sm sm:text-base font-bold text-white transition-all duration-300 border-2 rounded-full shadow-lg group border-white/80 glass-button hover:bg-white hover:text-dark-green hover:scale-105"
                aria-label="{{ $hero->btn_whatsapp_text }}">
                <span class="flex items-center gap-2">
                    <i class="fab fa-whatsapp text-lg"></i>
                    {{ $hero->btn_whatsapp_text }}
                </span>
            </a>
        </div>

        {{-- Stats --}}
        <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-8 opacity-0 animate-fade-in-up delay-400">
            <div class="flex items-center space-x-2 text-white/80">
                <i class="text-base sm:text-lg fas fa-star text-lime-green"></i>
                <span class="font-sans text-xs sm:text-sm">
                    <strong class="font-bold text-white">{{ $hero->stat_rating }}</strong> Rating
                </span>
            </div>
            <div class="hidden w-px h-4 sm:block bg-white/30"></div>
            <div class="flex items-center space-x-2 text-white/80">
                <i class="text-base sm:text-lg fas fa-users text-lime-green"></i>
                <span class="font-sans text-xs sm:text-sm">
                    <strong class="font-bold text-white">{{ $hero->stat_travelers }}</strong> Happy Travelers
                </span>
            </div>
            <div class="hidden w-px h-4 sm:block bg-white/30"></div>
            <div class="flex items-center space-x-2 text-white/80">
                <i class="text-base sm:text-lg fas fa-award text-lime-green"></i>
                <span class="font-sans text-xs sm:text-sm">
                    <strong class="font-bold text-white">{{ $hero->stat_years }}</strong> Years Experience
                </span>
            </div>
            <div class="hidden w-px h-4 sm:block bg-white/30"></div>
            <div class="flex items-center space-x-2 text-white/80">
                <i class="text-base sm:text-lg fas fa-map-marked-alt text-lime-green"></i>
                <span class="font-sans text-xs sm:text-sm">
                    <strong class="font-bold text-white">{{ $hero->stat_destinations }}</strong> Destinations
                </span>
            </div>
        </div>
    </div>

    {{-- Video Controls --}}
    <button id="video-toggle"
        class="absolute z-20 items-center justify-center hidden w-12 h-12 text-white transition-all duration-300 border rounded-full lg:flex bottom-10 right-10 glass-control border-white/30 hover:bg-white/20 hover:scale-110 group"
        aria-label="Pause video" aria-pressed="false">
        <i class="fas fa-pause" id="video-icon"></i>
    </button>

    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 left-10 w-20 h-0.5 bg-gradient-to-r from-lime-green to-transparent opacity-30 animate-slide-in-left delay-500"></div>
        <div class="absolute top-1/3 right-10 w-32 h-0.5 bg-gradient-to-l from-lime-green to-transparent opacity-30 animate-slide-in-right delay-600"></div>
        <div class="absolute bottom-1/3 left-20 w-24 h-0.5 bg-gradient-to-r from-dark-green-300 to-transparent opacity-30 animate-slide-in-left delay-700"></div>
    </div>
</section>


<section id="about" class="relative py-20 sm:py-28 bg-dark-green overflow-hidden">

    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-lime-green/5 blur-3xl rounded-full pointer-events-none"></div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        {{-- Section Label --}}
        <div class="flex items-center justify-center gap-3 mb-5">
            <span class="w-8 h-px bg-lime-green"></span>
            <span class="font-sans text-xs font-bold tracking-widest uppercase text-lime-green">
                {{ $about->section_label }}
            </span>
            <span class="w-8 h-px bg-lime-green"></span>
        </div>

        {{-- Heading --}}
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white font-display leading-tight mb-5">
            {{ $about->heading_line1 }}
            <span class="text-lime-green"> {{ $about->heading_line2 }}</span>
        </h2>

        {{-- Para 1 --}}
        <p class="text-base sm:text-lg text-white/75 font-body leading-relaxed mb-4 max-w-3xl mx-auto">
            {{ $about->paragraph_1 }}
        </p>

        {{-- Para 2 / Mission --}}
        <p class="text-base sm:text-lg text-white/75 font-body leading-relaxed mb-10 max-w-3xl mx-auto">
            @php
                $parts = explode($about->paragraph_2_highlight, $about->paragraph_2, 2);
            @endphp
            @if(count($parts) === 2)
                {{ $parts[0] }}
                <strong class="text-white font-semibold">{{ $about->paragraph_2_highlight }}</strong>
                {{ $parts[1] }}
            @else
                {{ $about->paragraph_2 }}
            @endif
        </p>

        {{-- 3 Pillars --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 text-left">
            @foreach([1,2,3] as $i)
            <div class="flex flex-col items-start p-5 sm:p-6 rounded-2xl bg-white/5 border border-white/10 hover:border-lime-green/40 transition-all duration-300 group">
                <div class="w-10 h-10 rounded-full bg-lime-green/10 flex items-center justify-center mb-3 group-hover:bg-lime-green/20 transition-all duration-300">
                    <i class="{{ $about->{'pillar'.$i.'_icon'} }} text-lime-green"></i>
                </div>
                <h3 class="font-display font-bold text-white text-sm sm:text-base mb-1">
                    {{ $about->{'pillar'.$i.'_title'} }}
                </h3>
                <p class="font-body text-white/55 text-sm leading-relaxed">
                    {{ $about->{'pillar'.$i.'_text'} }}
                </p>
            </div>
            @endforeach
        </div>

    </div>
</section>

<!-- ========== DISCOVER SRI LANKA (ABOUT) SECTION ========== -->
{{-- ========== DISCOVER SRI LANKA (ABOUT) SECTION ========== --}}
<section id="about" class="relative py-20 overflow-hidden lg:py-32 pattern-bg">
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 rounded-full w-96 h-96 bg-lime-green/5 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/2 translate-y-1/2 rounded-full w-96 h-96 bg-dark-green/5 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20">

            {{-- LEFT SIDE --}}
            <div class="opacity-0 animate-slide-in-left" data-animate>

                {{-- Badge --}}
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">
                        {{ $discover->badge_text }}
                    </span>
                </div>

                {{-- Heading --}}
                <h2 class="mb-6 text-4xl font-bold lg:text-5xl font-display text-dark-green decorative-line">
                    {{ $discover->heading_line1 }}
                    <span class="text-lime-green"> {{ $discover->heading_highlight }}</span>
                </h2>

                {{-- Paragraph --}}
                <p class="mb-6 text-lg leading-relaxed text-gray-700">
                    {!! $discover->paragraph !!}
                </p>

                {{-- Bullets --}}
                <ul class="mb-6 space-y-3 text-lg leading-relaxed text-gray-700">
                    @foreach ([$discover->bullet_1, $discover->bullet_2, $discover->bullet_3] as $bullet)
                        @if($bullet)
                        <li class="flex items-start gap-3">
                            <i class="flex-shrink-0 mt-1 fas fa-check-circle text-lime-green"></i>
                            <span>{!! $bullet !!}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>

                {{-- Blockquote --}}
                <div class="p-6 mb-8 border-l-4 rounded-2xl bg-lime-green/5 border-lime-green">
                    <p class="text-lg italic leading-relaxed text-gray-700">
                        @if($discover->quote_highlight && str_contains($discover->quote_text, $discover->quote_highlight))
                            @php $parts = explode($discover->quote_highlight, $discover->quote_text, 2); @endphp
                            {{ $parts[0] }}<strong class="text-dark-green"> {{ $discover->quote_highlight }}</strong>{{ $parts[1] }}
                        @else
                            {{ $discover->quote_text }}
                        @endif
                    </p>
                </div>

                {{-- Stats — $hero model --}}
                <div class="grid grid-cols-3 gap-6 p-6 mb-8 border rounded-2xl bg-white/50 backdrop-blur-sm border-lime-green/10">
                    <div class="text-center">
                        <div class="mb-1 text-3xl font-bold lg:text-4xl font-display text-lime-green">
                            {{ $hero->stat_years }}
                        </div>
                        <div class="font-sans text-sm text-gray-600">Years Experience</div>
                    </div>
                    <div class="text-center border-gray-200 border-x">
                        <div class="mb-1 text-3xl font-bold lg:text-4xl font-display text-dark-green">
                            {{ $hero->stat_travelers }}
                        </div>
                        <div class="font-sans text-sm text-gray-600">Happy Clients</div>
                    </div>
                    <div class="text-center">
                        <div class="mb-1 text-3xl font-bold lg:text-4xl font-display text-lime-green">
                            {{ $hero->stat_destinations }}
                        </div>
                        <div class="font-sans text-sm text-gray-600">Destinations</div>
                    </div>
                </div>

                {{-- CTA Button --}}
                <a href="{{ $discover->cta_url }}"
                    class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-lime-green to-forest-green-600 hover:from-lime-green-600 hover:to-forest-green-700 hover:shadow-2xl hover:shadow-lime-green/30 hover:scale-105">
                    <span>{{ $discover->cta_text }}</span>
                    <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>

            </div>

            {{-- RIGHT SIDE — Images --}}
            <div class="relative delay-300 opacity-0 animate-fade-in-up" data-animate>

                <div class="grid grid-cols-2 gap-4">
                    @php
                    $imageClasses = [1 => '', 2 => 'mt-8', 3 => '-mt-8', 4 => ''];
                    $imagePriority = [
                        1 => ['loading' => 'eager', 'extra' => 'fetchpriority="high"'],
                        2 => ['loading' => 'lazy',  'extra' => ''],
                        3 => ['loading' => 'lazy',  'extra' => ''],
                        4 => ['loading' => 'lazy',  'extra' => ''],
                    ];
                    $fallbacks = [
                        1 => asset('images/01.jpg'),
                        2 => asset('images/02.jpg'),
                        3 => asset('images/03.jpg'),
                        4 => asset('images/04.jpg'),
                    ];
                    @endphp

                    @foreach([1,2,3,4] as $i)
                    <div class="{{ $imageClasses[$i] }} overflow-hidden transition-transform duration-500 transform img-overlay rounded-2xl hover:scale-105">
                        <img src="{{ $discover->{"image_{$i}"} ? asset('storage/' . $discover->{"image_{$i}"}) : $fallbacks[$i] }}"
                             alt="{{ $discover->{"image_{$i}_alt"} }}"
                             class="object-cover w-full h-64"
                             width="400" height="256"
                             loading="{{ $imagePriority[$i]['loading'] }}"
                             {!! $imagePriority[$i]['extra'] !!}>
                    </div>
                    @endforeach
                </div>

                {{-- Decorative blur --}}
                <div class="absolute w-32 h-32 rounded-full -bottom-6 -right-6 bg-gradient-to-br from-lime-green to-forest-green-700 floating opacity-20 blur-2xl" aria-hidden="true"></div>

                {{-- Premium badge --}}
                <div class="absolute px-4 py-2 border rounded-full top-4 right-4 glass-badge border-white/30 backdrop-blur-xl">
                    <div class="flex items-center space-x-2">
                        <i class="text-sm fas fa-star text-lime-green" aria-hidden="true"></i>
                        <span class="font-sans text-xs font-bold text-white">Premium</span>
                    </div>
                </div>

                {{-- Years badge — $hero->stat_years --}}
                @php $yearsOnly = preg_replace('/[^0-9]/', '', $hero->stat_years); @endphp
                <div class="absolute flex flex-col items-center justify-center w-20 h-20 text-white transition-transform duration-500 shadow-2xl -top-4 -left-4 bg-gradient-to-br from-dark-green to-dark-green-700 rounded-2xl rotate-12 hover:rotate-0"
                     aria-label="{{ $hero->stat_years }} years of experience">
                    <span class="text-2xl font-bold font-display" aria-hidden="true">{{ $yearsOnly }}</span>
                    <span class="font-sans text-xs" aria-hidden="true">Years</span>
                </div>

            </div>
        </div>

        {{-- Feature Cards — hardcoded (design element) --}}
        <div class="grid gap-8 mt-20 md:grid-cols-4">
            <div class="text-center delay-100 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-lime-green/20 to-forest-green/10">
                    <i class="text-2xl fas fa-shield-alt text-lime-green"></i>
                </div>
                <h3 class="mb-2 text-lg font-bold font-display text-dark-green">Safe & Secure</h3>
                <p class="text-sm text-gray-600">Licensed and insured for your peace of mind</p>
            </div>
            <div class="text-center delay-200 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-dark-green/20 to-dark-green/10">
                    <i class="text-2xl fas fa-users text-dark-green"></i>
                </div>
                <h3 class="mb-2 text-lg font-bold font-display text-dark-green">Expert Guides</h3>
                <p class="text-sm text-gray-600">Local experts with deep cultural knowledge</p>
            </div>
            <div class="text-center delay-300 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-lime-green/20 to-forest-green/10">
                    <i class="text-2xl fas fa-heart text-lime-green"></i>
                </div>
                <h3 class="mb-2 text-lg font-bold font-display text-dark-green">Personalized</h3>
                <p class="text-sm text-gray-600">Tailored itineraries for unique experiences</p>
            </div>
            <div class="text-center opacity-0 animate-fade-in-up delay-400" data-animate>
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-dark-green/20 to-dark-green/10">
                    <i class="text-2xl fas fa-headset text-dark-green"></i>
                </div>
                <h3 class="mb-2 text-lg font-bold font-display text-dark-green">24/7 Support</h3>
                <p class="text-sm text-gray-600">Round-the-clock assistance during your trip</p>
            </div>
        </div>

    </div>
</section>


<!-- ========== WHY CHOOSE US SECTION ========== -->

<section id="why-choose-us" class="relative py-20 overflow-hidden lg:py-32 pattern-bg">
    <div class="absolute top-0 right-0 rounded-full w-96 h-96 bg-gradient-to-br from-lime-green/5 to-transparent blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">
                    {{ $why->badge_text }}
                </span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                {{ $why->heading_line1 }}
                <span class="text-lime-green"> {{ $why->heading_highlight }}</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">{{ $why->subheading }}</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        {{-- 6 Cards --}}
        @php
        $cardBorders = [
            1 => 'border-lime-green/20',
            2 => 'border-dark-green/20',
            3 => 'border-lime-green/20',
            4 => 'border-dark-green/20',
            5 => 'border-lime-green/20',
            6 => 'border-dark-green/20',
        ];
        $cardIconBg = [
            1 => 'bg-gradient-to-br from-lime-green/20 to-forest-green/10',
            2 => 'bg-gradient-to-br from-dark-green/20 to-dark-green/10',
            3 => 'bg-gradient-to-br from-lime-green/20 to-forest-green/10',
            4 => 'bg-gradient-to-br from-dark-green/20 to-dark-green/10',
            5 => 'bg-gradient-to-br from-lime-green/20 to-forest-green/10',
            6 => 'bg-gradient-to-br from-dark-green/20 to-dark-green/10',
        ];
        $cardIconColor = [
            1 => 'text-lime-green',
            2 => 'text-dark-green',
            3 => 'text-lime-green',
            4 => 'text-dark-green',
            5 => 'text-lime-green',
            6 => 'text-dark-green',
        ];
        $cardDelays = [1 => 'delay-100', 2 => 'delay-200', 3 => 'delay-300', 4 => 'delay-100', 5 => 'delay-200', 6 => 'delay-300'];
        @endphp

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach(range(1,6) as $n)
            <div class="p-8 text-center transition-all duration-500 {{ $cardDelays[$n] }} bg-white border shadow-sm opacity-0 rounded-2xl card-hover {{ $cardBorders[$n] }} animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-2xl {{ $cardIconBg[$n] }}">
                    <i class="text-3xl {{ $why->{"card_{$n}_icon"} }} {{ $cardIconColor[$n] }}"></i>
                </div>
                <h3 class="mb-3 text-xl font-bold font-display text-dark-green">
                    {{ $why->{"card_{$n}_title"} }}
                </h3>
                <p class="font-sans leading-relaxed text-gray-600">
                    {{ $why->{"card_{$n}_description"} }}
                </p>
            </div>
            @endforeach
        </div>

    </div>
</section>

<!-- ========== FEEL SRI LANKA SECTION ========== -->
<section id="feel-sri-lanka" class="relative py-24 overflow-hidden lg:py-36">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/03.jpg') }}" alt="Sri Lanka soul — temple, tea, ocean" class="object-cover w-full h-full scale-105" style="animation: slowZoom 25s ease-in-out infinite alternate;">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-green/90 via-dark-green/70 to-dark-green/50"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-dark-green/80 via-transparent to-dark-green/30"></div>
    </div>
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute rounded-full top-20 right-20 w-80 h-80 bg-lime-green/8 blur-3xl animate-float"></div>
        <div class="absolute rounded-full bottom-20 left-20 w-96 h-96 bg-white/5 blur-3xl animate-pulse-slow"></div>
        <div class="absolute hidden top-1/4 right-10 text-lime-green/8 text-9xl xl:block animate-float" style="animation-delay:1.5s;"><i class="fas fa-om"></i></div>
        <div class="absolute hidden bottom-1/4 left-10 text-white/5 text-8xl xl:block floating" style="animation-delay:3s;"><i class="fas fa-water"></i></div>
    </div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid items-center gap-16 lg:grid-cols-2 lg:gap-24">
            <div class="opacity-0 animate-slide-in-left" data-animate>
                <div class="inline-flex items-center px-5 py-2.5 mb-8 space-x-3 border rounded-full glass-badge border-white/30">
                    <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Feel Sri Lanka</span>
                </div>
                <h2 class="mb-8 text-4xl font-bold leading-tight text-white lg:text-5xl xl:text-6xl font-display">
                    Feel Sri Lanka.
                    <span class="block text-lime-green drop-shadow-[0_0_30px_rgba(107,217,56,0.4)] mt-1">Don't Just Visit.</span>
                </h2>
                <div class="mb-10 space-y-4">
                    <div class="flex items-start gap-4 delay-100 opacity-0 animate-fade-in-up" data-animate>
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-lime-green/20 flex-shrink-0 mt-0.5">
                            <i class="text-sm fas fa-water text-lime-green"></i>
                        </div>
                        <p class="font-sans text-xl font-light leading-relaxed text-white/90">Wake up to the <strong class="font-semibold text-white">sound of ocean waves.</strong></p>
                    </div>
                    <div class="flex items-start gap-4 delay-150 opacity-0 animate-fade-in-up" data-animate>
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-lime-green/20 flex-shrink-0 mt-0.5">
                            <i class="text-sm fas fa-sun text-lime-green"></i>
                        </div>
                        <p class="font-sans text-xl font-light leading-relaxed text-white/90">Watch <strong class="font-semibold text-white">sunrise over ancient ruins.</strong></p>
                    </div>
                    <div class="flex items-start gap-4 delay-200 opacity-0 animate-fade-in-up" data-animate>
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-lime-green/20 flex-shrink-0 mt-0.5">
                            <i class="text-sm fas fa-mug-hot text-lime-green"></i>
                        </div>
                        <p class="font-sans text-xl font-light leading-relaxed text-white/90">Sip <strong class="font-semibold text-white">fresh Ceylon tea</strong> in the cool hills.</p>
                    </div>
                    <div class="flex items-start gap-4 opacity-0 animate-fade-in-up delay-250" data-animate>
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-lime-green/20 flex-shrink-0 mt-0.5">
                            <i class="text-sm fas fa-bell text-lime-green"></i>
                        </div>
                        <p class="font-sans text-xl font-light leading-relaxed text-white/90">Hear <strong class="font-semibold text-white">temple bells echo</strong> through golden evenings.</p>
                    </div>
                </div>
                <div class="w-24 h-0.5 bg-gradient-to-r from-lime-green to-transparent mb-8 rounded-full"></div>
                <p class="mb-10 font-sans text-lg leading-relaxed text-white/80">
                    Sri Lanka is more than landscapes. It is <strong class="text-white">warm smiles</strong>, <strong class="text-white">spiced aromas</strong>, <strong class="text-white">gentle sea breezes</strong>, and <strong class="text-white">wildlife roaming free</strong>. And memories that stay long after you return home.
                </p>
                <a href="contact" class="inline-flex items-center gap-3 px-8 py-4 font-sans text-lg font-bold text-white transition-all duration-300 rounded-full btn-shimmer hover:scale-105 hover:shadow-2xl hover:shadow-lime-green/30 group">
                    <i class="text-lg transition-transform duration-500 fas fa-compass group-hover:rotate-45"></i>
                    <span>Begin Your Journey</span>
                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 gap-4 delay-300 opacity-0 animate-fade-in-up" data-animate>
                <div class="p-6 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/15 hover:border-lime-green/40 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-smile-beam text-lime-green"></i>
                    </div>
                    <h4 class="mb-1 text-lg font-bold text-white font-display">Warm Smiles</h4>
                    <p class="font-sans text-sm text-white/60">People who welcome you like family</p>
                </div>
                <div class="p-6 mt-8 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/15 hover:border-lime-green/40 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-pepper-hot text-lime-green"></i>
                    </div>
                    <h4 class="mb-1 text-lg font-bold text-white font-display">Spiced Aromas</h4>
                    <p class="font-sans text-sm text-white/60">Ceylon cinnamon, cardamom & fresh curry leaves</p>
                </div>
                <div class="p-6 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/15 hover:border-lime-green/40 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-wind text-lime-green"></i>
                    </div>
                    <h4 class="mb-1 text-lg font-bold text-white font-display">Gentle Breezes</h4>
                    <p class="font-sans text-sm text-white/60">Salt air from the Indian Ocean coast</p>
                </div>
                <div class="p-6 mt-8 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/15 hover:border-lime-green/40 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-paw text-lime-green"></i>
                    </div>
                    <h4 class="mb-1 text-lg font-bold text-white font-display">Wildlife Free</h4>
                    <p class="font-sans text-sm text-white/60">Elephants, leopards & blue whales in their home</p>
                </div>
                <div class="col-span-2 p-6 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-lime-green/30 hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-2xl bg-lime-green/25">
                            <i class="text-2xl fas fa-heart text-lime-green"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 text-lg font-bold text-white font-display">Memories Forever</h4>
                            <p class="font-sans text-sm leading-relaxed text-white/65">Moments that stay with you long after you return home</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-20 text-center delay-500 opacity-0 animate-fade-in-up" data-animate>
            <div class="max-w-3xl p-8 mx-auto border rounded-3xl glass-badge border-white/20">
                <i class="block mb-4 text-4xl fas fa-quote-left text-lime-green/40"></i>
                <p class="text-xl font-semibold leading-relaxed text-white lg:text-2xl font-display">
                    "Let us guide you beyond the surface — into the <span class="text-lime-green">true soul of Sri Lanka.</span>"
                </p>
                <div class="flex items-center justify-center gap-3 mt-6">
                    <div class="w-12 h-px rounded bg-lime-green/50"></div>
                    <span class="font-sans text-sm text-white/60">Ceylon Chronicles Tours</span>
                    <div class="w-12 h-px rounded bg-lime-green/50"></div>
                </div>
            </div>
        </div>
    </div>
    <style>
        @keyframes slowZoom {
            0% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1.12);
            }
        }
    </style>
</section>

<!-- ========== EXPERIENCES SECTION ========== -->
<section id="experiences" class="relative py-20 overflow-hidden lg:py-32 bg-cream">
    <div class="absolute inset-0 opacity-30" aria-hidden="true">
        <div class="absolute rounded-full top-20 left-10 w-72 h-72 bg-lime-green/10 blur-3xl"></div>
        <div class="absolute rounded-full bottom-20 right-10 w-96 h-96 bg-dark-green/10 blur-3xl"></div>
    </div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Our Experiences</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                Signature <span class="text-lime-green">Experiences</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg leading-relaxed text-gray-700">Handcrafted adventures that showcase the very best of Sri Lanka's natural beauty and rich heritage</p>
            <div class="w-24 h-1 mx-auto mt-6 bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
            <div class="overflow-hidden delay-100 bg-white shadow-lg opacity-0 card-hover rounded-2xl group animate-fade-in-up" data-animate>
                <div class="relative h-56 img-overlay">
                    <img src="{{ asset('images/dabulla.jpg') }}" alt="Dambulla Cave Temple, UNESCO World Heritage Site" class="object-cover w-full h-full" loading="lazy">
                    <div class="absolute px-3 py-1 border rounded-full top-4 right-4 bg-white/90 backdrop-blur-sm border-lime-green/20">
                        <span class="font-sans text-xs font-bold text-lime-green">UNESCO Site</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center mb-4 transition-transform duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-landmark text-lime-green"></i>
                    </div>
                    <h3 class="mb-3 text-2xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-lime-green">Ancient Wonders</h3>
                    <p class="mb-4 font-sans leading-relaxed text-gray-600">Explore UNESCO World Heritage Sites including Sigiriya Rock Fortress and the mystical Dambulla Cave Temple.</p>
                    <a href="services" class="inline-flex items-center gap-2 font-sans font-semibold transition-all duration-300 text-lime-green hover:gap-4">
                        <span>Learn More</span>
                        <i class="text-sm fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="overflow-hidden delay-200 bg-white shadow-lg opacity-0 card-hover rounded-2xl group animate-fade-in-up" data-animate>
                <div class="relative h-56 img-overlay">
                    <img src="{{ asset('images/yala.jpg') }}" alt="Leopard at Yala National Park wildlife safari" class="object-cover w-full h-full" loading="lazy">
                    <div class="absolute px-3 py-1 border rounded-full top-4 right-4 bg-white/90 backdrop-blur-sm border-lime-green/20">
                        <span class="font-sans text-xs font-bold text-lime-green">Popular</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center mb-4 transition-transform duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-dark-green/20 to-dark-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-paw text-dark-green"></i>
                    </div>
                    <h3 class="mb-3 text-2xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-lime-green">Wildlife Safari</h3>
                    <p class="mb-4 font-sans leading-relaxed text-gray-600">Witness majestic elephants and elusive leopards in their natural habitat at Yala National Park.</p>
                    <a href="services" class="inline-flex items-center gap-2 font-sans font-semibold transition-all duration-300 text-lime-green hover:gap-4">
                        <span>Learn More</span>
                        <i class="text-sm fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="overflow-hidden delay-300 bg-white shadow-lg opacity-0 card-hover rounded-2xl group animate-fade-in-up" data-animate>
                <div class="relative h-56 img-overlay">
                    <img src="{{ asset('images/beach.jpg') }}" alt="Pristine beach with palm trees in Sri Lanka" class="object-cover w-full h-full" loading="lazy">
                    <div class="absolute px-3 py-1 border rounded-full top-4 right-4 bg-white/90 backdrop-blur-sm border-lime-green/20">
                        <span class="font-sans text-xs font-bold text-lime-green">Relaxation</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center mb-4 transition-transform duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-umbrella-beach text-lime-green"></i>
                    </div>
                    <h3 class="mb-3 text-2xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-lime-green">Beach Paradise</h3>
                    <p class="mb-4 font-sans leading-relaxed text-gray-600">Relax on pristine golden sands and crystal-clear turquoise waters of the Indian Ocean coastline.</p>
                    <a href="services" class="inline-flex items-center gap-2 font-sans font-semibold transition-all duration-300 text-lime-green hover:gap-4">
                        <span>Learn More</span>
                        <i class="text-sm fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow-lg opacity-0 card-hover rounded-2xl group animate-fade-in-up delay-400" data-animate>
                <div class="relative h-56 img-overlay">
                    <img src="{{ asset('images/culture.jpg') }}" alt="Tea plantations hill country Sri Lanka" class="object-cover w-full h-full" loading="lazy">
                    <div class="absolute px-3 py-1 border rounded-full top-4 right-4 bg-white/90 backdrop-blur-sm border-lime-green/20">
                        <span class="font-sans text-xs font-bold text-lime-green">Scenic</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center mb-4 transition-transform duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-dark-green/20 to-dark-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-mountain text-dark-green"></i>
                    </div>
                    <h3 class="mb-3 text-2xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-lime-green">Hill Country</h3>
                    <p class="mb-4 font-sans leading-relaxed text-gray-600">Discover misty mountains, lush tea plantations, and breathtaking waterfalls in the cool central highlands.</p>
                    <a href="services" class="inline-flex items-center gap-2 font-sans font-semibold transition-all duration-300 text-lime-green hover:gap-4">
                        <span>Learn More</span>
                        <i class="text-sm fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-16 text-center delay-500 opacity-0 animate-fade-in-up" data-animate>
            <p class="mb-6 font-sans text-lg text-gray-600">Can't find what you're looking for? We create custom experiences tailored to your dreams.</p>
            <a href="contact"
                class="inline-flex items-center gap-3 px-8 py-4 font-sans font-bold text-white transition-all duration-300 rounded-full shadow-lg bg-gradient-to-r from-lime-green to-forest-green-600 hover:from-lime-green-600 hover:to-forest-green-700 hover:shadow-2xl hover:shadow-lime-green/30 hover:scale-105 group">
                <i class="fas fa-magic"></i>
                <span>Create Custom Experience</span>
                <i class="transition-transform transform fas fa-arrow-right group-hover:translate-x-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- ========== TESTIMONIALS SECTION ========== -->
<section id="testimonials" class="relative py-20 overflow-hidden lg:py-32 bg-gradient-to-br from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute w-64 h-64 rounded-full top-20 left-20 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute bg-white rounded-full bottom-20 right-20 w-96 h-96 blur-3xl animate-float" style="animation-delay:1s;"></div>
    </div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full glass-badge border-white/30">
                <i class="text-sm fas fa-quote-left text-lime-green"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Client Stories</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold text-white lg:text-5xl font-display">
                What Our <span class="text-lime-green">Clients Say</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-white/80">Real experiences from travelers who've embarked on unforgettable journeys with us</p>
        </div>

        <div class="grid gap-8 md:grid-cols-3">
            <div class="relative p-8 overflow-hidden transition-all duration-500 delay-100 bg-white opacity-0 rounded-2xl animate-fade-in-up hover:scale-105" data-animate>
                <div class="absolute text-6xl top-4 right-4 text-lime-green/10"><i class="fas fa-quote-right"></i></div>
                <div class="flex items-center gap-1 mb-4">
                    <i class="fas fa-star text-lime-green"></i><i class="fas fa-star text-lime-green"></i>
                    <i class="fas fa-star text-lime-green"></i><i class="fas fa-star text-lime-green"></i>
                    <i class="fas fa-star text-lime-green"></i>
                    <span class="ml-2 font-sans text-sm font-semibold text-lime-green">Excellent</span>
                </div>
                <p class="mb-6 font-sans text-base italic leading-relaxed text-gray-700">"An absolutely magical experience! The attention to detail and personalized service made our Sri Lankan adventure unforgettable. Every destination exceeded our expectations."</p>
                <div class="inline-flex items-center gap-1 px-3 py-1 mb-4 font-sans text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle"></i> Verified Guest
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-12 h-12 text-lg font-bold text-white rounded-full bg-gradient-to-br from-dark-green to-forest-green">SJ</div>
                    <div>
                        <p class="text-base font-semibold text-dark-green font-display">Sarah Johnson</p>
                        <p class="font-sans text-sm text-gray-600"><i class="mr-1 fas fa-map-marker-alt text-lime-green"></i>United Kingdom</p>
                    </div>
                </div>
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <span class="font-sans text-xs font-semibold tracking-wide text-gray-500 uppercase"><i class="mr-1 fas fa-suitcase"></i>Cultural Tour • 12 Days</span>
                </div>
            </div>

            <div class="relative p-8 overflow-hidden transition-all duration-500 delay-200 bg-white opacity-0 rounded-2xl animate-fade-in-up hover:scale-105" data-animate>
                <div class="absolute text-6xl top-4 right-4 text-lime-green/10"><i class="fas fa-quote-right"></i></div>
                <div class="flex items-center gap-1 mb-4">
                    <i class="fas fa-star text-lime-green"></i><i class="fas fa-star text-lime-green"></i>
                    <i class="fas fa-star text-lime-green"></i><i class="fas fa-star text-lime-green"></i>
                    <i class="fas fa-star text-lime-green"></i>
                    <span class="ml-2 font-sans text-sm font-semibold text-lime-green">Outstanding</span>
                </div>
                <p class="mb-6 font-sans text-base italic leading-relaxed text-gray-700">"The wildlife safari was beyond incredible! Our guide's knowledge and passion brought every moment to life. This trip created memories we'll treasure forever."</p>
                <div class="inline-flex items-center gap-1 px-3 py-1 mb-4 font-sans text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle"></i> Verified Guest
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-12 h-12 text-lg font-bold text-white rounded-full bg-gradient-to-br from-lime-green to-forest-green">MP</div>
                    <div>
                        <p class="text-base font-semibold text-dark-green font-display">Michael Peterson</p>
                        <p class="font-sans text-sm text-gray-600"><i class="mr-1 fas fa-map-marker-alt text-lime-green"></i>United States</p>
                    </div>
                </div>
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <span class="font-sans text-xs font-semibold tracking-wide text-gray-500 uppercase"><i class="mr-1 fas fa-binoculars"></i>Wildlife Safari • 8 Days</span>
                </div>
            </div>

            <div class="relative p-8 overflow-hidden transition-all duration-500 delay-300 bg-white opacity-0 rounded-2xl animate-fade-in-up hover:scale-105" data-animate>
                <div class="absolute text-6xl top-4 right-4 text-lime-green/10"><i class="fas fa-quote-right"></i></div>
                <div class="flex items-center gap-1 mb-4">
                    <i class="fas fa-star text-lime-green"></i><i class="fas fa-star text-lime-green"></i>
                    <i class="fas fa-star text-lime-green"></i><i class="fas fa-star text-lime-green"></i>
                    <i class="fas fa-star text-lime-green"></i>
                    <span class="ml-2 font-sans text-sm font-semibold text-lime-green">Perfect</span>
                </div>
                <p class="mb-6 font-sans text-base italic leading-relaxed text-gray-700">"From the moment we landed to our departure, everything was seamless. The cultural experiences were authentic and deeply moving. Highly recommend!"</p>
                <div class="inline-flex items-center gap-1 px-3 py-1 mb-4 font-sans text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle"></i> Verified Guest
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-12 h-12 text-lg font-bold text-white rounded-full bg-gradient-to-br from-dark-green to-forest-green">EM</div>
                    <div>
                        <p class="text-base font-semibold text-dark-green font-display">Emma Martinez</p>
                        <p class="font-sans text-sm text-gray-600"><i class="mr-1 fas fa-map-marker-alt text-lime-green"></i>Australia</p>
                    </div>
                </div>
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <span class="font-sans text-xs font-semibold tracking-wide text-gray-500 uppercase"><i class="mr-1 fas fa-users"></i>Family Tour • 10 Days</span>
                </div>
            </div>
        </div>

        <div class="relative p-8 mt-20 overflow-hidden opacity-0 rounded-3xl animate-fade-in-up delay-400"
            style="background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.15);" data-animate>
            <div class="relative z-10 grid gap-8 text-center md:grid-cols-4">
                <div>
                    <div class="mb-1 text-4xl font-bold lg:text-5xl font-display text-lime-green">15</div>
                    <div class="font-sans text-sm text-white/80">Years of Excellence</div>
                </div>
                <div>
                    <div class="mb-1 text-4xl font-bold lg:text-5xl font-display text-lime-green">10K+</div>
                    <div class="font-sans text-sm text-white/80">Happy Travelers</div>
                </div>
                <div>
                    <div class="mb-1 text-4xl font-bold lg:text-5xl font-display text-lime-green">4.9</div>
                    <div class="font-sans text-sm text-white/80">Average Rating</div>
                </div>
                <div>
                    <div class="mb-1 text-4xl font-bold lg:text-5xl font-display text-lime-green">98%</div>
                    <div class="font-sans text-sm text-white/80">Customer Satisfaction</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section id="cta" class="relative py-20 overflow-hidden pattern-bg lg:py-28">
    <div class="relative z-10 max-w-4xl px-4 mx-auto text-center sm:px-6 lg:px-8">
        <div class="opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/30">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Start Your Journey</span>
            </div>
            <h2 class="mb-6 text-4xl font-bold leading-tight lg:text-5xl font-display text-dark-green">
                Ready to Start Your <span class="text-lime-green">Sri Lankan Adventure?</span>
            </h2>
            <p class="max-w-3xl mx-auto mb-10 font-sans text-xl leading-relaxed text-gray-700">
                Let us design your <strong class="text-dark-green">perfect journey</strong> filled with unforgettable experiences — from just <strong class="text-lime-green">$85 per day.</strong>
            </p>
            <div class="flex flex-col justify-center gap-4 mb-10 sm:flex-row">
                <a href="contact"
                    class="relative inline-flex items-center justify-center gap-3 px-8 py-4 overflow-hidden font-sans text-lg font-bold text-white transition-all rounded-full shadow-lg group btn-shimmer hover:scale-105">
                    <i class="transition-transform fas fa-paper-plane group-hover:translate-x-1"></i>
                    <span>Plan My Trip Now</span>
                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                    <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                </a>
                <a href="services"
                    class="inline-flex items-center justify-center gap-3 px-8 py-4 font-sans text-lg font-bold transition-all duration-300 border-2 rounded-full hover:scale-105 hover:shadow-xl text-dark-green border-dark-green hover:bg-dark-green hover:text-white">
                    <i class="fas fa-map"></i> Browse Services
                </a>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-6 font-sans text-sm text-gray-600">
                <div class="flex items-center gap-2"><i class="text-lg fas fa-shield-alt text-lime-green"></i><span>100% Secure Booking</span></div>
                <div class="hidden w-px h-4 bg-gray-300 sm:block"></div>
                <div class="flex items-center gap-2"><i class="text-lg fas fa-undo text-lime-green"></i><span>Free Cancellation</span></div>
                <div class="hidden w-px h-4 bg-gray-300 sm:block"></div>
                <div class="flex items-center gap-2"><i class="text-lg fas fa-headset text-lime-green"></i><span>24/7 Support</span></div>
            </div>
        </div>
    </div>
</section>

@endsection