@extends('layouts.app')

@section('seo_title', 'Frequently Asked Questions — Sri Lanka Private Tours | Travel Ceylon')
@section('seo_description', 'Have questions about our private Sri Lanka tours? Find answers about pricing, itineraries, airport pickup, hotel freedom, cancellations and more.')
@section('seo_keywords', 'Sri Lanka tour FAQ, private tour questions, Travel Ceylon FAQ, Sri Lanka travel guide, chauffeur tour pricing, Sri Lanka itinerary questions')
@section('seo_url', 'faq')
@section('seo_image', asset('web/images/hero-bg.jpg'))

@section('content')

<!-- ========== HERO ========== -->
<section class="relative flex items-center justify-center overflow-hidden min-h-[60vh]" aria-label="FAQ Hero">
    <div class="absolute inset-0 z-0">
        <img src="web/images/02.jpg" alt="Sri Lanka FAQ hero" class="object-cover w-full h-full" loading="eager">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-green/88 via-dark-green/65 to-dark-green/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-dark-green/80 via-transparent to-transparent"></div>
        <div class="absolute rounded-full top-20 right-20 w-80 h-80 bg-lime-green/8 blur-3xl animate-float opacity-60"></div>
        <div class="absolute rounded-full bottom-10 left-20 w-72 h-72 bg-white/5 blur-3xl animate-pulse-slow"></div>
        <div class="absolute hidden top-28 right-28 text-lime-green/8 text-9xl lg:block animate-float" style="animation-delay:1s;"><i class="fas fa-question"></i></div>
    </div>

    <div class="relative z-10 max-w-4xl px-4 pt-24 mx-auto text-center sm:px-6 lg:px-8">
        <nav class="flex items-center justify-center gap-2 mb-6 font-sans text-sm opacity-0 text-white/60 animate-fade-in-up" aria-label="Breadcrumb">
            <a href="index.html" class="transition-colors hover:text-lime-green">Home</a>
            <i class="text-xs fas fa-chevron-right text-white/30"></i>
            <span class="font-semibold text-lime-green">FAQ</span>
        </nav>

        <div class="inline-flex items-center px-5 py-2.5 mb-8 space-x-3 border rounded-full opacity-0 glass-badge border-white/30 animate-fade-in-up">
            <i class="text-sm fas fa-question-circle text-lime-green animate-pulse"></i>
            <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Frequently Asked Questions</span>
        </div>

        <h1 class="mb-5 text-4xl font-bold leading-tight text-white delay-100 opacity-0 sm:text-5xl md:text-6xl font-display animate-fade-in-up">
            Everything You Need
            <span class="block mt-1 text-lime-green drop-shadow-[0_0_30px_rgba(107,217,56,0.5)] animate-shimmer">to Know</span>
        </h1>
        <p class="max-w-2xl mx-auto mb-8 font-sans text-xl font-light leading-relaxed delay-200 opacity-0 text-white/90 animate-fade-in-up">
            Quick answers to the most common questions about our private Sri Lanka tours. Can't find what you need? Just ask us directly.
        </p>

        <!-- Search Bar -->
        <div class="max-w-xl mx-auto delay-300 opacity-0 animate-fade-in-up">
            <div class="relative">
                <i class="absolute text-lg -translate-y-1/2 fas fa-search left-5 top-1/2 text-white/50"></i>
                <input type="text" id="faq-search" placeholder="Search questions... e.g. pricing, vehicle, booking"
                    class="w-full py-4 pr-6 font-sans text-base text-white transition-all duration-300 border pl-14 rounded-2xl glass-badge border-white/30 bg-white/10 backdrop-blur-xl placeholder-white/50 focus:outline-none focus:border-lime-green/60 focus:bg-white/15">
            </div>
        </div>
    </div>

  
</section>

<!-- ========== QUICK STATS STRIP ========== -->
<section class="relative py-10 overflow-hidden bg-gradient-to-r from-dark-green via-forest-green to-dark-green">
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-6 text-center sm:grid-cols-2 lg:grid-cols-4">
            <div class="delay-100 opacity-0 animate-fade-in-up" data-animate>
                <p class="mb-1 text-3xl font-bold text-lime-green font-display">20+</p>
                <p class="font-sans text-sm text-white/70">Questions Answered</p>
            </div>
            <div class="delay-200 opacity-0 animate-fade-in-up" data-animate>
                <p class="mb-1 text-3xl font-bold text-lime-green font-display">7</p>
                <p class="font-sans text-sm text-white/70">Topic Categories</p>
            </div>
            <div class="delay-300 opacity-0 animate-fade-in-up" data-animate>
                <p class="mb-1 text-3xl font-bold text-lime-green font-display">&lt;24h</p>
                <p class="font-sans text-sm text-white/70">Custom Question Reply</p>
            </div>
            <div class="opacity-0 animate-fade-in-up delay-400" data-animate>
                <p class="mb-1 text-3xl font-bold text-lime-green font-display">$0</p>
                <p class="font-sans text-sm text-white/70">Hidden Fees, Ever</p>
            </div>
        </div>
    </div>
</section>

<!-- ========== FAQ CONTENT ========== -->
<section id="faq-content" class="relative py-20 overflow-hidden lg:py-28 pattern-bg">
    <div class="absolute top-0 left-0 -translate-x-1/2 w-[500px] h-[500px] bg-lime-green/4 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 right-0 translate-x-1/2 w-[500px] h-[500px] bg-dark-green/4 rounded-full blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-4 lg:gap-12">

            <!-- LEFT: Category Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-28">
                    <h3 class="flex items-center gap-2 mb-5 text-lg font-bold text-dark-green font-display">
                        <i class="fas fa-filter text-lime-green"></i> Browse by Topic
                    </h3>
                    <nav class="space-y-2" id="category-nav" aria-label="FAQ categories">
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left transition-all duration-300 border faq-cat-btn rounded-xl bg-gradient-to-r from-lime-green/15 to-lime-green/5 border-lime-green/30 text-dark-green" data-cat="all">
                            <i class="w-5 text-center fas fa-th-large text-lime-green"></i> All Questions
                            <span class="ml-auto text-xs bg-lime-green/20 text-lime-green px-2 py-0.5 rounded-full font-bold" id="all-count">20</span>
                        </button>
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left text-gray-600 transition-all duration-300 border border-transparent faq-cat-btn rounded-xl hover:bg-lime-green/8 hover:border-lime-green/20 hover:text-dark-green" data-cat="pricing">
                            <i class="w-5 text-center fas fa-dollar-sign text-lime-green"></i> Pricing & Costs
                            <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">5</span>
                        </button>
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left text-gray-600 transition-all duration-300 border border-transparent faq-cat-btn rounded-xl hover:bg-lime-green/8 hover:border-lime-green/20 hover:text-dark-green" data-cat="vehicle">
                            <i class="w-5 text-center fas fa-car text-lime-green"></i> Vehicle & Driver
                            <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">4</span>
                        </button>
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left text-gray-600 transition-all duration-300 border border-transparent faq-cat-btn rounded-xl hover:bg-lime-green/8 hover:border-lime-green/20 hover:text-dark-green" data-cat="booking">
                            <i class="w-5 text-center fas fa-calendar-check text-lime-green"></i> Booking & Planning
                            <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">3</span>
                        </button>
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left text-gray-600 transition-all duration-300 border border-transparent faq-cat-btn rounded-xl hover:bg-lime-green/8 hover:border-lime-green/20 hover:text-dark-green" data-cat="itinerary">
                            <i class="w-5 text-center fas fa-map-marked-alt text-lime-green"></i> Itinerary & Tours
                            <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">3</span>
                        </button>
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left text-gray-600 transition-all duration-300 border border-transparent faq-cat-btn rounded-xl hover:bg-lime-green/8 hover:border-lime-green/20 hover:text-dark-green" data-cat="hotels">
                            <i class="w-5 text-center fas fa-hotel text-lime-green"></i> Hotels & Stays
                            <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">2</span>
                        </button>
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left text-gray-600 transition-all duration-300 border border-transparent faq-cat-btn rounded-xl hover:bg-lime-green/8 hover:border-lime-green/20 hover:text-dark-green" data-cat="logistics">
                            <i class="w-5 text-center fas fa-plane text-lime-green"></i> Airport & Logistics
                            <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">2</span>
                        </button>
                        <button class="flex items-center w-full gap-3 px-4 py-3 font-sans text-sm font-semibold text-left text-gray-600 transition-all duration-300 border border-transparent faq-cat-btn rounded-xl hover:bg-lime-green/8 hover:border-lime-green/20 hover:text-dark-green" data-cat="practical">
                            <i class="w-5 text-center fas fa-globe-asia text-lime-green"></i> Sri Lanka Tips
                            <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">3</span>
                        </button>
                    </nav>

                    <!-- Still have questions card -->
                    <div class="p-5 mt-8 border rounded-2xl bg-gradient-to-br from-lime-green/10 to-dark-green/5 border-lime-green/25">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 rounded-xl bg-lime-green/20">
                                <i class="fas fa-comments text-lime-green"></i>
                            </div>
                            <h4 class="text-sm font-bold text-dark-green font-display">Still Have Questions?</h4>
                        </div>
                        <p class="mb-4 font-sans text-sm leading-relaxed text-gray-600">Can't find your answer? We reply within 24 hours.</p>
                        <a href="https://wa.me/94XXXXXXXX" target="_blank" class="flex items-center justify-center w-full gap-2 py-3 mb-2 font-sans text-sm font-bold text-white transition-all bg-green-500 rounded-xl hover:bg-green-600 hover:scale-105">
                            <i class="text-lg fab fa-whatsapp"></i> WhatsApp Us
                        </a>
                        <a href="contact.html" class="flex items-center justify-center w-full gap-2 py-3 font-sans text-sm font-bold transition-all border-2 rounded-xl border-dark-green text-dark-green hover:bg-dark-green hover:text-white">
                            <i class="fas fa-envelope"></i> Send a Message
                        </a>
                    </div>
                </div>
            </div>

            <!-- RIGHT: FAQ Accordion -->
            <div class="lg:col-span-3" id="faq-accordion">

                <!-- No results message -->
                <div id="no-results" class="hidden py-16 text-center">
                    <i class="block mb-4 text-5xl text-gray-300 fas fa-search"></i>
                    <h3 class="mb-2 text-xl font-bold text-gray-500 font-display">No questions found</h3>
                    <p class="font-sans text-gray-400">Try different keywords or <a href="contact.html" class="font-bold text-lime-green hover:underline">ask us directly</a></p>
                </div>

                <!-- ── CATEGORY: PRICING ── -->
                <div class="mb-10 faq-category" data-category="pricing">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-lime-green/20 to-lime-green/5">
                            <i class="text-xl fas fa-dollar-sign text-lime-green"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-display text-dark-green">Pricing & Costs</h2>
                            <p class="font-sans text-sm text-gray-500">Everything about our transparent pricing</p>
                        </div>
                    </div>
                    <div class="space-y-3">

                        <div class="faq-item" data-category="pricing">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">What does the $85/day rate include?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="mb-3 font-sans leading-relaxed text-gray-700">The $85/day rate includes:</p>
                                    <ul class="space-y-2 font-sans text-gray-600">
                                        <li class="flex items-center gap-2"><i class="flex-shrink-0 text-sm fas fa-check text-lime-green"></i>Private air-conditioned vehicle for the full day</li>
                                        <li class="flex items-center gap-2"><i class="flex-shrink-0 text-sm fas fa-check text-lime-green"></i>Professional driver guide — exclusively for your group</li>
                                        <li class="flex items-center gap-2"><i class="flex-shrink-0 text-sm fas fa-check text-lime-green"></i>Fuel and all highway tolls</li>
                                        <li class="flex items-center gap-2"><i class="flex-shrink-0 text-sm fas fa-check text-lime-green"></i>Airport pickup on your arrival day</li>
                                        <li class="flex items-center gap-2"><i class="flex-shrink-0 text-sm fas fa-check text-lime-green"></i>24/7 support via WhatsApp</li>
                                    </ul>
                                    <p class="mt-3 font-sans text-sm italic text-gray-500">Not included: hotel accommodation, entrance fees to attractions, meals — these are your personal choices.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="pricing">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Are there any hidden fees or extra charges?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700"><strong class="text-dark-green">Absolutely none.</strong> The price we quote is the price you pay. There is no driver accommodation surcharge, no fuel top-up fee, no tips obligation, and no commission scheme for hotels. Our pricing philosophy is 100% transparent — we believe surprises belong only in your Sri Lanka experience, not in your invoice.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="pricing">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">What is the $1/km rate and when should I use it?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700">The $1/km rate is ideal for <strong class="text-dark-green">shorter, point-to-point transfers</strong> — such as airport to hotel, city to city, or a single-day excursion. We calculate the exact distance upfront so you know the full cost before we begin. For multi-day tours, the $85/day flat rate is usually more economical.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="pricing">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Is a deposit required to confirm my booking?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700">Yes, a small deposit secures your dates. The remaining balance is settled at the end of your tour. We discuss exact deposit terms during planning — it is always reasonable and clearly agreed upfront. We accept bank transfer, PayPal, and other methods based on your preference.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="pricing">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Do you charge extra for a large group?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700">For groups of 5 or more, we may arrange a larger vehicle (van/minibus) which has a slightly different daily rate. We will advise you on the best vehicle option when you share your group size — the pricing remains transparent and agreed before booking.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CATEGORY: VEHICLE ── -->
                <div class="mb-10 faq-category" data-category="vehicle">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-dark-green/15 to-dark-green/5">
                            <i class="text-xl fas fa-car text-dark-green"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-display text-dark-green">Vehicle & Driver</h2>
                            <p class="font-sans text-sm text-gray-500">About your private car and guide</p>
                        </div>
                    </div>
                    <div class="space-y-3">

                        <div class="faq-item" data-category="vehicle">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">What type of vehicle will we travel in?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700">We use clean, well-maintained <strong class="text-dark-green">air-conditioned private vehicles</strong> — typically a Toyota or similar comfortable sedan/SUV for 1–4 travelers, or a spacious van for larger groups. The vehicle is exclusively yours for the duration of your tour — no other passengers, ever.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="vehicle">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Does the driver speak English?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700">Yes. Our driver guides are <strong class="text-dark-green">fluent English speakers</strong> with extensive knowledge of Sri Lanka's history, culture, wildlife, and food. They are friendly, professional, and genuinely passionate about sharing their beautiful island with visitors.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="vehicle">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Is the driver also a guide, or just a driver?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700">Our drivers are <strong class="text-dark-green">driver-guides</strong> — they provide local insights, recommend hidden restaurants, share historical context, and help you get the most out of every destination. They are not just behind the wheel — they are your personal Sri Lanka companion.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="vehicle">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Is the vehicle available for the entire day?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700">Yes. The $85/day rate gives you the vehicle and driver for a <strong class="text-dark-green">full day</strong> — typically from early morning until late evening. There is no meter running, no per-hour charge. If you want to start at 5AM for a sunrise visit, that's perfectly fine.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CATEGORY: BOOKING ── -->
                <div class="mb-10 faq-category" data-category="booking">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-lime-green/20 to-lime-green/5">
                            <i class="text-xl fas fa-calendar-check text-lime-green"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-display text-dark-green">Booking & Planning</h2>
                            <p class="font-sans text-sm text-gray-500">How to reserve your tour</p>
                        </div>
                    </div>
                    <div class="space-y-3">

                        <div class="faq-item" data-category="booking">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">How far in advance should I book?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700">We recommend booking <strong class="text-dark-green">at least 2–4 weeks in advance</strong>, especially during peak season (December–March and July–August). That said, we do accommodate last-minute requests when availability allows. Contact us as soon as you know your dates to avoid disappointment.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="booking">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Can I cancel or change my booking?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700">Yes. We understand that travel plans change. Cancellations made <strong class="text-dark-green">7+ days before your arrival</strong> are fully refunded. Changes to your itinerary can be made at any time — even during your trip. We are flexible and always happy to adapt.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="booking">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">How do I make a booking?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="mb-3 font-sans leading-relaxed text-gray-700">Three easy ways to start:</p>
                                    <ol class="space-y-2 font-sans text-gray-600">
                                        <li class="flex items-start gap-2"><span class="flex items-center justify-center w-6 h-6 rounded-full bg-lime-green text-white text-xs font-bold flex-shrink-0 mt-0.5">1</span>Fill our <a href="contact.html" class="font-bold text-lime-green hover:underline">contact form</a> with your travel details</li>
                                        <li class="flex items-start gap-2"><span class="flex items-center justify-center w-6 h-6 rounded-full bg-lime-green text-white text-xs font-bold flex-shrink-0 mt-0.5">2</span>Message us on <a href="https://wa.me/94XXXXXXXX" target="_blank" class="font-bold text-lime-green hover:underline">WhatsApp</a> for the fastest response</li>
                                        <li class="flex items-start gap-2"><span class="flex items-center justify-center w-6 h-6 rounded-full bg-lime-green text-white text-xs font-bold flex-shrink-0 mt-0.5">3</span>Email us at <a href="mailto:info@ceylonchronicles.com" class="font-bold text-lime-green hover:underline">info@ceylonchronicles.com</a></li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CATEGORY: ITINERARY ── -->
                <div class="mb-10 faq-category" data-category="itinerary">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-dark-green/15 to-dark-green/5">
                            <i class="text-xl fas fa-map-marked-alt text-dark-green"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-display text-dark-green">Itinerary & Tours</h2>
                            <p class="font-sans text-sm text-gray-500">Custom tours and flexibility</p>
                        </div>
                    </div>
                    <div class="space-y-3">

                        <div class="faq-item" data-category="itinerary">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Can you create a fully customized itinerary for us?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700"><strong class="text-dark-green">Absolutely — this is our specialty.</strong> We do not use pre-made packages. Every itinerary is designed from scratch based on your travel dates, interests, pace, and budget. Share your preferences and we will craft a day-by-day plan that feels made just for you.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="itinerary">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Can we change the plan mid-trip?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700">Yes — this is one of the biggest advantages of private tours. Fell in love with a beach town and want to stay an extra day? Want to skip a site and explore a market instead? <strong class="text-dark-green">Just say the word.</strong> We adapt instantly — no paperwork, no penalties.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="itinerary">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">How many days do you recommend for a Sri Lanka tour?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="mb-3 font-sans leading-relaxed text-gray-700">It depends on what you want to experience:</p>
                                    <ul class="space-y-2 font-sans text-gray-600">
                                        <li class="flex items-start gap-2"><i class="fas fa-circle text-lime-green text-xs mt-1.5 flex-shrink-0"></i><span><strong class="text-dark-green">5–7 days:</strong> Cultural highlights and one region (e.g. Cultural Triangle or South Coast)</span></li>
                                        <li class="flex items-start gap-2"><i class="fas fa-circle text-lime-green text-xs mt-1.5 flex-shrink-0"></i><span><strong class="text-dark-green">10–12 days:</strong> Best all-round experience — culture, hills, wildlife, and beach</span></li>
                                        <li class="flex items-start gap-2"><i class="fas fa-circle text-lime-green text-xs mt-1.5 flex-shrink-0"></i><span><strong class="text-dark-green">14+ days:</strong> Comprehensive island exploration at a relaxed pace</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CATEGORY: HOTELS ── -->
                <div class="mb-10 faq-category" data-category="hotels">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-lime-green/20 to-lime-green/5">
                            <i class="text-xl fas fa-hotel text-lime-green"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-display text-dark-green">Hotels & Stays</h2>
                            <p class="font-sans text-sm text-gray-500">Accommodation freedom</p>
                        </div>
                    </div>
                    <div class="space-y-3">

                        <div class="faq-item" data-category="hotels">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Can I choose my own hotels, or do you force specific ones?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700"><strong class="text-dark-green">You have complete freedom.</strong> We never force or commission hotel bookings. You can book your own accommodation — budget guesthouses, boutique eco-lodges, or five-star resorts — and we will drop you at each one. If you want recommendations, we are happy to suggest options for every budget.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="hotels">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Does the driver need accommodation too?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700"><strong class="text-dark-green">No — this is included in our rate.</strong> Unlike many operators who ask clients to pay for the driver's meals and accommodation separately, our pricing covers everything on our end. You never need to worry about or pay for driver expenses.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CATEGORY: LOGISTICS ── -->
                <div class="mb-10 faq-category" data-category="logistics">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-dark-green/15 to-dark-green/5">
                            <i class="text-xl fas fa-plane text-dark-green"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-display text-dark-green">Airport & Logistics</h2>
                            <p class="font-sans text-sm text-gray-500">Transfers and practical travel</p>
                        </div>
                    </div>
                    <div class="space-y-3">

                        <div class="faq-item" data-category="logistics">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Do you offer airport pickup from Colombo (BIA)?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700">Yes. <strong class="text-dark-green">Airport pickup is included</strong> on your tour's first day. Your driver will be waiting at arrivals with a name board, ready to begin your adventure the moment you land. We monitor your flight and adjust for any delays — at no extra charge.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="logistics">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 border-gray-100 shadow-sm faq-question rounded-2xl hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Can we travel at night or in the early morning?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border border-gray-100 rounded-xl bg-gray-50">
                                    <p class="font-sans leading-relaxed text-gray-700">Yes. We can arrange <strong class="text-dark-green">early morning departures</strong> for iconic sunrise experiences (like climbing Sigiriya or Adam's Peak). Night travel is also possible for special events or late airport transfers. Just let us know your preferred schedule during planning.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CATEGORY: PRACTICAL ── -->
                <div class="mb-4 faq-category" data-category="practical">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 rounded-2xl bg-gradient-to-br from-lime-green/20 to-lime-green/5">
                            <i class="text-xl fas fa-globe-asia text-lime-green"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-display text-dark-green">Sri Lanka Tips</h2>
                            <p class="font-sans text-sm text-gray-500">Visas, seasons and safety</p>
                        </div>
                    </div>
                    <div class="space-y-3">

                        <div class="faq-item" data-category="practical">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">What is the best time of year to visit Sri Lanka?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="mb-3 font-sans leading-relaxed text-gray-700">Sri Lanka has two monsoon seasons affecting different coasts:</p>
                                    <ul class="space-y-2 font-sans text-gray-600">
                                        <li class="flex items-start gap-2"><i class="flex-shrink-0 mt-1 text-sm fas fa-sun text-lime-green"></i><span><strong class="text-dark-green">Dec–March:</strong> Best for South & West coast, Cultural Triangle — peak season</span></li>
                                        <li class="flex items-start gap-2"><i class="flex-shrink-0 mt-1 text-sm fas fa-sun text-lime-green"></i><span><strong class="text-dark-green">May–Sept:</strong> Best for East coast (Trincomalee, Arugam Bay)</span></li>
                                        <li class="flex items-start gap-2"><i class="flex-shrink-0 mt-1 text-sm fas fa-cloud-sun text-lime-green"></i><span><strong class="text-dark-green">Year-round:</strong> Hill Country, Cultural sites, Wildlife safaris</span></li>
                                    </ul>
                                    <p class="mt-3 font-sans text-sm italic text-gray-500">We can advise the best routes for your specific travel dates.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="practical">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Do I need a visa to visit Sri Lanka?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700">Most nationalities require an <strong class="text-dark-green">Electronic Travel Authorization (ETA)</strong> which is obtained online before arrival at <a href="https://www.eta.gov.lk" target="_blank" class="font-bold text-lime-green hover:underline">eta.gov.lk</a>. It takes about 10 minutes, costs approximately $20–35 USD, and is valid for 30 days (extendable). We recommend applying at least a few days before departure.</p>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item" data-category="practical">
                            <button class="flex items-center justify-between w-full gap-4 p-5 text-left transition-all duration-300 bg-white border-2 shadow-sm faq-question rounded-2xl border-lime-green/15 hover:border-lime-green/40 group hover:shadow-md" aria-expanded="false">
                                <span class="pr-4 font-sans text-base font-bold transition-colors text-dark-green group-hover:text-lime-green">Is Sri Lanka safe for tourists?</span>
                                <div class="flex items-center justify-center flex-shrink-0 transition-all w-9 h-9 rounded-xl bg-lime-green/10 group-hover:bg-lime-green/20">
                                    <i class="text-sm transition-transform duration-300 fas fa-plus text-lime-green faq-icon"></i>
                                </div>
                            </button>
                            <div class="hidden px-5 pt-3 pb-5 faq-answer">
                                <div class="p-5 border rounded-xl bg-lime-green/4 border-lime-green/15">
                                    <p class="font-sans leading-relaxed text-gray-700"><strong class="text-dark-green">Yes — Sri Lanka is a very safe destination</strong> for international tourists. The local people are warm, hospitable, and genuinely welcoming. With a private driver you trust, you also avoid the uncertainty of navigating unfamiliar roads independently. We are with you every step of the journey.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ========== STILL HAVE QUESTIONS CTA ========== -->
<section class="relative py-20 overflow-hidden bg-gradient-to-br from-dark-green via-forest-green to-dark-green">
    <div class="absolute inset-0 opacity-10" aria-hidden="true">
        <div class="absolute rounded-full top-10 right-20 w-80 h-80 bg-lime-green blur-3xl animate-float"></div>
        <div class="absolute bg-white rounded-full bottom-10 left-20 w-72 h-72 blur-3xl floating" style="animation-delay:2s;"></div>
    </div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(107,217,56,0.3) 1px, transparent 1px); background-size: 28px 28px;" aria-hidden="true"></div>

    <div class="relative z-10 max-w-3xl px-4 mx-auto text-center sm:px-6 lg:px-8">
        <div class="opacity-0 animate-fade-in-up" data-animate>
            <div class="inline-flex items-center px-5 py-2.5 mb-8 space-x-3 border rounded-full glass-badge border-white/30">
                <i class="text-sm fas fa-comments text-lime-green animate-pulse"></i>
                <span class="font-sans text-sm font-semibold tracking-wider uppercase text-white/90">Still Have Questions?</span>
            </div>
            <h2 class="mb-5 text-4xl font-bold leading-tight text-white lg:text-5xl font-display">
                Didn't Find Your <span class="text-lime-green">Answer?</span>
            </h2>
            <p class="max-w-xl mx-auto mb-10 font-sans text-xl leading-relaxed text-white/85">
                No question is too small. We reply to every message personally — usually within a few hours.
            </p>
            <div class="flex flex-col justify-center gap-4 sm:flex-row">
                <a href="https://wa.me/94XXXXXXXX?text=Hi%20Ceylon%20Chronicles!%20I%20have%20a%20question%20about%20your%20tours." target="_blank" class="relative inline-flex items-center justify-center gap-3 px-8 py-4 overflow-hidden text-lg font-bold text-white transition-all duration-300 bg-green-500 rounded-full hover:bg-green-600 hover:scale-105 hover:shadow-xl hover:shadow-green-500/30 group">
                    <i class="text-2xl transition-transform fab fa-whatsapp group-hover:scale-125"></i>
                    <span>Ask on WhatsApp</span>
                    <i class="transition-transform fas fa-arrow-right group-hover:translate-x-1"></i>
                </a>
                <a href="contact.html" class="inline-flex items-center justify-center gap-3 px-8 py-4 font-sans text-lg font-bold text-white transition-all duration-300 border-2 rounded-full border-white/70 hover:bg-white hover:text-dark-green hover:scale-105 glass-button">
                    <i class="fas fa-paper-plane"></i> Send a Message
                </a>
            </div>
            <!-- Trust note -->
            <p class="mt-8 font-sans text-sm text-white/60">
                <i class="mr-2 fas fa-lock text-lime-green"></i>Your message is private. We never share your details.
            </p>
        </div>
    </div>
</section>

@endsection