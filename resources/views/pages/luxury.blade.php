@extends('layouts.app')

@section('seo_title', 'Luxury Private Sri Lanka Tours — Premium Chauffeur Experience | Travel Ceylon')
@section('seo_description', 'Experience Sri Lanka in ultimate luxury. Private air-conditioned vehicles, professional chauffeur, handpicked boutique hotels and personalised 5-star itineraries from $85/day.')
@section('seo_keywords', 'luxury Sri Lanka tours, premium private tours Sri Lanka, 5-star Sri Lanka travel, luxury chauffeur Sri Lanka, high-end Ceylon tours, private luxury driver Sri Lanka')
@section('seo_url', 'luxury')
@section('seo_image', asset('web/images/luxury-bg.jpg'))

@section('content')
<!-- ========== HERO — CINEMATIC ========== -->
<section class="relative flex items-center justify-center min-h-screen overflow-hidden" aria-label="Luxury Hero">
    <div class="absolute inset-0 z-0">
        <img src="web/images/01.jpg" alt="Sri Lanka luxury private tour scenic view" class="object-cover w-full h-full scale-105" loading="eager" style="transform-origin: center; animation: slowZoom 20s ease-in-out infinite alternate;">
        <!-- Deep layered overlays for cinematic feel -->
        <div class="absolute inset-0 bg-gradient-to-br from-dark-green/80 via-dark-green/50 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-dark-green/90 via-transparent to-dark-green/20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-dark-green/40 via-transparent to-transparent"></div>
    </div>

    <!-- Decorative animated elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute rounded-full top-1/4 right-10 w-[500px] h-[500px] bg-lime-green/5 blur-3xl animate-float"></div>
        <div class="absolute rounded-full bottom-1/4 left-10 w-96 h-96 bg-white/5 blur-3xl animate-pulse-slow"></div>
        <!-- Diagonal decorative lines -->
        <div class="absolute left-0 w-40 h-px opacity-50 top-1/3 bg-gradient-to-r from-lime-green/60 to-transparent"></div>
        <div class="absolute left-0 w-24 h-px top-1/2 bg-gradient-to-r from-lime-green/40 to-transparent opacity-40"></div>
        <div class="absolute right-0 w-32 h-px top-2/3 bg-gradient-to-l from-lime-green/40 to-transparent opacity-40"></div>
        <!-- Floating gem icon -->
        <div class="absolute hidden top-32 right-20 text-lime-green/10 text-9xl animate-float lg:block" style="animation-delay: 1s;">
            <i class="fas fa-gem"></i>
        </div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 grid items-center max-w-6xl gap-16 px-4 pt-24 mx-auto sm:px-6 lg:px-8 lg:grid-cols-2">
        <!-- Left Text -->
        <div>
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 mb-8 font-sans text-sm opacity-0 text-white/60 animate-fade-in-up" aria-label="Breadcrumb">
                <a href="index.html" class="transition-colors hover:text-lime-green">Home</a>
                <i class="text-xs fas fa-chevron-right text-white/30"></i>
                <span class="font-semibold text-lime-green">Luxury Experience</span>
            </nav>

            <!-- Badge -->
            <div class="inline-flex items-center px-5 py-2.5 mb-8 space-x-3 border rounded-full opacity-0 glass-badge border-white/30 animate-fade-in-up">
                <i class="text-sm fas fa-gem text-lime-green animate-pulse"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Affordable Luxury Without Compromise</span>
            </div>

            <!-- Main Heading -->
            <h1 class="mb-6 text-5xl font-bold leading-tight text-white delay-100 opacity-0 lg:text-6xl xl:text-7xl font-display animate-fade-in-up">
                Luxury Is a
                <span class="block mt-1 text-lime-green drop-shadow-[0_0_40px_rgba(107,217,56,0.5)] animate-shimmer">
                    Feeling.
                </span>
                Not a Price Tag.
            </h1>

            <p class="max-w-xl mb-10 font-sans text-xl font-light leading-relaxed delay-200 opacity-0 text-white/90 animate-fade-in-up">
                True luxury is not about five-star hotels. It's about comfort, personal attention, flexibility, and complete peace of mind — available to every traveler.
            </p>

            <div class="flex flex-col gap-4 delay-300 opacity-0 sm:flex-row animate-fade-in-up">
                <a href="contact.html" class="relative inline-flex items-center justify-center gap-3 px-8 py-4 overflow-hidden font-sans text-lg font-bold text-white transition-all rounded-full shadow-lg group btn-shimmer hover:scale-105">
                    <i class="fas fa-gem"></i>
                    <span>Experience the Difference</span>
                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                    <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                </a>
                <a href="#luxury-pillars" class="inline-flex items-center justify-center gap-3 px-8 py-4 font-sans text-lg font-bold text-white transition-all duration-300 border-2 rounded-full border-white/60 hover:bg-white hover:text-dark-green hover:scale-105 glass-button">
                    <i class="fas fa-chevron-down animate-bounce"></i> Explore More
                </a>
            </div>
        </div>

        <!-- Right: Luxury Pillars Preview Cards -->
        <div class="hidden grid-cols-2 gap-4 opacity-0 lg:grid animate-fade-in-up delay-400">
            <div class="p-6 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/20 hover:border-lime-green/40 hover:-translate-y-1 group">
                <div class="flex items-center justify-center w-12 h-12 mb-4 transition-transform rounded-xl bg-lime-green/20 group-hover:scale-110">
                    <i class="text-2xl fas fa-couch text-lime-green"></i>
                </div>
                <h3 class="mb-1 font-bold text-white font-display">Comfort</h3>
                <p class="font-sans text-sm text-white/60">Private AC vehicle, exclusively yours</p>
            </div>
            <div class="p-6 mt-6 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/20 hover:border-lime-green/40 hover:-translate-y-1 group">
                <div class="flex items-center justify-center w-12 h-12 mb-4 transition-transform rounded-xl bg-lime-green/20 group-hover:scale-110">
                    <i class="text-2xl fas fa-user-friends text-lime-green"></i>
                </div>
                <h3 class="mb-1 font-bold text-white font-display">Personal Attention</h3>
                <p class="font-sans text-sm text-white/60">Dedicated driver guide, just for you</p>
            </div>
            <div class="p-6 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/20 hover:border-lime-green/40 hover:-translate-y-1 group">
                <div class="flex items-center justify-center w-12 h-12 mb-4 transition-transform rounded-xl bg-lime-green/20 group-hover:scale-110">
                    <i class="text-2xl fas fa-dove text-lime-green"></i>
                </div>
                <h3 class="mb-1 font-bold text-white font-display">Flexibility</h3>
                <p class="font-sans text-sm text-white/60">Stop whenever you want</p>
            </div>
            <div class="p-6 mt-6 transition-all duration-300 border cursor-default rounded-2xl glass-badge border-white/20 hover:border-lime-green/40 hover:-translate-y-1 group">
                <div class="flex items-center justify-center w-12 h-12 mb-4 transition-transform rounded-xl bg-lime-green/20 group-hover:scale-110">
                    <i class="text-2xl fas fa-shield-alt text-lime-green"></i>
                </div>
                <h3 class="mb-1 font-bold text-white font-display">Peace of Mind</h3>
                <p class="font-sans text-sm text-white/60">No stress. No rigid schedules.</p>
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

<!-- ========== LUXURY REDEFINED STATEMENT SECTION ========== -->
<section class="relative py-20 overflow-hidden bg-gradient-to-br from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute top-0 rounded-full left-1/4 w-96 h-96 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute bottom-0 bg-white rounded-full right-1/4 w-80 h-80 blur-3xl floating" style="animation-delay:2s;"></div>
    </div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(107,217,56,0.4) 1px, transparent 1px); background-size: 35px 35px;" aria-hidden="true"></div>

    <div class="relative z-10 max-w-5xl px-4 mx-auto text-center sm:px-6 lg:px-8">
        <div class="opacity-0 animate-fade-in-up" data-animate>
            <i class="block mb-6 text-6xl lg:text-7xl fas fa-quote-left text-lime-green/20"></i>
            <h2 class="mb-8 text-3xl font-bold leading-relaxed text-white lg:text-4xl xl:text-5xl font-display">
                Luxury is not only about
                <span class="text-lime-green"> five-star hotels.</span><br>
                It is about how you
                <span class="text-lime-green">feel</span> on the journey.
            </h2>
            <p class="max-w-3xl mx-auto font-sans text-xl leading-relaxed text-white/80">
                When every stop is your choice, every pace is your own, and every moment is stress-free — that is true luxury. And we deliver it, starting from just <strong class="text-2xl text-lime-green">$85 per day.</strong>
            </p>
        </div>
    </div>
</section>

<!-- ========== THE FOUR PILLARS OF LUXURY ========== -->
<section id="luxury-pillars" class="relative py-20 overflow-hidden lg:py-32 pattern-bg">
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 rounded-full w-[600px] h-[600px] bg-lime-green/4 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/2 translate-y-1/2 rounded-full w-[600px] h-[600px] bg-dark-green/4 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                <i class="text-sm fas fa-gem text-lime-green animate-pulse"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">The Four Pillars of Luxury</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                What <span class="text-lime-green">True Luxury</span> Means to Us
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">Four principles that define every single private journey we create</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        <!-- Pillar 01 — Comfort -->
        <div class="grid items-center gap-12 opacity-0 mb-28 lg:grid-cols-2 lg:gap-20 animate-slide-in-left" data-animate>
            <div class="relative">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/02.jpg" alt="Private air-conditioned vehicle Sri Lanka luxury comfort" class="object-cover w-full h-[440px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <!-- Number badge -->
                <div class="absolute flex items-center justify-center w-20 h-20 text-white transition-transform duration-500 shadow-2xl -top-6 -left-6 rounded-2xl bg-gradient-to-br from-lime-green to-forest-green shadow-lime-green/30 rotate-6 hover:rotate-0">
                    <div class="text-center">
                        <span class="block text-3xl font-bold leading-none font-display">01</span>
                    </div>
                </div>
                <!-- Float badge -->
                <div class="absolute px-5 py-3 border bottom-6 right-6 rounded-2xl glass-badge border-white/30 backdrop-blur-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fas fa-couch text-lime-green"></i>
                        <span class="font-sans text-sm font-bold text-white">Private & Exclusive</span>
                    </div>
                </div>
            </div>

            <div>
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <i class="text-sm fas fa-couch text-lime-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Pillar 01</span>
                </div>
                <h3 class="mb-5 text-4xl font-bold leading-tight lg:text-5xl font-display text-dark-green">
                    Comfort
                </h3>
                <p class="mb-6 font-sans text-xl leading-relaxed text-gray-700">
                    Travel in a clean, air-conditioned private vehicle — a space that is entirely yours. No strangers. No crowded tour buses. No compromise on personal space.
                </p>
                <div class="mb-8 space-y-4">
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-lime-green/5 border-lime-green/15 hover:border-lime-green/30 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-lime-green/20 group-hover:scale-110"><i class="fas fa-snowflake text-lime-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Air-Conditioned Vehicle</h4>
                            <p class="font-sans text-sm text-gray-600">Stay cool and refreshed even on Sri Lanka's warmest days</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-lime-green/5 border-lime-green/15 hover:border-lime-green/30 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-lime-green/20 group-hover:scale-110"><i class="fas fa-lock text-lime-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">100% Private</h4>
                            <p class="font-sans text-sm text-gray-600">Your vehicle is exclusively reserved for your group alone</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-lime-green/5 border-lime-green/15 hover:border-lime-green/30 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-lime-green/20 group-hover:scale-110"><i class="fas fa-broom text-lime-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Always Clean & Maintained</h4>
                            <p class="font-sans text-sm text-gray-600">Professionally maintained, spotlessly clean before every journey</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pillar 02 — Personal Attention -->
        <div class="grid items-center gap-12 opacity-0 mb-28 lg:grid-cols-2 lg:gap-20 animate-fade-in-up" data-animate>
            <div class="order-2 lg:order-1">
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                    <i class="text-sm fas fa-user-friends text-dark-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">Pillar 02</span>
                </div>
                <h3 class="mb-5 text-4xl font-bold leading-tight lg:text-5xl font-display text-dark-green">
                    Personal Attention
                </h3>
                <p class="mb-6 font-sans text-xl leading-relaxed text-gray-700">
                    From the moment we pick you up to the final drop-off, you have our full, undivided attention. Your experience is our only priority — not a group of 40 other travelers.
                </p>
                <div class="mb-8 space-y-4">
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-dark-green/5 border-dark-green/10 hover:border-dark-green/20 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-dark-green/15 group-hover:scale-110"><i class="fas fa-user-tie text-dark-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Dedicated Driver Guide</h4>
                            <p class="font-sans text-sm text-gray-600">Your own personal chauffeur and local expert, exclusively for you</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-dark-green/5 border-dark-green/10 hover:border-dark-green/20 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-dark-green/15 group-hover:scale-110"><i class="fas fa-comments text-dark-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Fluent English Communication</h4>
                            <p class="font-sans text-sm text-gray-600">Friendly, clear communication throughout — no language barriers</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-dark-green/5 border-dark-green/10 hover:border-dark-green/20 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-dark-green/15 group-hover:scale-110"><i class="fas fa-lightbulb text-dark-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Insider Local Knowledge</h4>
                            <p class="font-sans text-sm text-gray-600">Hidden gems, best restaurants, and local secrets no guidebook reveals</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative order-1 lg:order-2">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/03.jpg" alt="Personal attention private driver guide Sri Lanka" class="object-cover w-full h-[440px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute flex items-center justify-center w-20 h-20 text-white transition-transform duration-500 shadow-2xl -top-6 -right-6 rounded-2xl bg-gradient-to-br from-dark-green to-forest-green -rotate-6 hover:rotate-0">
                    <span class="text-3xl font-bold font-display">02</span>
                </div>
                <div class="absolute px-5 py-3 border bottom-6 left-6 rounded-2xl glass-badge border-white/30 backdrop-blur-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fas fa-star text-lime-green"></i>
                        <span class="font-sans text-sm font-bold text-white">Dedicated to You</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pillar 03 — Flexibility -->
        <div class="grid items-center gap-12 opacity-0 mb-28 lg:grid-cols-2 lg:gap-20 animate-slide-in-left" data-animate>
            <div class="relative">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/04.jpg" alt="Flexible private tour Sri Lanka stop anywhere" class="object-cover w-full h-[440px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute flex items-center justify-center w-20 h-20 text-white transition-transform duration-500 shadow-2xl -top-6 -left-6 rounded-2xl bg-gradient-to-br from-lime-green to-forest-green shadow-lime-green/30 rotate-6 hover:rotate-0">
                    <span class="text-3xl font-bold font-display">03</span>
                </div>
                <div class="absolute px-5 py-3 border bottom-6 right-6 rounded-2xl glass-badge border-white/30 backdrop-blur-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fas fa-dove text-lime-green"></i>
                        <span class="font-sans text-sm font-bold text-white">Your Pace, Your Rules</span>
                    </div>
                </div>
            </div>

            <div>
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <i class="text-sm fas fa-dove text-lime-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Pillar 03</span>
                </div>
                <h3 class="mb-5 text-4xl font-bold leading-tight lg:text-5xl font-display text-dark-green">
                    Flexibility
                </h3>
                <p class="mb-6 font-sans text-xl leading-relaxed text-gray-700">
                    Explore at your own pace. Stop whenever you want — to photograph a breathtaking vista, explore a village market, or simply sit and breathe in the beauty around you.
                </p>
                <div class="mb-8 space-y-4">
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-lime-green/5 border-lime-green/15 hover:border-lime-green/30 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-lime-green/20 group-hover:scale-110"><i class="fas fa-camera text-lime-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Stop Wherever You Want</h4>
                            <p class="font-sans text-sm text-gray-600">Spotted a perfect photo moment? Just say the word — we stop.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-lime-green/5 border-lime-green/15 hover:border-lime-green/30 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-lime-green/20 group-hover:scale-110"><i class="fas fa-clock text-lime-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">No Rigid Schedules</h4>
                            <p class="font-sans text-sm text-gray-600">Spend as long as you like at any attraction. Your timeline is your own.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-lime-green/5 border-lime-green/15 hover:border-lime-green/30 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-lime-green/20 group-hover:scale-110"><i class="fas fa-hotel text-lime-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Choose Your Own Hotels</h4>
                            <p class="font-sans text-sm text-gray-600">No forced bookings. Stay wherever you prefer, at any budget level.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pillar 04 — Peace of Mind -->
        <div class="grid items-center gap-12 opacity-0 lg:grid-cols-2 lg:gap-20 animate-fade-in-up" data-animate>
            <div class="order-2 lg:order-1">
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                    <i class="text-sm fas fa-shield-alt text-dark-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">Pillar 04</span>
                </div>
                <h3 class="mb-5 text-4xl font-bold leading-tight lg:text-5xl font-display text-dark-green">
                    Peace of Mind
                </h3>
                <p class="mb-6 font-sans text-xl leading-relaxed text-gray-700">
                    Enjoy Sri Lanka without stress, pressure, or rigid schedules. From airport pickup to final drop-off, every detail is handled — so you can be fully present in every magical moment.
                </p>
                <div class="mb-8 space-y-4">
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-dark-green/5 border-dark-green/10 hover:border-dark-green/20 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-dark-green/15 group-hover:scale-110"><i class="fas fa-dollar-sign text-dark-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">No Hidden Costs</h4>
                            <p class="font-sans text-sm text-gray-600">$85/day or $1/km — transparent pricing, zero surprises</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-dark-green/5 border-dark-green/10 hover:border-dark-green/20 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-dark-green/15 group-hover:scale-110"><i class="fas fa-headset text-dark-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">24/7 Support</h4>
                            <p class="font-sans text-sm text-gray-600">We are always reachable — any time, day or night</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all border rounded-xl bg-dark-green/5 border-dark-green/10 hover:border-dark-green/20 group">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 transition-transform rounded-lg bg-dark-green/15 group-hover:scale-110"><i class="fas fa-plane-arrival text-dark-green"></i></div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Seamless Logistics</h4>
                            <p class="font-sans text-sm text-gray-600">Airport pickup, hotel transfers, and route planning all taken care of</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative order-1 lg:order-2">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/01.jpg" alt="Peace of mind luxury tour Sri Lanka" class="object-cover w-full h-[440px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute flex items-center justify-center w-20 h-20 text-white transition-transform duration-500 shadow-2xl -top-6 -right-6 rounded-2xl bg-gradient-to-br from-dark-green to-forest-green -rotate-6 hover:rotate-0">
                    <span class="text-3xl font-bold font-display">04</span>
                </div>
                <div class="absolute px-5 py-3 border bottom-6 left-6 rounded-2xl glass-badge border-white/30 backdrop-blur-xl">
                    <div class="flex items-center gap-3">
                        <i class="text-xl fas fa-shield-alt text-lime-green"></i>
                        <span class="font-sans text-sm font-bold text-white">Stress-Free Guarantee</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== THE EXPERIENCE STRIP ========== -->
<section class="relative py-20 overflow-hidden bg-gradient-to-br from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute rounded-full top-10 left-20 w-72 h-72 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute rounded-full bottom-10 right-20 w-96 h-96 bg-cream blur-3xl floating" style="animation-delay:1.5s;"></div>
    </div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(107,217,56,0.3) 1px, transparent 1px); background-size: 28px 28px;" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center opacity-0 mb-14 animate-fade-in-up" data-animate>
            <h2 class="mb-4 text-3xl font-bold text-white lg:text-4xl font-display">What Traveling with Us <span class="text-lime-green">Feels Like</span></h2>
            <p class="max-w-xl mx-auto font-sans text-lg text-white/70">A day in your private luxury Sri Lanka experience</p>
        </div>

        <!-- Timeline / Journey Steps -->
        <div class="relative max-w-4xl mx-auto">
            <!-- Vertical line -->
            <div class="absolute left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-lime-green/60 via-lime-green/30 to-transparent hidden lg:block" aria-hidden="true"></div>

            <!-- Step 1 -->
            <div class="relative flex items-center gap-8 mb-12 opacity-0 animate-slide-in-left lg:justify-start" data-animate>
                <div class="w-full lg:w-5/12">
                    <div class="p-6 transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-xl bg-lime-green/30"><i class="text-xl fas fa-plane-arrival text-lime-green"></i></div>
                            <div><span class="font-sans text-xs font-bold tracking-wider uppercase text-lime-green">Morning</span>
                                <h4 class="text-lg font-bold text-white font-display">Seamless Airport Pickup</h4>
                            </div>
                        </div>
                        <p class="font-sans leading-relaxed text-white/70">Your driver is waiting at arrivals with a name board. Clean vehicle, cold water, big smile. The adventure begins immediately.</p>
                    </div>
                </div>
                <div class="absolute z-10 items-center justify-center flex-shrink-0 hidden w-12 h-12 -translate-x-1/2 rounded-full shadow-lg lg:flex bg-lime-green shadow-lime-green/50 left-1/2">
                    <i class="text-sm text-white fas fa-plane-arrival"></i>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="relative flex items-center gap-8 mb-12 opacity-0 animate-fade-in-up lg:justify-end" data-animate>
                <div class="absolute z-10 items-center justify-center flex-shrink-0 hidden w-12 h-12 -translate-x-1/2 border-2 rounded-full shadow-lg lg:flex bg-dark-green border-lime-green left-1/2">
                    <i class="text-sm fas fa-landmark text-lime-green"></i>
                </div>
                <div class="w-full lg:w-5/12 lg:ml-auto">
                    <div class="p-6 transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-xl bg-lime-green/30"><i class="text-xl fas fa-landmark text-lime-green"></i></div>
                            <div><span class="font-sans text-xs font-bold tracking-wider uppercase text-lime-green">Late Morning</span>
                                <h4 class="text-lg font-bold text-white font-display">First Destination at Your Pace</h4>
                            </div>
                        </div>
                        <p class="font-sans leading-relaxed text-white/70">No rush. Spend as long as you like exploring. Your driver shares stories and knowledge — no information overload, just what you want to know.</p>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="relative flex items-center gap-8 mb-12 opacity-0 animate-slide-in-left lg:justify-start" data-animate>
                <div class="w-full lg:w-5/12">
                    <div class="p-6 transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-xl bg-lime-green/30"><i class="text-xl fas fa-camera text-lime-green"></i></div>
                            <div><span class="font-sans text-xs font-bold tracking-wider uppercase text-lime-green">Afternoon</span>
                                <h4 class="text-lg font-bold text-white font-display">Spontaneous Stops</h4>
                            </div>
                        </div>
                        <p class="font-sans leading-relaxed text-white/70">See something beautiful? Say "stop" — and we stop. A spice garden, a waterfall, a stunning viewpoint. Every surprise is a gift.</p>
                    </div>
                </div>
                <div class="absolute z-10 items-center justify-center flex-shrink-0 hidden w-12 h-12 -translate-x-1/2 border-2 rounded-full shadow-lg lg:flex bg-dark-green border-lime-green left-1/2">
                    <i class="text-sm fas fa-camera text-lime-green"></i>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="relative flex items-center gap-8 opacity-0 animate-fade-in-up lg:justify-end" data-animate>
                <div class="absolute z-10 items-center justify-center flex-shrink-0 hidden w-12 h-12 -translate-x-1/2 rounded-full shadow-lg lg:flex bg-lime-green shadow-lime-green/50 left-1/2">
                    <i class="text-sm text-white fas fa-hotel"></i>
                </div>
                <div class="w-full lg:w-5/12 lg:ml-auto">
                    <div class="p-6 transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-xl bg-lime-green/30"><i class="text-xl fas fa-hotel text-lime-green"></i></div>
                            <div><span class="font-sans text-xs font-bold tracking-wider uppercase text-lime-green">Evening</span>
                                <h4 class="text-lg font-bold text-white font-display">Your Hotel, Your Choice</h4>
                            </div>
                        </div>
                        <p class="font-sans leading-relaxed text-white/70">Dropped at your chosen accommodation — whether a boutique villa, eco lodge, or comfortable guesthouse. No pressure. No commission schemes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== LUXURY VS STANDARD COMPARISON ========== -->
<section class="relative py-20 overflow-hidden bg-white lg:py-28">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-br from-lime-green/5 to-transparent rounded-full blur-3xl -translate-y-1/2 translate-x-1/2" aria-hidden="true"></div>
    <div class="relative z-10 max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                <i class="text-sm fas fa-balance-scale text-lime-green"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">The Real Difference</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                Our Luxury vs <span class="text-lime-green">The Alternative</span>
            </h2>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        <div class="grid gap-8 opacity-0 lg:grid-cols-2 animate-fade-in-up" data-animate>
            <!-- Standard Tours -->
            <div class="p-8 border border-gray-200 rounded-3xl bg-gray-50">
                <div class="flex items-center gap-4 mb-8">
                    <div class="flex items-center justify-center bg-red-100 w-14 h-14 rounded-2xl"><i class="text-2xl text-red-400 fas fa-bus"></i></div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-700 font-display">Standard Group Tours</h3>
                        <p class="font-sans text-sm text-gray-500">The typical Sri Lanka experience</p>
                    </div>
                </div>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 pb-4 border-b border-gray-100">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-red-100 flex-shrink-0 mt-0.5"><i class="text-xs text-red-400 fas fa-times"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-gray-700">Crowded tour buses</p>
                            <p class="font-sans text-sm text-gray-500">30–40 strangers sharing your experience</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 pb-4 border-b border-gray-100">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-red-100 flex-shrink-0 mt-0.5"><i class="text-xs text-red-400 fas fa-times"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-gray-700">Fixed rigid itineraries</p>
                            <p class="font-sans text-sm text-gray-500">No flexibility — go where the bus goes</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 pb-4 border-b border-gray-100">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-red-100 flex-shrink-0 mt-0.5"><i class="text-xs text-red-400 fas fa-times"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-gray-700">Hidden fees everywhere</p>
                            <p class="font-sans text-sm text-gray-500">Driver meals, accommodations, tips all extra</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 pb-4 border-b border-gray-100">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-red-100 flex-shrink-0 mt-0.5"><i class="text-xs text-red-400 fas fa-times"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-gray-700">Forced hotel bookings</p>
                            <p class="font-sans text-sm text-gray-500">Pay commission prices, not your preferred choice</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-red-100 flex-shrink-0 mt-0.5"><i class="text-xs text-red-400 fas fa-times"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-gray-700">Rushed at every stop</p>
                            <p class="font-sans text-sm text-gray-500">10 minutes at Sigiriya, then back to the bus</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Ceylon Chronicles Luxury -->
            <div class="p-8 border-2 rounded-3xl bg-gradient-to-br from-lime-green/8 to-dark-green/5 border-lime-green/30">
                <div class="flex items-center gap-4 mb-8">
                    <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-lime-green/20"><i class="text-2xl fas fa-gem text-lime-green"></i></div>
                    <div>
                        <h3 class="text-xl font-bold text-dark-green font-display">Ceylon Chronicles Luxury</h3>
                        <p class="font-sans text-sm font-semibold text-lime-green">The difference you deserve</p>
                    </div>
                </div>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 pb-4 border-b border-lime-green/15">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-lime-green/20 flex-shrink-0 mt-0.5"><i class="text-xs fas fa-check text-lime-green"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-dark-green">100% private vehicle</p>
                            <p class="font-sans text-sm text-gray-600">Just you and your travel companions, always</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 pb-4 border-b border-lime-green/15">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-lime-green/20 flex-shrink-0 mt-0.5"><i class="text-xs fas fa-check text-lime-green"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-dark-green">Fully flexible itinerary</p>
                            <p class="font-sans text-sm text-gray-600">Change plans mid-journey whenever you feel like it</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 pb-4 border-b border-lime-green/15">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-lime-green/20 flex-shrink-0 mt-0.5"><i class="text-xs fas fa-check text-lime-green"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-dark-green">$85/day all-inclusive</p>
                            <p class="font-sans text-sm text-gray-600">Complete transparency — no hidden charges</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 pb-4 border-b border-lime-green/15">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-lime-green/20 flex-shrink-0 mt-0.5"><i class="text-xs fas fa-check text-lime-green"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-dark-green">Total hotel freedom</p>
                            <p class="font-sans text-sm text-gray-600">Sleep wherever you choose — budget or boutique</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full bg-lime-green/20 flex-shrink-0 mt-0.5"><i class="text-xs fas fa-check text-lime-green"></i></div>
                        <div>
                            <p class="font-sans font-semibold text-dark-green">Linger as long as you love</p>
                            <p class="font-sans text-sm text-gray-600">One hour at Sigiriya? Three hours? Your call.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ========== PRICING TRANSPARENCY SECTION ========== -->
<section class="relative py-20 overflow-hidden pattern-bg lg:py-24">
    <div class="relative z-10 max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="text-center opacity-0 mb-14 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                <i class="text-sm fas fa-tag text-dark-green"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">Affordable Luxury Pricing</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                Luxury That's <span class="text-lime-green">Within Reach</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">Simple, honest pricing. No packages, no bundles, no surprises.</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-dark-green to-transparent"></div>
        </div>

        <div class="grid gap-6 opacity-0 md:grid-cols-2 animate-fade-in-up" data-animate>
            <!-- Option A -->
            <div class="relative p-8 overflow-hidden transition-all duration-500 border-2 rounded-3xl border-lime-green/30 bg-gradient-to-br from-lime-green/5 to-white hover:border-lime-green/50 hover:shadow-2xl hover:shadow-lime-green/10 group">
                <div class="absolute top-4 right-4"><span class="px-3 py-1 font-sans text-xs font-bold text-white uppercase rounded-full bg-lime-green">Most Popular</span></div>
                <div class="flex items-center justify-center w-16 h-16 mb-6 transition-transform rounded-2xl bg-lime-green/20 group-hover:scale-110">
                    <i class="text-3xl fas fa-sun text-lime-green"></i>
                </div>
                <h3 class="mb-2 text-2xl font-bold font-display text-dark-green">Per Day Rate</h3>
                <div class="flex items-baseline gap-2 mb-4">
                    <span class="text-6xl font-bold font-display text-lime-green">$85</span>
                    <span class="font-sans text-lg text-gray-500">/ day</span>
                </div>
                <p class="mb-6 font-sans leading-relaxed text-gray-600">Best for multi-day tours. One flat daily rate for your private vehicle and professional driver guide.</p>
                <ul class="mb-6 space-y-2">
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>Private AC vehicle all day</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>Professional driver guide included</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>Fuel & tolls included</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>Airport pickup on arrival day</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>No minimum day requirement</li>
                </ul>
                <a href="contact.html" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-2xl bg-gradient-to-r from-lime-green to-forest-green-600 text-white font-bold font-sans hover:shadow-lg hover:shadow-lime-green/30 hover:scale-105 transition-all duration-300">
                    <span>Book at $85/day</span><i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Option B -->
            <div class="relative p-8 overflow-hidden transition-all duration-500 border-2 rounded-3xl border-dark-green/20 bg-gradient-to-br from-dark-green/5 to-white hover:border-dark-green/40 hover:shadow-2xl group">
                <div class="flex items-center justify-center w-16 h-16 mb-6 transition-transform rounded-2xl bg-dark-green/15 group-hover:scale-110">
                    <i class="text-3xl fas fa-road text-dark-green"></i>
                </div>
                <h3 class="mb-2 text-2xl font-bold font-display text-dark-green">Per Kilometer Rate</h3>
                <div class="flex items-baseline gap-2 mb-4">
                    <span class="text-6xl font-bold font-display text-dark-green">$1</span>
                    <span class="font-sans text-lg text-gray-500">/ km</span>
                </div>
                <p class="mb-6 font-sans leading-relaxed text-gray-600">Ideal for shorter trips or specific point-to-point transfers. Pay only for the distance you travel.</p>
                <ul class="mb-6 space-y-2">
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>Perfect for airport transfers</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>City to city routes</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>Fuel & driver included</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>No hidden surcharges</li>
                    <li class="flex items-center gap-2 font-sans text-sm text-gray-700"><i class="flex-shrink-0 fas fa-check text-lime-green"></i>Calculated transparently upfront</li>
                </ul>
                <a href="contact.html" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-2xl bg-gradient-to-r from-dark-green to-forest-green text-white font-bold font-sans hover:shadow-lg hover:scale-105 transition-all duration-300 border-2 border-dark-green">
                    <span>Book at $1/km</span><i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Guarantee strip -->
        <div class="p-6 mt-10 text-center border opacity-0 rounded-2xl bg-lime-green/5 border-lime-green/20 animate-fade-in-up" data-animate>
            <p class="mb-1 text-lg font-semibold text-dark-green font-display">
                <i class="mr-2 fas fa-shield-alt text-lime-green"></i>Our Guarantee
            </p>
            <p class="font-sans text-gray-600">The price we quote is the price you pay. No driver accommodation fee. No surprise fuel surcharge. No meal charges. <strong class="text-dark-green">Zero hidden costs.</strong></p>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="relative py-20 overflow-hidden bg-gradient-to-br from-dark-green via-forest-green to-dark-green lg:py-28">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute rounded-full top-10 right-20 w-80 h-80 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute bg-white rounded-full bottom-10 left-20 w-96 h-96 blur-3xl floating" style="animation-delay:1.5s;"></div>
    </div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(107,217,56,0.3) 1px, transparent 1px); background-size: 30px 30px;" aria-hidden="true"></div>

    <div class="relative z-10 max-w-4xl px-4 mx-auto text-center sm:px-6 lg:px-8">
        <div class="opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-5 py-2.5 mb-8 space-x-3 border rounded-full glass-badge border-white/30">
                <i class="text-sm fas fa-gem text-lime-green animate-pulse"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Experience Affordable Luxury</span>
            </div>
            <h2 class="mb-6 text-4xl font-bold leading-tight text-white lg:text-5xl font-display">
                Ready to Travel <span class="text-lime-green">Your Way?</span>
            </h2>
            <p class="max-w-3xl mx-auto mb-10 font-sans text-xl leading-relaxed text-white/85">
                Comfort. Personal attention. Flexibility. Peace of mind. Your Sri Lanka luxury journey starts from just <strong class="text-2xl text-lime-green">$85</strong> per day.
            </p>
            <div class="flex flex-col justify-center gap-4 mb-12 sm:flex-row">
                <a href="contact.html" class="relative inline-flex items-center justify-center gap-3 px-8 py-4 overflow-hidden font-sans text-lg font-bold text-white transition-all rounded-full shadow-lg group btn-shimmer hover:scale-105">
                    <i class="fas fa-paper-plane"></i>
                    <span>Plan My Luxury Trip</span>
                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                    <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                </a>
                <a href="services.html" class="inline-flex items-center justify-center gap-3 px-8 py-4 font-sans text-lg font-bold text-white transition-all duration-300 border-2 rounded-full border-white/70 hover:bg-white hover:text-dark-green hover:scale-105 glass-button">
                    <i class="fas fa-map"></i> Browse Services
                </a>
            </div>
            <!-- Trust badges -->
            <div class="grid max-w-2xl grid-cols-2 gap-4 mx-auto md:grid-cols-4">
                <div class="p-3 text-center border rounded-xl bg-white/10 border-white/20 backdrop-blur-sm">
                    <i class="block mb-2 text-2xl fas fa-shield-alt text-lime-green"></i>
                    <p class="font-sans text-xs font-bold text-white">No Hidden Fees</p>
                </div>
                <div class="p-3 text-center border rounded-xl bg-white/10 border-white/20 backdrop-blur-sm">
                    <i class="block mb-2 text-2xl fas fa-car text-lime-green"></i>
                    <p class="font-sans text-xs font-bold text-white">Private Vehicle</p>
                </div>
                <div class="p-3 text-center border rounded-xl bg-white/10 border-white/20 backdrop-blur-sm">
                    <i class="block mb-2 text-2xl fas fa-clock text-lime-green"></i>
                    <p class="font-sans text-xs font-bold text-white">Flexible Schedule</p>
                </div>
                <div class="p-3 text-center border rounded-xl bg-white/10 border-white/20 backdrop-blur-sm">
                    <i class="block mb-2 text-2xl fas fa-star text-lime-green"></i>
                    <p class="font-sans text-xs font-bold text-white">4.9/5 Rating</p>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection