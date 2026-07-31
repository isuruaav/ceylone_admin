@extends('layouts.app')

@section('seo_title', 'About Us — Travel Ceylon')
@section('seo_description', 'Learn about Travel Ceylon...')

@section('content')
<!-- ========== HERO / PAGE HEADER ========== -->
<section class="relative flex items-center justify-center overflow-hidden min-h-[70vh]" aria-label="About Us Hero">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="web/images/01.jpg" alt="Sri Lanka scenic landscape" class="object-cover w-full h-full" loading="eager">
        <div class="absolute inset-0 hero-overlay"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-dark-green/30 via-transparent to-dark-green/60"></div>
        <!-- Animated Orbs -->
        <div class="absolute rounded-full top-20 right-20 w-96 h-96 bg-lime-green/10 blur-3xl animate-float opacity-30"></div>
        <div class="absolute rounded-full bottom-20 left-20 w-80 h-80 bg-white/5 blur-3xl animate-pulse-slow opacity-30"></div>
    </div>

    <!-- Decorative Lines -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 left-10 w-20 h-0.5 bg-gradient-to-r from-lime-green to-transparent opacity-30 animate-slide-in-left delay-500"></div>
        <div class="absolute top-1/3 right-10 w-32 h-0.5 bg-gradient-to-l from-lime-green to-transparent opacity-30 animate-slide-in-right delay-600"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-4xl px-4 pt-24 mx-auto text-center sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center justify-center gap-2 mb-6 font-sans text-sm opacity-0 text-white/70 animate-fade-in-up" aria-label="Breadcrumb">
            <a href="index.html" class="transition-colors hover:text-lime-green">Home</a>
            <i class="text-xs fas fa-chevron-right text-white/40"></i>
            <span class="font-semibold text-lime-green">About Us</span>
        </nav>

        <!-- Badge -->
        <div class="inline-flex items-center px-4 py-2 mb-8 space-x-2 border rounded-full opacity-0 glass-badge border-white/30 animate-fade-in-up">
            <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
            <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Our Story</span>
        </div>

        <!-- Heading -->
        <h1 class="mb-6 text-4xl font-bold leading-tight text-white delay-100 opacity-0 sm:text-5xl md:text-6xl font-display animate-fade-in-up">
            About <span class="text-lime-green drop-shadow-[0_0_30px_rgba(107,217,56,0.6)] animate-shimmer">Ceylon Chronicles Tours</span>
        </h1>

        <!-- Tagline -->
        <p class="max-w-2xl mx-auto mb-8 font-sans text-xl font-light leading-relaxed delay-200 opacity-0 text-white/90 animate-fade-in-up">
            Honest. Flexible. Premium. — Private Sri Lanka tours without hidden costs.
        </p>

        <!-- Quick Stats -->
        <div class="flex flex-wrap items-center justify-center gap-6 delay-300 opacity-0 animate-fade-in-up">
            <div class="flex items-center space-x-2 font-sans text-white/80">
                <i class="text-lg fas fa-star text-lime-green"></i>
                <span class="text-sm"><strong class="font-bold text-white">4.9/5</strong> Rating</span>
            </div>
            <div class="hidden w-px h-4 sm:block bg-white/30"></div>
            <div class="flex items-center space-x-2 font-sans text-white/80">
                <i class="text-lg fas fa-users text-lime-green"></i>
                <span class="text-sm"><strong class="font-bold text-white">10,000+</strong> Travelers</span>
            </div>
            <div class="hidden w-px h-4 sm:block bg-white/30"></div>
            <div class="flex items-center space-x-2 font-sans text-white/80">
                <i class="text-lg fas fa-award text-lime-green"></i>
                <span class="text-sm"><strong class="font-bold text-white">15+</strong> Years</span>
            </div>
        </div>
    </div>

   
</section>

<!-- ========== OUR STORY / VISION SECTION ========== -->
<section id="our-story" class="relative py-20 overflow-hidden lg:py-32 pattern-bg">
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 rounded-full w-96 h-96 bg-lime-green/5 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/2 translate-y-1/2 rounded-full w-96 h-96 bg-dark-green/5 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20">

            <!-- Text Content -->
            <div class="opacity-0 animate-slide-in-left" data-animate>
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">About Ceylon Chronicles Tours</span>
                </div>

                <h2 class="mb-6 text-4xl font-bold lg:text-5xl font-display text-dark-green decorative-line">
                    Created with One <span class="text-lime-green">Simple Vision</span>
                </h2>

                <p class="mb-5 font-sans text-lg leading-relaxed text-gray-700">
                    Ceylon Chronicles Tours was created with one simple vision: <strong class="font-semibold text-dark-green">To offer honest, flexible, and premium private tours in Sri Lanka without hidden costs.</strong>
                </p>

                <p class="mb-5 font-sans text-lg leading-relaxed text-gray-700">
                    We believe travelers deserve transparency and freedom. Instead of selling expensive bundled packages, we provide what truly matters — safe transportation, experienced local guidance, and expertly designed itineraries.
                </p>

                <div class="p-6 mb-6 border-l-4 rounded-2xl bg-lime-green/5 border-lime-green">
                    <p class="font-sans text-lg italic leading-relaxed text-gray-700">
                        "Our mission is to help visitors experience the <strong class="text-dark-green">real Sri Lanka</strong> — its warm hospitality, breathtaking landscapes, vibrant culture, and unforgettable wildlife."
                    </p>
                </div>

                <p class="mb-8 text-xl font-semibold leading-relaxed text-dark-green font-display">
                    When you travel with us, you are not just a client. <span class="text-lime-green">You become part of our island story.</span>
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="contact.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-lime-green to-forest-green-600 hover:shadow-2xl hover:shadow-lime-green/30 hover:scale-105">
                        <span>Start Your Journey</span>
                        <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                    </a>
                    <a href="services.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold transition-all duration-300 border-2 rounded-full border-dark-green text-dark-green hover:bg-dark-green hover:text-white hover:scale-105">
                        <i class="fas fa-compass"></i>
                        <span>Our Services</span>
                    </a>
                </div>
            </div>

            <!-- Image Grid -->
            <div class="relative delay-300 opacity-0 animate-fade-in-up" data-animate>
                <div class="grid grid-cols-2 gap-4">
                    <div class="overflow-hidden transition-transform duration-500 transform img-overlay rounded-2xl hover:scale-105">
                        <img src="web/images/01.jpg" alt="Sri Lanka ancient wonders" class="object-cover w-full h-64" loading="lazy">
                    </div>
                    <div class="mt-8 overflow-hidden transition-transform duration-500 transform img-overlay rounded-2xl hover:scale-105">
                        <img src="web/images/02.jpg" alt="Sri Lanka beach paradise" class="object-cover w-full h-64" loading="lazy">
                    </div>
                    <div class="-mt-8 overflow-hidden transition-transform duration-500 transform img-overlay rounded-2xl hover:scale-105">
                        <img src="web/images/03.jpg" alt="Sri Lanka wildlife safari" class="object-cover w-full h-64" loading="lazy">
                    </div>
                    <div class="overflow-hidden transition-transform duration-500 transform img-overlay rounded-2xl hover:scale-105">
                        <img src="web/images/04.jpg" alt="Sri Lanka hill country tea plantations" class="object-cover w-full h-64" loading="lazy">
                    </div>
                </div>
                <div class="absolute w-32 h-32 rounded-full -bottom-6 -right-6 bg-gradient-to-br from-lime-green to-forest-green-700 floating opacity-20 blur-2xl" aria-hidden="true"></div>
                <div class="absolute px-4 py-2 border rounded-full top-4 right-4 glass-badge border-white/30 backdrop-blur-xl">
                    <div class="flex items-center space-x-2">
                        <i class="text-sm fas fa-star text-lime-green"></i>
                        <span class="font-sans text-xs font-bold text-white">Premium Tours</span>
                    </div>
                </div>
                <div class="absolute flex flex-col items-center justify-center w-20 h-20 text-white transition-transform duration-500 shadow-2xl -top-4 -left-4 bg-gradient-to-br from-dark-green to-dark-green-700 rounded-2xl rotate-12 hover:rotate-0">
                    <span class="text-2xl font-bold font-display">15</span>
                    <span class="font-sans text-xs">Years</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== STATS COUNTER SECTION ========== -->
<section class="relative py-20 overflow-hidden bg-gradient-to-br from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute w-64 h-64 rounded-full top-10 left-20 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute bg-white rounded-full bottom-10 right-20 w-80 h-80 blur-3xl animate-float" style="animation-delay:1s;"></div>
    </div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-8 text-center md:grid-cols-4">
            <div class="delay-100 opacity-0 animate-fade-in-up" data-animate>
                <div class="mb-2 text-5xl font-bold lg:text-6xl font-display text-lime-green" data-count="15">15+</div>
                <div class="w-12 h-1 mx-auto mb-3 rounded-full bg-lime-green/40"></div>
                <div class="font-sans text-base text-white/80">Years of Excellence</div>
            </div>
            <div class="delay-200 opacity-0 animate-fade-in-up" data-animate>
                <div class="mb-2 text-5xl font-bold lg:text-6xl font-display text-lime-green">10K+</div>
                <div class="w-12 h-1 mx-auto mb-3 rounded-full bg-lime-green/40"></div>
                <div class="font-sans text-base text-white/80">Happy Travelers</div>
            </div>
            <div class="delay-300 opacity-0 animate-fade-in-up" data-animate>
                <div class="mb-2 text-5xl font-bold lg:text-6xl font-display text-lime-green">50+</div>
                <div class="w-12 h-1 mx-auto mb-3 rounded-full bg-lime-green/40"></div>
                <div class="font-sans text-base text-white/80">Destinations Covered</div>
            </div>
            <div class="opacity-0 animate-fade-in-up delay-400" data-animate>
                <div class="mb-2 text-5xl font-bold lg:text-6xl font-display text-lime-green">98%</div>
                <div class="w-12 h-1 mx-auto mb-3 rounded-full bg-lime-green/40"></div>
                <div class="font-sans text-base text-white/80">Customer Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<!-- ========== MISSION & VALUES SECTION ========== -->
<section id="values" class="relative py-20 overflow-hidden bg-white lg:py-32">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-br from-lime-green/5 to-transparent rounded-full blur-3xl -translate-y-1/2 translate-x-1/2" aria-hidden="true"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-gradient-to-tr from-dark-green/5 to-transparent rounded-full blur-3xl translate-y-1/2 -translate-x-1/2" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                <i class="text-sm fas fa-star text-lime-green"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">Our Core Values</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                What We Stand <span class="text-lime-green">For</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">The principles that guide every journey we create</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-forest-green to-transparent"></div>
        </div>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <!-- Value 1 - Transparency -->
            <div class="p-8 text-center transition-all duration-500 delay-100 border opacity-0 group rounded-2xl bg-gradient-to-br from-white to-lime-green/5 border-lime-green/20 hover:shadow-2xl hover:shadow-lime-green/10 hover:-translate-y-2 hover:border-lime-green/40 animate-fade-in-up" data-animate>
                <div class="relative w-20 h-20 mx-auto mb-6">
                    <div class="absolute inset-0 transition-opacity duration-500 opacity-0 bg-lime-green rounded-2xl blur-xl group-hover:opacity-40"></div>
                    <div class="relative flex items-center justify-center w-full h-full transition-all duration-500 transform shadow-lg bg-gradient-to-br from-lime-green to-forest-green-600 rounded-2xl group-hover:rotate-6 group-hover:scale-110">
                        <i class="text-2xl text-white fas fa-eye"></i>
                    </div>
                    <div class="absolute flex items-center justify-center w-6 h-6 rounded-full -top-2 -right-2 bg-dark-green">
                        <i class="text-xs text-white fas fa-check"></i>
                    </div>
                </div>
                <h3 class="mb-3 text-xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-lime-green">Transparency</h3>
                <p class="font-sans leading-relaxed text-gray-700">No hidden fees. No bundled surprises. What you see is what you pay — $85/day or $1/km. That's our promise.</p>
                <div class="mt-6 transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                    <span class="font-sans text-sm font-semibold text-lime-green">No Hidden Costs</span>
                </div>
            </div>

            <!-- Value 2 - Freedom -->
            <div class="p-8 text-center transition-all duration-500 delay-200 border opacity-0 group rounded-2xl bg-gradient-to-br from-white to-dark-green/5 border-dark-green/20 hover:shadow-2xl hover:shadow-dark-green/10 hover:-translate-y-2 hover:border-dark-green/30 animate-fade-in-up" data-animate>
                <div class="relative w-20 h-20 mx-auto mb-6">
                    <div class="absolute inset-0 transition-opacity duration-500 opacity-0 bg-dark-green rounded-2xl blur-xl group-hover:opacity-40"></div>
                    <div class="relative flex items-center justify-center w-full h-full transition-all duration-500 transform shadow-lg bg-gradient-to-br from-dark-green to-dark-green-700 rounded-2xl group-hover:rotate-6 group-hover:scale-110">
                        <i class="text-2xl text-white fas fa-dove"></i>
                    </div>
                    <div class="absolute flex items-center justify-center w-6 h-6 rounded-full -top-2 -right-2 bg-lime-green">
                        <i class="text-xs text-white fas fa-check"></i>
                    </div>
                </div>
                <h3 class="mb-3 text-xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-dark-green-700">Freedom</h3>
                <p class="font-sans leading-relaxed text-gray-700">You choose your hotels, your pace, your itinerary. We believe every traveler deserves complete flexibility and control.</p>
                <div class="mt-6 transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                    <span class="font-sans text-sm font-semibold text-dark-green">Total Hotel Freedom</span>
                </div>
            </div>

            <!-- Value 3 - Authenticity -->
            <div class="p-8 text-center transition-all duration-500 delay-300 border opacity-0 group rounded-2xl bg-gradient-to-br from-white to-lime-green/5 border-lime-green/20 hover:shadow-2xl hover:shadow-lime-green/10 hover:-translate-y-2 hover:border-lime-green/40 animate-fade-in-up" data-animate>
                <div class="relative w-20 h-20 mx-auto mb-6">
                    <div class="absolute inset-0 transition-opacity duration-500 opacity-0 bg-lime-green rounded-2xl blur-xl group-hover:opacity-40"></div>
                    <div class="relative flex items-center justify-center w-full h-full transition-all duration-500 transform shadow-lg bg-gradient-to-br from-lime-green to-forest-green-600 rounded-2xl group-hover:rotate-6 group-hover:scale-110">
                        <i class="text-2xl text-white fas fa-heart"></i>
                    </div>
                    <div class="absolute flex items-center justify-center w-6 h-6 rounded-full -top-2 -right-2 bg-dark-green">
                        <i class="text-xs text-white fas fa-check"></i>
                    </div>
                </div>
                <h3 class="mb-3 text-xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-lime-green">Authenticity</h3>
                <p class="font-sans leading-relaxed text-gray-700">We help you experience the real Sri Lanka — warm hospitality, vibrant culture, breathtaking landscapes, unforgettable wildlife.</p>
                <div class="mt-6 transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                    <span class="font-sans text-sm font-semibold text-lime-green">Real Sri Lanka</span>
                </div>
            </div>

            <!-- Value 4 - Safety -->
            <div class="p-8 text-center transition-all duration-500 delay-100 border opacity-0 group rounded-2xl bg-gradient-to-br from-white to-dark-green/5 border-dark-green/20 hover:shadow-2xl hover:shadow-dark-green/10 hover:-translate-y-2 hover:border-dark-green/30 animate-fade-in-up" data-animate>
                <div class="relative w-20 h-20 mx-auto mb-6">
                    <div class="absolute inset-0 transition-opacity duration-500 opacity-0 bg-dark-green rounded-2xl blur-xl group-hover:opacity-40"></div>
                    <div class="relative flex items-center justify-center w-full h-full transition-all duration-500 transform shadow-lg bg-gradient-to-br from-dark-green to-dark-green-700 rounded-2xl group-hover:rotate-6 group-hover:scale-110">
                        <i class="text-2xl text-white fas fa-shield-alt"></i>
                    </div>
                    <div class="absolute flex items-center justify-center w-6 h-6 rounded-full -top-2 -right-2 bg-lime-green">
                        <i class="text-xs text-white fas fa-check"></i>
                    </div>
                </div>
                <h3 class="mb-3 text-xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-dark-green-700">Safety First</h3>
                <p class="font-sans leading-relaxed text-gray-700">Safe, reliable transportation with experienced, licensed drivers. Your security and comfort are our top priorities throughout every journey.</p>
                <div class="mt-6 transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                    <span class="font-sans text-sm font-semibold text-dark-green">Licensed & Insured</span>
                </div>
            </div>

            <!-- Value 5 - Expert Guidance -->
            <div class="p-8 text-center transition-all duration-500 delay-200 border opacity-0 group rounded-2xl bg-gradient-to-br from-white to-lime-green/5 border-lime-green/20 hover:shadow-2xl hover:shadow-lime-green/10 hover:-translate-y-2 hover:border-lime-green/40 animate-fade-in-up" data-animate>
                <div class="relative w-20 h-20 mx-auto mb-6">
                    <div class="absolute inset-0 transition-opacity duration-500 opacity-0 bg-lime-green rounded-2xl blur-xl group-hover:opacity-40"></div>
                    <div class="relative flex items-center justify-center w-full h-full transition-all duration-500 transform shadow-lg bg-gradient-to-br from-lime-green to-forest-green-600 rounded-2xl group-hover:rotate-6 group-hover:scale-110">
                        <i class="text-2xl text-white fas fa-globe-asia"></i>
                    </div>
                    <div class="absolute flex items-center justify-center w-6 h-6 rounded-full -top-2 -right-2 bg-dark-green">
                        <i class="text-xs text-white fas fa-check"></i>
                    </div>
                </div>
                <h3 class="mb-3 text-xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-lime-green">Local Expertise</h3>
                <p class="font-sans leading-relaxed text-gray-700">Experienced local guides with deep knowledge of Sri Lanka's history, culture, and hidden gems that no guidebook can fully capture.</p>
                <div class="mt-6 transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                    <span class="font-sans text-sm font-semibold text-lime-green">Expert Local Guidance</span>
                </div>
            </div>

            <!-- Value 6 - 24/7 Support -->
            <div class="p-8 text-center transition-all duration-500 delay-300 border opacity-0 group rounded-2xl bg-gradient-to-br from-white to-dark-green/5 border-dark-green/20 hover:shadow-2xl hover:shadow-dark-green/10 hover:-translate-y-2 hover:border-dark-green/30 animate-fade-in-up" data-animate>
                <div class="relative w-20 h-20 mx-auto mb-6">
                    <div class="absolute inset-0 transition-opacity duration-500 opacity-0 bg-dark-green rounded-2xl blur-xl group-hover:opacity-40"></div>
                    <div class="relative flex items-center justify-center w-full h-full transition-all duration-500 transform shadow-lg bg-gradient-to-br from-dark-green to-dark-green-700 rounded-2xl group-hover:rotate-6 group-hover:scale-110">
                        <i class="text-2xl text-white fas fa-headset"></i>
                    </div>
                    <div class="absolute flex items-center justify-center w-6 h-6 rounded-full -top-2 -right-2 bg-lime-green">
                        <i class="text-xs text-white fas fa-check"></i>
                    </div>
                </div>
                <h3 class="mb-3 text-xl font-bold transition-colors duration-300 font-display text-dark-green group-hover:text-dark-green-700">24/7 Support</h3>
                <p class="font-sans leading-relaxed text-gray-700">Round-the-clock assistance throughout your journey. We are always available — before, during, and after your Sri Lanka adventure.</p>
                <div class="mt-6 transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                    <span class="font-sans text-sm font-semibold text-dark-green">Always Here for You</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== WHY WE'RE DIFFERENT SECTION ========== -->
<section id="difference" class="relative py-20 overflow-hidden lg:py-28 pattern-bg">
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 rounded-full w-96 h-96 bg-lime-green/5 blur-3xl" aria-hidden="true"></div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Why We're Different</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                We Provide What <span class="text-lime-green">Truly Matters</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">Instead of expensive bundled packages — we deliver the essentials, done exceptionally well.</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
            <!-- Left: Comparison -->
            <div class="space-y-6 opacity-0 animate-slide-in-left" data-animate>
                <!-- Other tours -->
                <div class="p-6 border border-red-100 rounded-2xl bg-red-50">
                    <h3 class="flex items-center gap-3 mb-4 text-xl font-bold text-red-700 font-display">
                        <div class="flex items-center justify-center w-10 h-10 bg-red-100 rounded-xl">
                            <i class="text-red-500 fas fa-times"></i>
                        </div>
                        Standard Tour Packages
                    </h3>
                    <ul class="space-y-3 font-sans text-gray-600">
                        <li class="flex items-start gap-3"><i class="fas fa-times-circle text-red-400 mt-0.5 flex-shrink-0"></i><span>Hidden driver accommodation fees</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times-circle text-red-400 mt-0.5 flex-shrink-0"></i><span>Forced hotel bookings</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times-circle text-red-400 mt-0.5 flex-shrink-0"></i><span>Surprise meal charges</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times-circle text-red-400 mt-0.5 flex-shrink-0"></i><span>Inflexible group itineraries</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times-circle text-red-400 mt-0.5 flex-shrink-0"></i><span>Expensive bundled packages</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times-circle text-red-400 mt-0.5 flex-shrink-0"></i><span>No transparency on costs</span></li>
                    </ul>
                </div>

                <!-- Ceylon Chronicles -->
                <div class="p-6 border-2 rounded-2xl bg-lime-green/5 border-lime-green/30">
                    <h3 class="flex items-center gap-3 mb-4 text-xl font-bold font-display text-dark-green">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-lime-green/20">
                            <i class="fas fa-check text-lime-green"></i>
                        </div>
                        Ceylon Chronicles Tours
                    </h3>
                    <ul class="space-y-3 font-sans text-gray-700">
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Transparent $85/day or $1/km pricing</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Total hotel freedom — you choose</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>No hidden driver accommodation costs</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>100% personalized private itinerary</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Airport pickup included</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Experienced local chauffeur guide</span></li>
                    </ul>
                </div>
            </div>

            <!-- Right: Feature Highlights -->
            <div class="space-y-6 delay-300 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-start gap-5 p-6 transition-all duration-300 bg-white border rounded-2xl border-lime-green/10 hover:border-lime-green/30 hover:shadow-lg hover:shadow-lime-green/10 group card-hover">
                    <div class="flex items-center justify-center flex-shrink-0 transition-all duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-car text-lime-green"></i>
                    </div>
                    <div>
                        <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Safe Transportation</h4>
                        <p class="font-sans leading-relaxed text-gray-600">Private air-conditioned vehicles with professional, licensed chauffeurs who know every road in Sri Lanka.</p>
                    </div>
                </div>

                <div class="flex items-start gap-5 p-6 transition-all duration-300 bg-white border rounded-2xl border-dark-green/10 hover:border-dark-green/30 hover:shadow-lg group card-hover">
                    <div class="flex items-center justify-center flex-shrink-0 transition-all duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-dark-green/20 to-dark-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-user-tie text-dark-green"></i>
                    </div>
                    <div>
                        <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Experienced Local Guidance</h4>
                        <p class="font-sans leading-relaxed text-gray-600">Our drivers are passionate storytellers and knowledgeable guides — your trusted companion throughout the journey.</p>
                    </div>
                </div>

                <div class="flex items-start gap-5 p-6 transition-all duration-300 bg-white border rounded-2xl border-lime-green/10 hover:border-lime-green/30 hover:shadow-lg hover:shadow-lime-green/10 group card-hover">
                    <div class="flex items-center justify-center flex-shrink-0 transition-all duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-map-marked-alt text-lime-green"></i>
                    </div>
                    <div>
                        <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Expertly Designed Itineraries</h4>
                        <p class="font-sans leading-relaxed text-gray-600">Custom-crafted routes based on your interests — culture, wildlife, beaches, adventure, or complete relaxation.</p>
                    </div>
                </div>

                <div class="flex items-start gap-5 p-6 transition-all duration-300 bg-white border rounded-2xl border-dark-green/10 hover:border-dark-green/30 hover:shadow-lg group card-hover">
                    <div class="flex items-center justify-center flex-shrink-0 transition-all duration-300 w-14 h-14 rounded-xl bg-gradient-to-br from-dark-green/20 to-dark-green/10 group-hover:scale-110">
                        <i class="text-2xl fas fa-plane-arrival text-dark-green"></i>
                    </div>
                    <div>
                        <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Airport Pickup Included</h4>
                        <p class="font-sans leading-relaxed text-gray-600">Seamless, stress-free arrival from Bandaranaike International Airport from day one of your journey.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== OUR ISLAND STORY QUOTE SECTION ========== -->
<section class="relative py-20 overflow-hidden bg-gradient-to-br from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute rounded-full top-10 right-20 w-72 h-72 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute rounded-full bottom-10 left-20 w-96 h-96 bg-cream blur-3xl floating" style="animation-delay:1.5s;"></div>
    </div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(107,217,56,0.3) 1px, transparent 1px); background-size: 30px 30px;" aria-hidden="true"></div>

    <div class="relative z-10 max-w-4xl px-4 mx-auto text-center sm:px-6 lg:px-8">
        <div class="opacity-0 animate-fade-in-up" data-animate>
            <i class="block mb-8 text-6xl lg:text-8xl fas fa-quote-left text-lime-green/20"></i>
            <blockquote class="mb-8 text-2xl font-light leading-relaxed text-white lg:text-3xl font-display">
                "When you travel with us, you are not just a client.
                <span class="font-semibold text-lime-green"> You become part of our island story.</span>"
            </blockquote>
            <div class="flex items-center justify-center gap-4">
                <div class="w-16 h-px bg-lime-green/40"></div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-lime-green to-forest-green">
                        <i class="text-white fas fa-leaf"></i>
                    </div>
                    <div class="text-left">
                        <p class="font-bold text-white font-display">Ceylon Chronicles Tours</p>
                        <p class="font-sans text-sm text-white/70">Private Sri Lanka Tours Since 2010</p>
                    </div>
                </div>
                <div class="w-16 h-px bg-lime-green/40"></div>
            </div>
        </div>
    </div>
</section>

<!-- ========== TRUST INDICATORS SECTION ========== -->
<section class="relative py-20 overflow-hidden bg-white lg:py-28">
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Why Travelers Trust Us</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                Built on <span class="text-lime-green">Trust & Transparency</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">Every decision we make is designed with the traveler's best interest in mind</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
            <div class="text-center delay-100 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-lime-green/20 to-forest-green/10">
                    <i class="text-3xl fas fa-dollar-sign text-lime-green"></i>
                </div>
                <h3 class="mb-2 text-xl font-bold font-display text-dark-green">Honest Pricing</h3>
                <p class="font-sans leading-relaxed text-gray-600">$85/day or $1/km. Nothing more. We tell you exactly what you'll pay before you travel.</p>
            </div>
            <div class="text-center delay-200 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-dark-green/20 to-dark-green/10">
                    <i class="text-3xl fas fa-certificate text-dark-green"></i>
                </div>
                <h3 class="mb-2 text-xl font-bold font-display text-dark-green">Licensed Operator</h3>
                <p class="font-sans leading-relaxed text-gray-600">Fully licensed and insured Sri Lanka tour operator. Your safety and legal protection guaranteed.</p>
            </div>
            <div class="text-center delay-300 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-lime-green/20 to-forest-green/10">
                    <i class="text-3xl fas fa-comments text-lime-green"></i>
                </div>
                <h3 class="mb-2 text-xl font-bold font-display text-dark-green">Clear Communication</h3>
                <p class="font-sans leading-relaxed text-gray-600">Fluent English communication. We answer every question before, during, and after your trip.</p>
            </div>
            <div class="text-center opacity-0 delay-400 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-dark-green/20 to-dark-green/10">
                    <i class="text-3xl fas fa-star text-dark-green"></i>
                </div>
                <h3 class="mb-2 text-xl font-bold font-display text-dark-green">4.9/5 Rating</h3>
                <p class="font-sans leading-relaxed text-gray-600">Consistently rated 5-stars by international travelers from the UK, USA, Australia, Europe, and beyond.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section id="cta" class="relative py-20 overflow-hidden pattern-bg lg:py-28">
    <div class="absolute w-32 h-32 top-20 right-20 opacity-10 floating" aria-hidden="true">
        <i class="fas fa-map text-lime-green text-8xl"></i>
    </div>
    <div class="absolute w-24 h-24 bottom-20 left-20 opacity-10 floating" style="animation-delay:2s;" aria-hidden="true">
        <i class="text-6xl fas fa-plane text-dark-green"></i>
    </div>

    <div class="relative z-10 max-w-4xl px-4 mx-auto text-center sm:px-6 lg:px-8">
        <div class="opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/30">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Become Part of Our Story</span>
            </div>
            <h2 class="mb-6 text-4xl font-bold leading-tight lg:text-5xl font-display text-dark-green">
                Ready to Experience the <span class="text-lime-green">Real Sri Lanka?</span>
            </h2>
            <p class="max-w-3xl mx-auto mb-10 font-sans text-xl leading-relaxed text-gray-700">
                Let us design your perfect private journey — honest pricing, total freedom, and memories that last a lifetime. Starting from just <strong class="text-dark-green">$85 per day.</strong>
            </p>
            <div class="flex flex-col justify-center gap-4 mb-10 sm:flex-row">
                <a href="contact.html" class="relative inline-flex items-center justify-center gap-3 px-8 py-4 overflow-hidden font-sans text-lg font-bold text-white transition-all rounded-full shadow-lg group btn-shimmer hover:scale-105">
                    <i class="transition-transform fas fa-paper-plane group-hover:translate-x-1"></i>
                    <span>Plan My Trip Now</span>
                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                    <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                </a>
                <a href="services.html" class="inline-flex items-center justify-center gap-3 px-8 py-4 font-sans text-lg font-bold transition-all duration-300 border-2 rounded-full hover:scale-105 hover:shadow-xl text-dark-green border-dark-green hover:bg-dark-green hover:text-white">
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