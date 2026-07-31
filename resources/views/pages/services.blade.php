@extends('layouts.app')

@section('seo_title', 'Our Services — Private Sri Lanka Tours, Safaris & Beach Packages | Travel Ceylon')
@section('seo_description', 'Explore all Travel Ceylon services — ancient heritage tours, Yala wildlife safari, beach escapes, hill country adventures and fully custom private itineraries. Starting from $85/day.')
@section('seo_keywords', 'Sri Lanka tour services, private safari Sri Lanka, beach tour Sri Lanka, hill country tour, ancient temples Sri Lanka, custom Sri Lanka itinerary, Travel Ceylon services')
@section('seo_url', 'services')
@section('seo_image', asset('web/images/services-bg.jpg'))

@section('content')

<!-- ========== HERO / PAGE HEADER ========== -->
<section class="relative flex items-center justify-center overflow-hidden min-h-[70vh]" aria-label="Services Hero">
    <div class="absolute inset-0 z-0">
        <img src="web/images/02.jpg" alt="Sri Lanka private driver tour" class="object-cover w-full h-full" loading="eager">
        <div class="absolute inset-0 hero-overlay"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-dark-green/30 via-transparent to-dark-green/70"></div>
        <div class="absolute rounded-full top-20 right-20 w-96 h-96 bg-lime-green/10 blur-3xl animate-float opacity-30"></div>
        <div class="absolute rounded-full bottom-20 left-20 w-80 h-80 bg-white/5 blur-3xl animate-pulse-slow opacity-20"></div>
    </div>
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 left-10 w-20 h-0.5 bg-gradient-to-r from-lime-green to-transparent opacity-30 animate-slide-in-left delay-500"></div>
        <div class="absolute top-1/3 right-10 w-32 h-0.5 bg-gradient-to-l from-lime-green to-transparent opacity-30 animate-slide-in-right delay-600"></div>
    </div>

    <div class="relative z-10 max-w-5xl px-4 pt-24 mx-auto text-center sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center justify-center gap-2 mb-6 font-sans text-sm opacity-0 text-white/70 animate-fade-in-up" aria-label="Breadcrumb">
            <a href="index.html" class="transition-colors hover:text-lime-green">Home</a>
            <i class="text-xs fas fa-chevron-right text-white/40"></i>
            <span class="font-semibold text-lime-green">Services</span>
        </nav>

        <!-- Badge -->
        <div class="inline-flex items-center px-4 py-2 mb-8 space-x-2 border rounded-full opacity-0 glass-badge border-white/30 animate-fade-in-up">
            <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
            <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Private Driver Tours Across Sri Lanka</span>
        </div>

        <!-- Heading -->
        <h1 class="mb-6 text-4xl font-bold leading-tight text-white delay-100 opacity-0 sm:text-5xl md:text-6xl font-display animate-fade-in-up">
            Every Journey <span class="text-lime-green drop-shadow-[0_0_30px_rgba(107,217,56,0.6)] animate-shimmer">Built Around You</span>
        </h1>

        <p class="max-w-2xl mx-auto mb-8 font-sans text-xl font-light leading-relaxed delay-200 opacity-0 text-white/90 animate-fade-in-up">
            We specialize in private driver tours across Sri Lanka — crafted around your interests, your pace, your style.
        </p>

        <!-- Service Pills -->
        <div class="flex flex-wrap justify-center gap-3 mb-6 delay-300 opacity-0 animate-fade-in-up">
            <span class="px-4 py-2 font-sans text-sm border rounded-full glass-badge border-white/20 text-white/90"><i class="mr-2 fas fa-landmark text-lime-green"></i>Cultural Heritage</span>
            <span class="px-4 py-2 font-sans text-sm border rounded-full glass-badge border-white/20 text-white/90"><i class="mr-2 fas fa-mountain text-lime-green"></i>Hill Country</span>
            <span class="px-4 py-2 font-sans text-sm border rounded-full glass-badge border-white/20 text-white/90"><i class="mr-2 fas fa-paw text-lime-green"></i>Wildlife Safari</span>
            <span class="px-4 py-2 font-sans text-sm border rounded-full glass-badge border-white/20 text-white/90"><i class="mr-2 fas fa-umbrella-beach text-lime-green"></i>Beach</span>
            <span class="px-4 py-2 font-sans text-sm border rounded-full glass-badge border-white/20 text-white/90"><i class="mr-2 fas fa-heart text-lime-green"></i>Honeymoon</span>
        </div>

        <!-- Stats Strip -->
        <div class="flex flex-wrap items-center justify-center gap-6 opacity-0 animate-fade-in-up delay-400">
            <div class="flex items-center space-x-2 font-sans text-white/80"><i class="text-lg fas fa-star text-lime-green"></i><span class="text-sm"><strong class="font-bold text-white">7</strong> Tour Types</span></div>
            <div class="hidden w-px h-4 sm:block bg-white/30"></div>
            <div class="flex items-center space-x-2 font-sans text-white/80"><i class="text-lg fas fa-dollar-sign text-lime-green"></i><span class="text-sm">From <strong class="font-bold text-white">$85/day</strong></span></div>
            <div class="hidden w-px h-4 sm:block bg-white/30"></div>
            <div class="flex items-center space-x-2 font-sans text-white/80"><i class="text-lg fas fa-users text-lime-green"></i><span class="text-sm"><strong class="font-bold text-white">100%</strong> Private</span></div>
        </div>
    </div>

</section>

<!-- ========== INTRO STRIP ========== -->
<section class="relative py-12 overflow-hidden bg-gradient-to-r from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute top-0 w-64 h-64 rounded-full left-1/4 bg-lime-green blur-3xl"></div>
    </div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-6 text-center md:grid-cols-3">
            <div class="delay-100 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center gap-3 font-sans text-white">
                    <i class="text-2xl fas fa-car text-lime-green"></i>
                    <div class="text-left">
                        <p class="text-lg font-bold font-display">Private Vehicle</p>
                        <p class="text-sm text-white/70">Air-conditioned, just for you</p>
                    </div>
                </div>
            </div>
            <div class="delay-200 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center gap-3 font-sans text-white">
                    <i class="text-2xl fas fa-user-tie text-lime-green"></i>
                    <div class="text-left">
                        <p class="text-lg font-bold font-display">Professional Driver</p>
                        <p class="text-sm text-white/70">Experienced local expert</p>
                    </div>
                </div>
            </div>
            <div class="delay-300 opacity-0 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center gap-3 font-sans text-white">
                    <i class="text-2xl fas fa-route text-lime-green"></i>
                    <div class="text-left">
                        <p class="text-lg font-bold font-display">Custom Itinerary</p>
                        <p class="text-sm text-white/70">Built around your interests</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SERVICES LIST ========== -->
<section id="services-list" class="relative py-20 overflow-hidden lg:py-32 pattern-bg">
    <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 rounded-full w-96 h-96 bg-lime-green/5 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/2 translate-y-1/2 rounded-full w-96 h-96 bg-dark-green/5 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                <span class="w-2 h-2 rounded-full bg-lime-green animate-pulse"></span>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Our Tour Specializations</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                Private Driver Tours <span class="text-lime-green">Across Sri Lanka</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">Every journey is built around your interests and travel style. Choose from our signature tours or let us craft a fully custom itinerary.</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        <!-- SERVICE 1 — Cultural Heritage Tours -->
        <div class="grid items-center gap-12 mb-24 opacity-0 lg:grid-cols-2 lg:gap-20 animate-slide-in-left" data-animate>
            <div class="relative">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/dabulla.jpg" alt="Sigiriya Rock Fortress Cultural Heritage Tour" class="object-cover w-full h-[400px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <!-- Badge -->
                <div class="absolute px-4 py-2 border rounded-full top-6 left-6 glass-badge border-white/30 backdrop-blur-xl">
                    <span class="font-sans text-xs font-bold tracking-wider text-white uppercase"><i class="mr-2 fas fa-landmark text-lime-green"></i>UNESCO Sites</span>
                </div>
                <!-- Floating stat -->
                <div class="absolute p-5 bg-white border shadow-2xl -bottom-5 -right-5 rounded-2xl border-lime-green/20">
                    <p class="text-3xl font-bold text-lime-green font-display">8+</p>
                    <p class="font-sans text-xs text-gray-600">Heritage Sites</p>
                </div>
            </div>
            <div>
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <i class="text-sm fas fa-landmark text-lime-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Tour Type 01</span>
                </div>
                <h3 class="mb-4 text-3xl font-bold lg:text-4xl font-display text-dark-green">Cultural Heritage Tours</h3>
                <p class="mb-6 font-sans text-lg leading-relaxed text-gray-700">Step into the ancient heart of Sri Lanka. Our cultural heritage tours take you through UNESCO World Heritage Sites, sacred temples, royal palaces, and thousand-year-old civilizations.</p>
                <ul class="mb-6 space-y-3 font-sans text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Sigiriya Rock Fortress — the 5th-century "Lion Rock"</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Dambulla Cave Temple — Sri Lanka's largest cave complex</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Temple of the Sacred Tooth Relic, Kandy</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Ancient city of Polonnaruwa & Anuradhapura</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Galle Dutch Fort — colonial coastal gem</span></li>
                </ul>
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">From $85/day</span>
                    <span class="px-3 py-1.5 rounded-full bg-dark-green/10 border border-dark-green/20 text-sm font-semibold text-dark-green font-sans">3–14 Day Options</span>
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">All Ages Welcome</span>
                </div>
                <a href="contact.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-lime-green to-forest-green-600 hover:shadow-2xl hover:shadow-lime-green/30 hover:scale-105">
                    <span>Book This Tour</span>
                    <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

        <!-- SERVICE 2 — Hill Country -->
        <div class="grid items-center gap-12 mb-24 opacity-0 lg:grid-cols-2 lg:gap-20 animate-fade-in-up" data-animate>
            <div class="order-2 lg:order-1">
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                    <i class="text-sm fas fa-mountain text-dark-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">Tour Type 02</span>
                </div>
                <h3 class="mb-4 text-3xl font-bold lg:text-4xl font-display text-dark-green">Hill Country Scenic Tours</h3>
                <p class="mb-6 font-sans text-lg leading-relaxed text-gray-700">Journey into Sri Lanka's misty highlands — a world of emerald tea plantations, cascading waterfalls, cool mountain air, and breathtaking panoramic views.</p>
                <ul class="mb-6 space-y-3 font-sans text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Ella — Nine Arch Bridge & Little Adam's Peak</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Nuwara Eliya — lush tea estates and colonial charm</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Horton Plains & World's End viewpoint</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Scenic train journey through tea country</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Ravana Waterfall & Bambarakanda Falls</span></li>
                </ul>
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">From $85/day</span>
                    <span class="px-3 py-1.5 rounded-full bg-dark-green/10 border border-dark-green/20 text-sm font-semibold text-dark-green font-sans">2–7 Day Options</span>
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">Scenic Routes</span>
                </div>
                <a href="contact.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-dark-green to-forest-green hover:shadow-2xl hover:scale-105">
                    <span>Book This Tour</span>
                    <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
            </div>
            <div class="relative order-1 lg:order-2">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/04.jpg" alt="Sri Lanka Hill Country Tea Plantations Ella" class="object-cover w-full h-[400px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute px-4 py-2 border rounded-full top-6 right-6 glass-badge border-white/30 backdrop-blur-xl">
                    <span class="font-sans text-xs font-bold tracking-wider text-white uppercase"><i class="mr-2 fas fa-mountain text-lime-green"></i>Scenic Highland</span>
                </div>
                <div class="absolute p-5 bg-white border shadow-2xl -bottom-5 -left-5 rounded-2xl border-dark-green/20">
                    <p class="text-3xl font-bold text-dark-green font-display">2K<span class="text-lg">m+</span></p>
                    <p class="font-sans text-xs text-gray-600">Altitude Views</p>
                </div>
            </div>
        </div>

        <!-- SERVICE 3 — Wildlife Safari -->
        <div class="grid items-center gap-12 mb-24 opacity-0 lg:grid-cols-2 lg:gap-20 animate-slide-in-left" data-animate>
            <div class="relative">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/yala.jpg" alt="Yala National Park Wildlife Safari Sri Lanka" class="object-cover w-full h-[400px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute px-4 py-2 border rounded-full top-6 left-6 glass-badge border-white/30 backdrop-blur-xl">
                    <span class="font-sans text-xs font-bold tracking-wider text-white uppercase"><i class="mr-2 fas fa-paw text-lime-green"></i>Wildlife Encounters</span>
                </div>
                <div class="absolute p-5 bg-white border shadow-2xl -bottom-5 -right-5 rounded-2xl border-lime-green/20">
                    <p class="text-3xl font-bold text-lime-green font-display">200+</p>
                    <p class="font-sans text-xs text-gray-600">Species Spotted</p>
                </div>
            </div>
            <div>
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <i class="text-sm fas fa-paw text-lime-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Tour Type 03</span>
                </div>
                <h3 class="mb-4 text-3xl font-bold lg:text-4xl font-display text-dark-green">Wildlife Safari Experiences</h3>
                <p class="mb-6 font-sans text-lg leading-relaxed text-gray-700">Sri Lanka is one of Asia's finest wildlife destinations. Encounter leopards, elephants, sloth bears, and exotic birds in their natural habitat — unforgettable safari moments await.</p>
                <ul class="mb-6 space-y-3 font-sans text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Yala National Park — highest leopard density in Asia</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Udawalawe — Sri Lanka's elephant sanctuary</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Wilpattu — remote wilderness leopard territory</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Minneriya — The Gathering (world's largest elephant assembly)</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Expert wildlife guide included</span></li>
                </ul>
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">From $85/day</span>
                    <span class="px-3 py-1.5 rounded-full bg-dark-green/10 border border-dark-green/20 text-sm font-semibold text-dark-green font-sans">Half & Full Day</span>
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">Expert Safari Guide</span>
                </div>
                <a href="contact.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-lime-green to-forest-green-600 hover:shadow-2xl hover:shadow-lime-green/30 hover:scale-105">
                    <span>Book This Tour</span>
                    <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

        <!-- SERVICE 4 — Beach & Relaxation -->
        <div class="grid items-center gap-12 mb-24 opacity-0 lg:grid-cols-2 lg:gap-20 animate-fade-in-up" data-animate>
            <div class="order-2 lg:order-1">
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                    <i class="text-sm fas fa-umbrella-beach text-dark-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">Tour Type 04</span>
                </div>
                <h3 class="mb-4 text-3xl font-bold lg:text-4xl font-display text-dark-green">Beach & Relaxation Holidays</h3>
                <p class="mb-6 font-sans text-lg leading-relaxed text-gray-700">Unwind on Sri Lanka's stunning coastline — golden sands, crystal-clear Indian Ocean waters, and spectacular sunsets. The perfect escape for those who want to slow down and soak it all in.</p>
                <ul class="mb-6 space-y-3 font-sans text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Mirissa — whale watching and pristine beaches</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Unawatuna — calm turquoise bay, perfect for swimming</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Arugam Bay — world-renowned surf destination</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Bentota — water sports and luxury beach resorts</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Trincomalee — natural harbour and coral reefs</span></li>
                </ul>
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">From $85/day</span>
                    <span class="px-3 py-1.5 rounded-full bg-dark-green/10 border border-dark-green/20 text-sm font-semibold text-dark-green font-sans">Flexible Duration</span>
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">Hotel Freedom</span>
                </div>
                <a href="contact.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-dark-green to-forest-green hover:shadow-2xl hover:scale-105">
                    <span>Book This Tour</span>
                    <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
            </div>
            <div class="relative order-1 lg:order-2">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/beach.jpg" alt="Sri Lanka beach holiday relaxation" class="object-cover w-full h-[400px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute px-4 py-2 border rounded-full top-6 right-6 glass-badge border-white/30 backdrop-blur-xl">
                    <span class="font-sans text-xs font-bold tracking-wider text-white uppercase"><i class="mr-2 fas fa-water text-lime-green"></i>Coastal Paradise</span>
                </div>
                <div class="absolute p-5 bg-white border shadow-2xl -bottom-5 -left-5 rounded-2xl border-dark-green/20">
                    <p class="text-3xl font-bold text-dark-green font-display">1,340<span class="text-lg">km</span></p>
                    <p class="font-sans text-xs text-gray-600">Coastline</p>
                </div>
            </div>
        </div>

        <!-- SERVICE 5 — Honeymoon & Couple Tours -->
        <div class="grid items-center gap-12 mb-24 opacity-0 lg:grid-cols-2 lg:gap-20 animate-slide-in-left" data-animate>
            <div class="relative">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/01.jpg" alt="Sri Lanka honeymoon couple tour romantic" class="object-cover w-full h-[400px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute px-4 py-2 border rounded-full top-6 left-6 glass-badge border-white/30 backdrop-blur-xl">
                    <span class="font-sans text-xs font-bold tracking-wider text-white uppercase"><i class="mr-2 fas fa-heart text-lime-green"></i>Romantic Getaway</span>
                </div>
                <div class="absolute p-5 bg-white border shadow-2xl -bottom-5 -right-5 rounded-2xl border-lime-green/20">
                    <p class="text-3xl font-bold text-lime-green font-display">100%</p>
                    <p class="font-sans text-xs text-gray-600">Private & Intimate</p>
                </div>
            </div>
            <div>
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                    <i class="text-sm fas fa-heart text-lime-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Tour Type 05</span>
                </div>
                <h3 class="mb-4 text-3xl font-bold lg:text-4xl font-display text-dark-green">Honeymoon & Couple Tours</h3>
                <p class="mb-6 font-sans text-lg leading-relaxed text-gray-700">Sri Lanka is one of the world's most romantic destinations. Let us craft a magical, intimate journey for two — from mountain mists to sunset beaches, every moment is designed for you.</p>
                <ul class="mb-6 space-y-3 font-sans text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Romantic boutique villa recommendations</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Sunset boat rides & candlelit beach dinners</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Hill country scenic drives & tea estate stays</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Whale watching at Mirissa</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Completely private, fully personalized experience</span></li>
                </ul>
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">From $85/day</span>
                    <span class="px-3 py-1.5 rounded-full bg-dark-green/10 border border-dark-green/20 text-sm font-semibold text-dark-green font-sans">7–14 Day Packages</span>
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">Fully Private</span>
                </div>
                <a href="contact.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-lime-green to-forest-green-600 hover:shadow-2xl hover:shadow-lime-green/30 hover:scale-105">
                    <span>Book This Tour</span>
                    <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

        <!-- SERVICE 6 — Family Travel -->
        <div class="grid items-center gap-12 mb-24 opacity-0 lg:grid-cols-2 lg:gap-20 animate-fade-in-up" data-animate>
            <div class="order-2 lg:order-1">
                <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-dark-green/10 border-dark-green/20">
                    <i class="text-sm fas fa-users text-dark-green"></i>
                    <span class="font-sans text-sm font-semibold tracking-wider uppercase text-dark-green">Tour Type 06</span>
                </div>
                <h3 class="mb-4 text-3xl font-bold lg:text-4xl font-display text-dark-green">Family Travel Packages</h3>
                <p class="mb-6 font-sans text-lg leading-relaxed text-gray-700">Sri Lanka is a perfect family destination. Our family tours are carefully designed to engage and excite every age — from elephant encounters to ancient fortresses, there's something for everyone.</p>
                <ul class="mb-6 space-y-3 font-sans text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Elephant orphanage visits & wildlife safari</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Kid-friendly temples and cultural sites</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Spacious, comfortable private vehicles</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Flexible pace — no rushing, no pressure</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Safe, trusted, family-oriented driver guides</span></li>
                </ul>
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">From $85/day</span>
                    <span class="px-3 py-1.5 rounded-full bg-dark-green/10 border border-dark-green/20 text-sm font-semibold text-dark-green font-sans">All Ages</span>
                    <span class="px-3 py-1.5 rounded-full bg-lime-green/10 border border-lime-green/20 text-sm font-semibold text-lime-green font-sans">Spacious Vehicles</span>
                </div>
                <a href="contact.html" class="inline-flex items-center gap-2 px-6 py-3 font-sans font-semibold text-white transition-all duration-300 rounded-full shadow-lg group bg-gradient-to-r from-dark-green to-forest-green hover:shadow-2xl hover:scale-105">
                    <span>Book This Tour</span>
                    <i class="transition-transform duration-300 transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
            </div>
            <div class="relative order-1 lg:order-2">
                <div class="overflow-hidden shadow-2xl rounded-3xl img-overlay">
                    <img src="web/images/03.jpg" alt="Sri Lanka family travel elephant safari" class="object-cover w-full h-[400px] hover:scale-105 transition-transform duration-700" loading="lazy">
                </div>
                <div class="absolute px-4 py-2 border rounded-full top-6 right-6 glass-badge border-white/30 backdrop-blur-xl">
                    <span class="font-sans text-xs font-bold tracking-wider text-white uppercase"><i class="mr-2 fas fa-users text-lime-green"></i>Family Friendly</span>
                </div>
                <div class="absolute p-5 bg-white border shadow-2xl -bottom-5 -left-5 rounded-2xl border-dark-green/20">
                    <p class="text-3xl font-bold text-dark-green font-display">All</p>
                    <p class="font-sans text-xs text-gray-600">Ages Welcome</p>
                </div>
            </div>
        </div>

        <!-- SERVICE 7 — Custom Itineraries (Full Width Special Card) -->
        <div class="relative p-10 overflow-hidden opacity-0 rounded-3xl lg:p-16 bg-gradient-to-br from-dark-green via-forest-green to-dark-green animate-fade-in-up" data-animate>
            <div class="absolute inset-0 opacity-10" aria-hidden="true">
                <div class="absolute rounded-full top-10 right-10 w-72 h-72 bg-lime-green blur-3xl animate-float"></div>
                <div class="absolute bg-white rounded-full bottom-10 left-10 w-60 h-60 blur-3xl floating" style="animation-delay:1s;"></div>
            </div>
            <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(107,217,56,0.3) 1px, transparent 1px); background-size: 25px 25px;" aria-hidden="true"></div>
            <div class="relative z-10 grid items-center gap-12 lg:grid-cols-2">
                <div>
                    <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full glass-badge border-white/30">
                        <i class="text-sm fas fa-magic text-lime-green"></i>
                        <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Tour Type 07</span>
                    </div>
                    <h3 class="mb-4 text-3xl font-bold text-white lg:text-4xl font-display">
                        Fully Customized <span class="text-lime-green">Sri Lanka Itineraries</span>
                    </h3>
                    <p class="mb-6 font-sans text-lg leading-relaxed text-white/85">Can't find the right tour above? No problem. We specialize in building completely bespoke Sri Lanka journeys — designed from scratch around your exact preferences, schedule, and budget.</p>
                    <ul class="mb-8 space-y-3 font-sans text-white/85">
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>You tell us your interests — we build the route</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Any duration — 1 day to 30 days</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Mix of culture, wildlife, beach, mountains</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Airport pickup + seamless daily logistics</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-lime-green mt-0.5 flex-shrink-0"></i><span>Transparent pricing — $85/day or $1/km</span></li>
                    </ul>
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <a href="contact.html" class="relative inline-flex items-center justify-center gap-3 px-8 py-4 overflow-hidden font-sans text-lg font-bold text-white transition-all rounded-full shadow-lg group btn-shimmer hover:scale-105">
                            <i class="fas fa-paper-plane"></i>
                            <span>Plan My Custom Trip</span>
                            <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                            <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                        </a>
                        <a href="contact.html" class="inline-flex items-center justify-center gap-3 px-8 py-4 font-sans text-lg font-bold text-white transition-all duration-300 border-2 rounded-full border-white/70 hover:bg-white hover:text-dark-green hover:scale-105">
                            <i class="fas fa-phone"></i> Call Us
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-5 text-center transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <i class="mb-3 text-3xl text-lime-green fas fa-calendar-alt"></i>
                        <p class="text-xl font-bold text-white font-display">1–30</p>
                        <p class="font-sans text-sm text-white/70">Days Available</p>
                    </div>
                    <div class="p-5 text-center transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <i class="mb-3 text-3xl text-lime-green fas fa-map-marked-alt"></i>
                        <p class="text-xl font-bold text-white font-display">50+</p>
                        <p class="font-sans text-sm text-white/70">Destinations</p>
                    </div>
                    <div class="p-5 text-center transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <i class="mb-3 text-3xl text-lime-green fas fa-dollar-sign"></i>
                        <p class="text-xl font-bold text-white font-display">$85</p>
                        <p class="font-sans text-sm text-white/70">Per Day</p>
                    </div>
                    <div class="p-5 text-center transition-all duration-300 border rounded-2xl bg-white/10 border-white/20 backdrop-blur-sm hover:bg-white/15">
                        <i class="mb-3 text-3xl text-lime-green fas fa-star"></i>
                        <p class="text-xl font-bold text-white font-display">4.9/5</p>
                        <p class="font-sans text-sm text-white/70">Rating</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== WHAT'S ALWAYS INCLUDED SECTION ========== -->
<section class="relative py-20 overflow-hidden bg-white lg:py-28">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-br from-lime-green/5 to-transparent rounded-full blur-3xl -translate-y-1/2 translate-x-1/2" aria-hidden="true"></div>
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-16 text-center opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-4 py-2 mb-6 space-x-2 border rounded-full bg-lime-green/10 border-lime-green/20">
                <i class="text-sm fas fa-check-double text-lime-green"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-lime-green">Always Included</span>
            </div>
            <h2 class="mb-4 text-4xl font-bold lg:text-5xl font-display text-dark-green">
                Every Tour <span class="text-lime-green">Includes</span>
            </h2>
            <p class="max-w-2xl mx-auto font-sans text-lg text-gray-700">No matter which tour you choose, every private tour package includes these as standard</p>
            <div class="w-24 h-1 mx-auto mt-6 rounded-full bg-gradient-to-r from-transparent via-lime-green to-transparent"></div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div class="flex items-start gap-5 p-6 transition-all duration-300 delay-100 border opacity-0 rounded-2xl bg-gradient-to-br from-lime-green/5 to-white border-lime-green/20 hover:shadow-lg hover:shadow-lime-green/10 hover:-translate-y-1 card-hover animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10">
                    <i class="text-2xl fas fa-car text-lime-green"></i>
                </div>
                <div>
                    <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Private AC Vehicle</h4>
                    <p class="font-sans text-sm leading-relaxed text-gray-600">Comfortable air-conditioned private car or van, exclusively for your group.</p>
                </div>
            </div>
            <div class="flex items-start gap-5 p-6 transition-all duration-300 delay-200 border opacity-0 rounded-2xl bg-gradient-to-br from-dark-green/5 to-white border-dark-green/20 hover:shadow-lg hover:-translate-y-1 card-hover animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-dark-green/20 to-dark-green/10">
                    <i class="text-2xl fas fa-user-tie text-dark-green"></i>
                </div>
                <div>
                    <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Professional Driver Guide</h4>
                    <p class="font-sans text-sm leading-relaxed text-gray-600">Experienced, English-speaking chauffeur and local guide in one.</p>
                </div>
            </div>
            <div class="flex items-start gap-5 p-6 transition-all duration-300 delay-300 border opacity-0 rounded-2xl bg-gradient-to-br from-lime-green/5 to-white border-lime-green/20 hover:shadow-lg hover:shadow-lime-green/10 hover:-translate-y-1 card-hover animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10">
                    <i class="text-2xl fas fa-plane-arrival text-lime-green"></i>
                </div>
                <div>
                    <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Airport Pickup</h4>
                    <p class="font-sans text-sm leading-relaxed text-gray-600">Stress-free arrival collection from Bandaranaike International Airport.</p>
                </div>
            </div>
            <div class="flex items-start gap-5 p-6 transition-all duration-300 delay-100 border opacity-0 rounded-2xl bg-gradient-to-br from-dark-green/5 to-white border-dark-green/20 hover:shadow-lg hover:-translate-y-1 card-hover animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-dark-green/20 to-dark-green/10">
                    <i class="text-2xl fas fa-route text-dark-green"></i>
                </div>
                <div>
                    <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Custom Itinerary Planning</h4>
                    <p class="font-sans text-sm leading-relaxed text-gray-600">Expertly designed route tailored entirely to your interests and schedule.</p>
                </div>
            </div>
            <div class="flex items-start gap-5 p-6 transition-all duration-300 delay-200 border opacity-0 rounded-2xl bg-gradient-to-br from-lime-green/5 to-white border-lime-green/20 hover:shadow-lg hover:shadow-lime-green/10 hover:-translate-y-1 card-hover animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-lime-green/20 to-forest-green/10">
                    <i class="text-2xl fas fa-dollar-sign text-lime-green"></i>
                </div>
                <div>
                    <h4 class="mb-1 text-lg font-bold font-display text-dark-green">Transparent Pricing</h4>
                    <p class="font-sans text-sm leading-relaxed text-gray-600">$85/day or $1/km — no hidden fees, no surprise charges, ever.</p>
                </div>
            </div>
            <div class="flex items-start gap-5 p-6 transition-all duration-300 delay-300 border opacity-0 rounded-2xl bg-gradient-to-br from-dark-green/5 to-white border-dark-green/20 hover:shadow-lg hover:-translate-y-1 card-hover animate-fade-in-up" data-animate>
                <div class="flex items-center justify-center flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-dark-green/20 to-dark-green/10">
                    <i class="text-2xl fas fa-headset text-dark-green"></i>
                </div>
                <div>
                    <h4 class="mb-1 text-lg font-bold font-display text-dark-green">24/7 Support</h4>
                    <p class="font-sans text-sm leading-relaxed text-gray-600">Round-the-clock assistance throughout every day of your journey.</p>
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
                Ready to Explore <span class="text-lime-green">Sri Lanka?</span>
            </h2>
            <p class="max-w-3xl mx-auto mb-10 font-sans text-xl leading-relaxed text-gray-700">
                Tell us your dream trip — we'll design the perfect private tour around it. Starting from just <strong class="text-dark-green">$85 per day.</strong>
            </p>
            <div class="flex flex-col justify-center gap-4 mb-10 sm:flex-row">
                <a href="contact.html" class="relative inline-flex items-center justify-center gap-3 px-8 py-4 overflow-hidden font-sans text-lg font-bold text-white transition-all rounded-full shadow-lg group btn-shimmer hover:scale-105">
                    <i class="transition-transform fas fa-paper-plane group-hover:translate-x-1"></i>
                    <span>Plan My Trip Now</span>
                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                    <div class="absolute inset-0 transition-transform duration-700 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                </a>
                <a href="faq.html" class="inline-flex items-center justify-center gap-3 px-8 py-4 font-sans text-lg font-bold transition-all duration-300 border-2 rounded-full hover:scale-105 hover:shadow-xl text-dark-green border-dark-green hover:bg-dark-green hover:text-white">
                    <i class="fas fa-question-circle"></i> View FAQ
                </a>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-6 font-sans text-sm text-gray-600">
                <div class="flex items-center gap-2"><i class="text-lg fas fa-shield-alt text-lime-green"></i><span>100% Transparent Pricing</span></div>
                <div class="hidden w-px h-4 bg-gray-300 sm:block"></div>
                <div class="flex items-center gap-2"><i class="text-lg fas fa-hotel text-lime-green"></i><span>Total Hotel Freedom</span></div>
                <div class="hidden w-px h-4 bg-gray-300 sm:block"></div>
                <div class="flex items-center gap-2"><i class="text-lg fas fa-headset text-lime-green"></i><span>24/7 Support</span></div>
            </div>
        </div>
    </div>
</section>

@endsection