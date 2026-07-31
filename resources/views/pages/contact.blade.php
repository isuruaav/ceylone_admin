@extends('layouts.app')

@section('seo_title', 'Contact Us — Book Your Private Sri Lanka Tour | Travel Ceylon')
@section('seo_description', 'Get in touch with Travel Ceylon to plan your private Sri Lanka tour. Reach us via WhatsApp, email or our contact form. Fast response guaranteed. From just $85/day.')
@section('seo_keywords', 'contact Travel Ceylon, book Sri Lanka tour, private tour inquiry Sri Lanka, Sri Lanka chauffeur booking, travel Ceylon contact')
@section('seo_url', 'contact')
@section('seo_image', asset('web/images/hero-bg.jpg'))

@section('content')

<!-- ========== HERO ========== -->
<section class="relative flex items-center justify-center overflow-hidden min-h-[65vh]" aria-label="Contact Hero">
    <div class="absolute inset-0 z-0">
        <img src="web/images/01.jpg" alt="Sri Lanka scenic view" class="object-cover w-full h-full" loading="eager">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-green/85 via-dark-green/60 to-dark-green/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-dark-green/80 via-transparent to-transparent"></div>
        <!-- Animated orbs -->
        <div class="absolute rounded-full top-20 right-20 w-96 h-96 bg-lime-green/8 blur-3xl animate-float opacity-60"></div>
        <div class="absolute rounded-full bottom-20 left-20 w-80 h-80 bg-white/5 blur-3xl animate-pulse-slow"></div>
    </div>
    <!-- Decorative lines -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute left-0 w-32 h-px opacity-50 top-1/3 bg-gradient-to-r from-lime-green/60 to-transparent"></div>
        <div class="absolute right-0 w-24 h-px top-1/2 bg-gradient-to-l from-lime-green/40 to-transparent opacity-40"></div>
        <div class="absolute hidden top-28 right-24 text-lime-green/8 text-8xl lg:block animate-float" style="animation-delay:1s;"><i class="fas fa-paper-plane"></i></div>
    </div>

    <div class="relative z-10 max-w-4xl px-4 pt-24 mx-auto text-center sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center justify-center gap-2 mb-6 font-sans text-sm opacity-0 text-white/60 animate-fade-in-up" aria-label="Breadcrumb">
            <a href="index.html" class="transition-colors hover:text-lime-green">Home</a>
            <i class="text-xs fas fa-chevron-right text-white/30"></i>
            <span class="font-semibold text-lime-green">Contact Us</span>
        </nav>

        <!-- Badge -->
        <div class="inline-flex items-center px-5 py-2.5 mb-8 space-x-3 border rounded-full opacity-0 glass-badge border-white/30 animate-fade-in-up">
            <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
            <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">We Reply Within 24 Hours</span>
        </div>

        <!-- Heading -->
        <h1 class="mb-5 text-4xl font-bold leading-tight text-white delay-100 opacity-0 sm:text-5xl md:text-6xl font-display animate-fade-in-up">
            Start Planning Your
            <span class="block mt-1 text-lime-green drop-shadow-[0_0_30px_rgba(107,217,56,0.5)] animate-shimmer">Sri Lanka Journey</span>
        </h1>
        <p class="max-w-2xl mx-auto mb-8 font-sans text-xl font-light leading-relaxed delay-200 opacity-0 text-white/90 animate-fade-in-up">
            We would love to design your perfect itinerary. Your unforgettable Sri Lanka experience begins with one message.
        </p>

        <!-- Quick contact pills -->
        <div class="flex flex-wrap justify-center gap-4 delay-300 opacity-0 animate-fade-in-up">
            <a href="https://wa.me/94XXXXXXXX" target="_blank" class="flex items-center gap-3 px-5 py-3 transition-all duration-300 border rounded-full glass-badge border-green-400/40 hover:border-green-400/70 hover:bg-white/15 group">
                <i class="text-xl text-green-400 transition-transform fab fa-whatsapp group-hover:scale-125"></i>
                <span class="font-sans text-sm font-semibold text-white">+94 XXXXXXXX</span>
            </a>
            <a href="mailto:info@ceylonchronicles.com" class="flex items-center gap-3 px-5 py-3 transition-all duration-300 border rounded-full glass-badge border-lime-green/40 hover:border-lime-green/70 hover:bg-white/15 group">
                <i class="text-xl transition-transform fas fa-envelope text-lime-green group-hover:scale-125"></i>
                <span class="font-sans text-sm font-semibold text-white">info@ceylonchronicles.com</span>
            </a>
        </div>
    </div>

  
</section>

<!-- ========== CONTACT CARDS STRIP ========== -->
<section class="relative py-12 overflow-hidden bg-gradient-to-r from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute top-0 w-64 h-64 rounded-full right-1/4 bg-lime-green blur-3xl"></div>
    </div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-3">
            <!-- WhatsApp -->
            <a href="https://wa.me/94XXXXXXXX" target="_blank" class="flex items-center gap-5 p-5 transition-all duration-300 delay-100 border opacity-0 rounded-2xl bg-white/10 border-white/20 hover:bg-white/15 hover:border-green-400/40 hover:-translate-y-1 group animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 transition-transform w-14 h-14 rounded-2xl bg-green-500/20 group-hover:scale-110">
                    <i class="text-3xl text-green-400 fab fa-whatsapp"></i>
                </div>
                <div>
                    <p class="mb-1 font-sans text-xs tracking-wider uppercase text-white/70">WhatsApp — Fastest Reply</p>
                    <p class="text-lg font-bold text-white font-display">+94 XXXXXXXX</p>
                    <p class="font-sans text-sm text-white/60">Available 7AM – 10PM daily</p>
                </div>
            </a>
            <!-- Email -->
            <a href="mailto:info@ceylonchronicles.com" class="flex items-center gap-5 p-5 transition-all duration-300 delay-200 border opacity-0 rounded-2xl bg-white/10 border-white/20 hover:bg-white/15 hover:border-lime-green/40 hover:-translate-y-1 group animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                    <i class="text-2xl fas fa-envelope text-lime-green"></i>
                </div>
                <div>
                    <p class="mb-1 font-sans text-xs tracking-wider uppercase text-white/70">Email Us</p>
                    <p class="text-base font-bold text-white font-display">info@ceylonchronicles.com</p>
                    <p class="font-sans text-sm text-white/60">Reply within 24 hours</p>
                </div>
            </a>
            <!-- Response Time -->
            <div class="flex items-center gap-5 p-5 delay-300 border opacity-0 rounded-2xl bg-white/10 border-white/20 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-2xl bg-lime-green/20">
                    <i class="text-2xl fas fa-clock text-lime-green"></i>
                </div>
                <div>
                    <p class="mb-1 font-sans text-xs tracking-wider uppercase text-white/70">Response Time</p>
                    <p class="text-lg font-bold text-white font-display">Under 24 Hours</p>
                    <p class="font-sans text-sm text-white/60">Usually within a few hours</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== MAIN CONTACT SECTION ========== -->
<section id="contact-form" class="relative py-20 overflow-hidden lg:py-32 pattern-bg">
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 rounded-full w-[600px] h-[600px] bg-lime-green/4 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/2 translate-y-1/2 rounded-full w-[600px] h-[600px] bg-dark-green/4 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid items-start gap-12 lg:grid-cols-5 lg:gap-16">

            <!-- LEFT COLUMN: Info + Tell Us Cards -->
            <div class="opacity-0 lg:col-span-2 animate-slide-in-left" data-animate>
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Plan Your Trip</span>
                </div>
                <h2 class="mb-4 text-3xl font-bold leading-tight lg:text-4xl font-display text-dark-green">
                    Tell Us About Your <span class="text-lime-green">Dream Trip</span>
                </h2>
                <p class="mb-8 font-sans text-lg leading-relaxed text-gray-600">Share your travel details and we will design a perfect private itinerary — tailored entirely to you, with transparent pricing from $85/day.</p>

                <!-- What to share cards -->
                <div class="mb-8 space-y-4">
                    <div class="flex items-start gap-4 p-4 transition-all duration-300 bg-white border shadow-sm rounded-2xl border-lime-green/15 hover:shadow-md hover:border-lime-green/30 group card-hover">
                        <div class="flex items-center justify-center flex-shrink-0 transition-transform w-11 h-11 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10 group-hover:scale-110">
                            <i class="text-lg fas fa-calendar-alt text-lime-green"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Travel Dates</h4>
                            <p class="font-sans text-sm text-gray-500">When are you planning to visit Sri Lanka?</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all duration-300 bg-white border shadow-sm rounded-2xl border-dark-green/10 hover:shadow-md hover:border-dark-green/20 group card-hover">
                        <div class="flex items-center justify-center flex-shrink-0 transition-transform w-11 h-11 rounded-xl bg-gradient-to-br from-dark-green/15 to-dark-green/5 group-hover:scale-110">
                            <i class="text-lg fas fa-users text-dark-green"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Number of Travelers</h4>
                            <p class="font-sans text-sm text-gray-500">Solo, couple, family, or a group?</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all duration-300 bg-white border shadow-sm rounded-2xl border-lime-green/15 hover:shadow-md hover:border-lime-green/30 group card-hover">
                        <div class="flex items-center justify-center flex-shrink-0 transition-transform w-11 h-11 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10 group-hover:scale-110">
                            <i class="text-lg fas fa-compass text-lime-green"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Your Interests</h4>
                            <p class="font-sans text-sm text-gray-500">Culture, beaches, safari, adventure, or a mix?</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 transition-all duration-300 bg-white border shadow-sm rounded-2xl border-dark-green/10 hover:shadow-md hover:border-dark-green/20 group card-hover">
                        <div class="flex items-center justify-center flex-shrink-0 transition-transform w-11 h-11 rounded-xl bg-gradient-to-br from-dark-green/15 to-dark-green/5 group-hover:scale-110">
                            <i class="text-lg fas fa-couch text-dark-green"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-green font-display mb-0.5">Preferred Comfort Level</h4>
                            <p class="font-sans text-sm text-gray-500">Budget, mid-range, boutique, or luxury stays?</p>
                        </div>
                    </div>
                </div>

                <!-- Pricing reminder card -->
                <div class="p-5 border rounded-2xl bg-gradient-to-br from-lime-green/10 to-dark-green/5 border-lime-green/25">
                    <div class="flex items-center gap-3 mb-3">
                        <i class="text-lg fas fa-tag text-lime-green"></i>
                        <h4 class="font-bold text-dark-green font-display">Transparent Pricing</h4>
                    </div>
                    <div class="flex items-baseline gap-2 mb-2">
                        <span class="text-4xl font-bold text-lime-green font-display">$85</span>
                        <span class="font-sans text-gray-500">/day &nbsp;or&nbsp;</span>
                        <span class="text-4xl font-bold text-dark-green font-display">$1</span>
                        <span class="font-sans text-gray-500">/km</span>
                    </div>
                    <p class="font-sans text-sm text-gray-600">No hidden fees. No surprises. Full price transparency guaranteed.</p>
                </div>

                <!-- Direct contact buttons -->
                <div class="mt-6 space-y-3">
                    <a href="https://wa.me/94XXXXXXXX?text=Hi%20Ceylon%20Chronicles!%20I%20would%20like%20to%20plan%20a%20Sri%20Lanka%20tour." target="_blank" class="flex items-center justify-center w-full gap-3 py-4 font-sans text-base font-bold text-white transition-all duration-300 bg-green-500 rounded-2xl hover:bg-green-600 hover:scale-105 hover:shadow-xl hover:shadow-green-500/30 group">
                        <i class="text-2xl transition-transform fab fa-whatsapp group-hover:scale-125"></i>
                        <span>Chat on WhatsApp Now</span>
                        <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                    </a>
                    <a href="mailto:info@ceylonchronicles.com" class="flex items-center justify-center w-full gap-3 py-4 font-sans text-base font-bold transition-all duration-300 border-2 rounded-2xl border-dark-green text-dark-green hover:bg-dark-green hover:text-white hover:scale-105 group">
                        <i class="transition-transform fas fa-envelope group-hover:scale-110"></i>
                        <span>Send an Email</span>
                    </a>
                </div>
            </div>

            <!-- RIGHT COLUMN: Contact Form -->
            <div class="delay-300 opacity-0 lg:col-span-3 animate-fade-in-up" data-animate>
                <div class="relative p-8 overflow-hidden bg-white border shadow-2xl lg:p-10 rounded-3xl border-lime-green/10">
                    <!-- Decorative corner -->
                    <div class="absolute top-0 right-0 w-32 h-32 rounded-bl-full bg-gradient-to-br from-lime-green/10 to-transparent" aria-hidden="true"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 rounded-tr-full bg-gradient-to-tr from-dark-green/5 to-transparent" aria-hidden="true"></div>

                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="flex items-center justify-center w-12 h-12 shadow-lg rounded-2xl bg-gradient-to-br from-lime-green to-forest-green shadow-lime-green/30">
                                <i class="text-lg text-white fas fa-paper-plane"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold font-display text-dark-green">Plan My Journey</h3>
                                <p class="font-sans text-sm text-gray-500">Fill in your details — we'll craft your perfect itinerary</p>
                            </div>
                        </div>
                        <div class="w-full h-px mt-6 mb-8 bg-gradient-to-r from-lime-green/30 via-transparent to-transparent"></div>

                        <form id="contact-form-el" action="#" method="POST" class="space-y-6" novalidate>

                            <!-- Row 1: Name + Email -->
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div class="form-group">
                                    <label for="full-name" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 fas fa-user text-lime-green"></i>Full Name <span class="text-red-400">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="full-name" name="full_name" required placeholder="John & Sarah Smith"
                                            class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-800 placeholder-gray-400 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300">
                                        <div class="absolute inset-0 transition-all duration-300 pointer-events-none rounded-xl focus-within:shadow-lg focus-within:shadow-lime-green/10"></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="email" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 fas fa-envelope text-lime-green"></i>Email Address <span class="text-red-400">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" required placeholder="john@example.com"
                                        class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-800 placeholder-gray-400 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300">
                                </div>
                            </div>

                            <!-- Row 2: Phone + Nationality -->
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div class="form-group">
                                    <label for="phone" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 text-green-500 fab fa-whatsapp"></i>WhatsApp / Phone
                                    </label>
                                    <input type="tel" id="phone" name="phone" placeholder="+1 XXX XXX XXXX"
                                        class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-800 placeholder-gray-400 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300">
                                </div>
                                <div class="form-group">
                                    <label for="nationality" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 fas fa-globe text-lime-green"></i>Country / Nationality
                                    </label>
                                    <input type="text" id="nationality" name="nationality" placeholder="e.g. United Kingdom"
                                        class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-800 placeholder-gray-400 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300">
                                </div>
                            </div>

                            <!-- Row 3: Travel Dates -->
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div class="form-group">
                                    <label for="arrival-date" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 fas fa-plane-arrival text-lime-green"></i>Arrival Date <span class="text-red-400">*</span>
                                    </label>
                                    <input type="date" id="arrival-date" name="arrival_date" required
                                        class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-700 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300">
                                </div>
                                <div class="form-group">
                                    <label for="departure-date" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 fas fa-plane-departure text-lime-green"></i>Departure Date <span class="text-red-400">*</span>
                                    </label>
                                    <input type="date" id="departure-date" name="departure_date" required
                                        class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-700 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300">
                                </div>
                            </div>

                            <!-- Row 4: Travelers + Tour Type -->
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div class="form-group">
                                    <label for="travelers" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 fas fa-users text-lime-green"></i>Number of Travelers <span class="text-red-400">*</span>
                                    </label>
                                    <select id="travelers" name="travelers" required
                                        class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-700 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300 appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select travelers</option>
                                        <option value="1">1 Person (Solo)</option>
                                        <option value="2">2 People (Couple)</option>
                                        <option value="3">3 People</option>
                                        <option value="4">4 People</option>
                                        <option value="5-6">5–6 People (Small Group)</option>
                                        <option value="7+">7+ People (Large Group)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="tour-type" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                        <i class="mr-2 fas fa-map-marked-alt text-lime-green"></i>Tour Type
                                    </label>
                                    <select id="tour-type" name="tour_type"
                                        class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-700 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300 appearance-none cursor-pointer">
                                        <option value="" disabled selected>Select tour type</option>
                                        <option value="cultural">Cultural Heritage Tours</option>
                                        <option value="hill-country">Hill Country Scenic Tours</option>
                                        <option value="wildlife">Wildlife Safari</option>
                                        <option value="beach">Beach & Relaxation</option>
                                        <option value="honeymoon">Honeymoon & Couples</option>
                                        <option value="family">Family Travel</option>
                                        <option value="custom">Fully Custom Itinerary</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Interests — Checkbox Pills -->
                            <div class="form-group">
                                <label class="block mb-3 font-sans text-sm font-semibold text-gray-700">
                                    <i class="mr-2 fas fa-heart text-lime-green"></i>Your Interests <span class="font-normal text-gray-400">(select all that apply)</span>
                                </label>
                                <div class="flex flex-wrap gap-3">
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="culture" class="sr-only">
                                        <i class="text-sm fas fa-landmark text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Culture</span>
                                    </label>
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="beaches" class="sr-only">
                                        <i class="text-sm fas fa-umbrella-beach text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Beaches</span>
                                    </label>
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="safari" class="sr-only">
                                        <i class="text-sm fas fa-paw text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Safari</span>
                                    </label>
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="adventure" class="sr-only">
                                        <i class="text-sm fas fa-mountain text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Adventure</span>
                                    </label>
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="hill-country" class="sr-only">
                                        <i class="text-sm fas fa-leaf text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Hill Country</span>
                                    </label>
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="food" class="sr-only">
                                        <i class="text-sm fas fa-utensils text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Local Food</span>
                                    </label>
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="photography" class="sr-only">
                                        <i class="text-sm fas fa-camera text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Photography</span>
                                    </label>
                                    <label class="interest-pill flex items-center gap-2 px-4 py-2.5 rounded-full border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 has-[:checked]:text-dark-green">
                                        <input type="checkbox" name="interests[]" value="relaxation" class="sr-only">
                                        <i class="text-sm fas fa-spa text-lime-green"></i>
                                        <span class="font-sans text-sm font-semibold text-gray-600">Relaxation</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Comfort Level -->
                            <div class="form-group">
                                <label class="block mb-3 font-sans text-sm font-semibold text-gray-700">
                                    <i class="mr-2 fas fa-star text-lime-green"></i>Preferred Comfort Level
                                </label>
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                    <label class="comfort-card relative flex flex-col items-center gap-2 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 text-center">
                                        <input type="radio" name="comfort" value="budget" class="sr-only">
                                        <i class="text-2xl fas fa-leaf text-lime-green"></i>
                                        <span class="font-sans text-sm font-bold text-gray-700">Budget</span>
                                        <span class="font-sans text-xs text-gray-400">Guesthouses</span>
                                    </label>
                                    <label class="comfort-card relative flex flex-col items-center gap-2 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 text-center">
                                        <input type="radio" name="comfort" value="mid-range" class="sr-only">
                                        <i class="text-2xl fas fa-hotel text-lime-green"></i>
                                        <span class="font-sans text-sm font-bold text-gray-700">Mid-Range</span>
                                        <span class="font-sans text-xs text-gray-400">3–4 Star Hotels</span>
                                    </label>
                                    <label class="comfort-card relative flex flex-col items-center gap-2 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 text-center">
                                        <input type="radio" name="comfort" value="boutique" class="sr-only">
                                        <i class="text-2xl fas fa-gem text-lime-green"></i>
                                        <span class="font-sans text-sm font-bold text-gray-700">Boutique</span>
                                        <span class="font-sans text-xs text-gray-400">Unique Villas</span>
                                    </label>
                                    <label class="comfort-card relative flex flex-col items-center gap-2 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-lime-green/40 hover:bg-lime-green/5 transition-all duration-200 has-[:checked]:border-lime-green has-[:checked]:bg-lime-green/10 text-center">
                                        <input type="radio" name="comfort" value="luxury" class="sr-only">
                                        <i class="text-2xl fas fa-crown text-lime-green"></i>
                                        <span class="font-sans text-sm font-bold text-gray-700">Luxury</span>
                                        <span class="font-sans text-xs text-gray-400">5 Star Resorts</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Budget Range -->
                            <div class="form-group">
                                <label for="budget" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                    <i class="mr-2 fas fa-dollar-sign text-lime-green"></i>Approximate Budget per Day <span class="font-normal text-gray-400">(excluding accommodation)</span>
                                </label>
                                <select id="budget" name="budget"
                                    class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-700 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300 appearance-none cursor-pointer">
                                    <option value="" disabled selected>Select budget range</option>
                                    <option value="below-100">Below $100/day</option>
                                    <option value="100-150">$100–$150/day</option>
                                    <option value="150-200">$150–$200/day</option>
                                    <option value="200-300">$200–$300/day</option>
                                    <option value="300+">$300+/day (Premium)</option>
                                    <option value="flexible">Flexible / Open Budget</option>
                                </select>
                            </div>

                            <!-- Message -->
                            <div class="form-group">
                                <label for="message" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                    <i class="mr-2 fas fa-comment-alt text-lime-green"></i>Additional Notes / Special Requests
                                </label>
                                <textarea id="message" name="message" rows="4" placeholder="Tell us anything special — honeymoon surprise, mobility needs, must-see places, dietary preferences..."
                                    class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-800 placeholder-gray-400 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300 resize-none"></textarea>
                            </div>

                            <!-- How did you hear -->
                            <div class="form-group">
                                <label for="source" class="block mb-2 font-sans text-sm font-semibold text-gray-700">
                                    <i class="mr-2 fas fa-search text-lime-green"></i>How Did You Find Us?
                                </label>
                                <select id="source" name="source"
                                    class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-sans text-gray-700 focus:outline-none focus:border-lime-green focus:bg-white transition-all duration-300 hover:border-gray-300 appearance-none cursor-pointer">
                                    <option value="" disabled selected>Select source</option>
                                    <option value="google">Google Search</option>
                                    <option value="instagram">Instagram</option>
                                    <option value="facebook">Facebook</option>
                                    <option value="tripadvisor">TripAdvisor</option>
                                    <option value="youtube">YouTube</option>
                                    <option value="referral">Friend / Family Referral</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <!-- Privacy note -->
                            <div class="flex items-start gap-3 p-4 border border-gray-100 rounded-xl bg-gray-50">
                                <i class="fas fa-lock text-lime-green mt-0.5 flex-shrink-0"></i>
                                <p class="font-sans text-sm leading-relaxed text-gray-500">Your information is private and secure. We will only use it to create your personalized itinerary and will never share it with third parties.</p>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="submit-btn" class="relative w-full py-5 overflow-hidden font-bold text-white rounded-2xl text-lg font-sans group btn-shimmer hover:scale-[1.02] hover:shadow-2xl hover:shadow-lime-green/30 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-lime-green/40">
                                <div class="absolute inset-0 bg-gradient-to-r from-lime-green via-forest-green to-lime-green bg-size-200 animate-gradient"></div>
                                <span class="relative z-10 flex items-center justify-center gap-3" id="btn-text">
                                    <i class="transition-transform fas fa-paper-plane group-hover:translate-x-1"></i>
                                    <span>Send My Itinerary Request</span>
                                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-2"></i>
                                </span>
                                <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                            </button>

                            <!-- Alt CTA -->
                            <div class="pt-2 text-center">
                                <p class="mb-3 font-sans text-sm text-gray-500">Or reach us directly via</p>
                                <div class="flex items-center justify-center gap-4">
                                    <a href="https://wa.me/94XXXXXXXX?text=Hi%20Ceylon%20Chronicles!%20I%20would%20like%20to%20plan%20a%20Sri%20Lanka%20tour." target="_blank" class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-green-500/10 border border-green-500/30 text-green-600 font-bold font-sans text-sm hover:bg-green-500 hover:text-white hover:border-green-500 transition-all duration-300 group">
                                        <i class="transition-transform fab fa-whatsapp group-hover:scale-125"></i> WhatsApp
                                    </a>
                                    <a href="mailto:info@ceylonchronicles.com" class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-lime-green/10 border border-lime-green/30 text-dark-green font-bold font-sans text-sm hover:bg-lime-green hover:text-white hover:border-lime-green transition-all duration-300 group">
                                        <i class="transition-transform fas fa-envelope group-hover:scale-110"></i> Email
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Success Message (hidden by default) -->
                        <div id="success-message" class="hidden py-12 text-center">
                            <div class="flex items-center justify-center w-24 h-24 mx-auto mb-6 rounded-full bg-lime-green/20 animate-pulse">
                                <i class="text-5xl fas fa-check-circle text-lime-green"></i>
                            </div>
                            <h3 class="mb-3 text-2xl font-bold font-display text-dark-green">Message Sent! 🎉</h3>
                            <p class="mb-6 font-sans text-lg text-gray-600">Thank you for reaching out! We will review your details and send your personalized Sri Lanka itinerary within 24 hours.</p>
                            <div class="p-5 mb-6 border rounded-2xl bg-lime-green/5 border-lime-green/20">
                                <p class="font-sans text-dark-green"><i class="mr-2 text-xl text-green-500 fab fa-whatsapp"></i>For an even faster response, <a href="https://wa.me/94XXXXXXXX" target="_blank" class="font-bold text-lime-green hover:underline">message us on WhatsApp</a></p>
                            </div>
                            <a href="index.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-bold text-white transition-all rounded-full bg-gradient-to-r from-lime-green to-forest-green hover:scale-105">
                                <i class="fas fa-home"></i> Back to Homepage
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== WHAT HAPPENS NEXT ========== -->
<section class="relative py-20 overflow-hidden bg-gradient-to-br from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute rounded-full top-10 right-20 w-80 h-80 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute bg-white rounded-full bottom-10 left-20 w-72 h-72 blur-3xl floating" style="animation-delay:2s;"></div>
    </div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(107,217,56,0.3) 1px, transparent 1px); background-size: 28px 28px;" aria-hidden="true"></div>

    <div class="relative z-10 max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="text-center opacity-0 mb-14 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-5 space-x-2 border rounded-full glass-badge border-white/30">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Our Simple Process</span>
            </div>
            <h2 class="mb-3 text-3xl font-bold text-white lg:text-4xl font-display">
                What Happens <span class="text-lime-green">After You Contact Us</span>
            </h2>
            <p class="max-w-xl mx-auto font-sans text-lg text-white/70">Four simple steps from your message to your dream trip</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <!-- Step 1 -->
            <div class="relative p-6 text-center transition-all duration-300 delay-100 border opacity-0 rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15 hover:-translate-y-1 animate-fade-in-up group" data-animate>
                <div class="absolute flex items-center justify-center w-10 h-10 text-lg font-bold text-white -translate-x-1/2 rounded-full shadow-lg -top-4 left-1/2 bg-lime-green shadow-lime-green/50 font-display">1</div>
                <div class="pt-4">
                    <div class="flex items-center justify-center mx-auto mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-paper-plane text-lime-green"></i>
                    </div>
                    <h4 class="mb-2 text-lg font-bold text-white font-display">You Send Your Details</h4>
                    <p class="font-sans text-sm leading-relaxed text-white/65">Fill the form or WhatsApp us with your travel dates, group size, and interests</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="relative p-6 text-center transition-all duration-300 delay-200 border opacity-0 rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15 hover:-translate-y-1 animate-fade-in-up group" data-animate>
                <div class="absolute flex items-center justify-center w-10 h-10 text-lg font-bold -translate-x-1/2 border-2 rounded-full -top-4 left-1/2 bg-dark-green border-lime-green text-lime-green font-display">2</div>
                <div class="pt-4">
                    <div class="flex items-center justify-center mx-auto mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-map-marked-alt text-lime-green"></i>
                    </div>
                    <h4 class="mb-2 text-lg font-bold text-white font-display">We Design Your Itinerary</h4>
                    <p class="font-sans text-sm leading-relaxed text-white/65">Within 24 hours, we craft a customized day-by-day route tailored to your preferences</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="relative p-6 text-center transition-all duration-300 delay-300 border opacity-0 rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15 hover:-translate-y-1 animate-fade-in-up group" data-animate>
                <div class="absolute flex items-center justify-center w-10 h-10 text-lg font-bold text-white -translate-x-1/2 rounded-full shadow-lg -top-4 left-1/2 bg-lime-green shadow-lime-green/50 font-display">3</div>
                <div class="pt-4">
                    <div class="flex items-center justify-center mx-auto mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-comments text-lime-green"></i>
                    </div>
                    <h4 class="mb-2 text-lg font-bold text-white font-display">We Refine Together</h4>
                    <p class="font-sans text-sm leading-relaxed text-white/65">We discuss, adjust, and perfect your plan — until it's exactly what you want</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="relative p-6 text-center transition-all duration-300 border opacity-0 rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15 hover:-translate-y-1 animate-fade-in-up delay-400 group" data-animate>
                <div class="absolute flex items-center justify-center w-10 h-10 text-lg font-bold -translate-x-1/2 border-2 rounded-full -top-4 left-1/2 bg-dark-green border-lime-green text-lime-green font-display">4</div>
                <div class="pt-4">
                    <div class="flex items-center justify-center mx-auto mb-4 transition-transform w-14 h-14 rounded-2xl bg-lime-green/20 group-hover:scale-110">
                        <i class="text-2xl fas fa-plane-departure text-lime-green"></i>
                    </div>
                    <h4 class="mb-2 text-lg font-bold text-white font-display">Your Journey Begins!</h4>
                    <p class="font-sans text-sm leading-relaxed text-white/65">Your driver arrives on day one — and your unforgettable Sri Lanka adventure starts</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SOCIAL & QUICK CONTACT STRIP ========== -->
<section class="relative py-16 overflow-hidden pattern-bg">
    <div class="relative z-10 max-w-4xl px-4 mx-auto text-center sm:px-6 lg:px-8">
        <div class="opacity-0 animate-fade-in-up" data-animate>
            <h2 class="mb-4 text-3xl font-bold font-display text-dark-green">
                Prefer to Reach Us <span class="text-lime-green">Another Way?</span>
            </h2>
            <p class="max-w-xl mx-auto mb-10 font-sans text-lg text-gray-600">We are available on all major platforms — choose whichever is most comfortable for you</p>

            <div class="grid gap-5 mb-10 sm:grid-cols-2 lg:grid-cols-4">
                <!-- WhatsApp -->
                <a href="https://wa.me/94XXXXXXXX" target="_blank" class="flex flex-col items-center p-6 transition-all duration-300 bg-white border border-green-200 rounded-2xl hover:border-green-400 hover:shadow-xl hover:shadow-green-100 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition-colors duration-300 rounded-2xl bg-green-50 group-hover:bg-green-500">
                        <i class="text-3xl text-green-500 transition-colors fab fa-whatsapp group-hover:text-white"></i>
                    </div>
                    <h4 class="mb-1 font-bold text-gray-800 font-display">WhatsApp</h4>
                    <p class="font-sans text-sm text-gray-500">+94 XXXXXXXX</p>
                    <span class="px-3 py-1 mt-3 font-sans text-xs font-bold text-green-600 rounded-full bg-green-50">Fastest</span>
                </a>

                <!-- Email -->
                <a href="mailto:info@ceylonchronicles.com" class="flex flex-col items-center p-6 transition-all duration-300 bg-white border rounded-2xl border-lime-green/20 hover:border-lime-green/50 hover:shadow-xl hover:shadow-lime-green/10 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition-colors duration-300 rounded-2xl bg-lime-green/10 group-hover:bg-lime-green">
                        <i class="text-3xl transition-colors fas fa-envelope text-lime-green group-hover:text-white"></i>
                    </div>
                    <h4 class="mb-1 font-bold text-gray-800 font-display">Email</h4>
                    <p class="font-sans text-xs text-gray-500">info@ceylonchronicles.com</p>
                    <span class="px-3 py-1 mt-3 font-sans text-xs font-bold rounded-full bg-lime-green/10 text-lime-green">24hr Reply</span>
                </a>

                <!-- Instagram -->
                <a href="#" target="_blank" class="flex flex-col items-center p-6 transition-all duration-300 bg-white border border-pink-200 rounded-2xl hover:border-pink-400 hover:shadow-xl hover:shadow-pink-100 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition-all duration-300 rounded-2xl bg-pink-50 group-hover:bg-gradient-to-br group-hover:from-purple-500 group-hover:to-pink-500">
                        <i class="text-3xl text-pink-500 transition-colors fab fa-instagram group-hover:text-white"></i>
                    </div>
                    <h4 class="mb-1 font-bold text-gray-800 font-display">Instagram</h4>
                    <p class="font-sans text-sm text-gray-500">@ceylonchronicles</p>
                    <span class="px-3 py-1 mt-3 font-sans text-xs font-bold text-pink-500 rounded-full bg-pink-50">DM Us</span>
                </a>

                <!-- Facebook -->
                <a href="#" target="_blank" class="flex flex-col items-center p-6 transition-all duration-300 bg-white border border-blue-200 rounded-2xl hover:border-blue-400 hover:shadow-xl hover:shadow-blue-100 hover:-translate-y-1 group">
                    <div class="flex items-center justify-center w-16 h-16 mb-4 transition-colors duration-300 rounded-2xl bg-blue-50 group-hover:bg-blue-600">
                        <i class="text-3xl text-blue-500 transition-colors fab fa-facebook-f group-hover:text-white"></i>
                    </div>
                    <h4 class="mb-1 font-bold text-gray-800 font-display">Facebook</h4>
                    <p class="font-sans text-sm text-gray-500">Ceylon Chronicles</p>
                    <span class="px-3 py-1 mt-3 font-sans text-xs font-bold text-blue-500 rounded-full bg-blue-50">Message</span>
                </a>
            </div>

            <!-- Final quote -->
            <div class="p-8 border rounded-3xl bg-gradient-to-br from-lime-green/8 to-dark-green/5 border-lime-green/20">
                <i class="block mb-4 text-4xl fas fa-quote-left text-lime-green/30"></i>
                <p class="text-xl font-semibold leading-relaxed text-dark-green font-display">
                    "Your unforgettable Sri Lanka experience begins with <span class="text-lime-green">one message.</span>"
                </p>
                <p class="mt-3 font-sans text-sm text-gray-500">— Ceylon Chronicles Tours</p>
            </div>
        </div>
    </div>
</section>

@endsection