<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HeroSection;
use App\Models\AboutSection;
use App\Models\DiscoverSection;
use App\Models\WhyChooseUsSection;

class PageController extends Controller
{
    // ============================
    // HOME
    // ============================
    public function home()
    {
        $seo = [
            'title'       => 'Ceylon Chronicles Tours – Private Luxury Tours in Sri Lanka from $85/day',
            'description' => 'Explore Sri Lanka with a private chauffeur from just $85 per day or $1/km. No hidden fees, no forced hotel bookings. Cultural tours, wildlife safaris, beach trips & more.',
            'keywords'    => 'Sri Lanka private tours, Sri Lanka driver tours, luxury tours Sri Lanka, Ceylon Chronicles, Sri Lanka travel, Sigiriya tours, Yala safari, affordable Sri Lanka tours',
            'url'         => route('home'),
            'image'       => asset('images/og-home.jpg'),
        ];

        // ✅ HeroSection — once only
        $hero = HeroSection::firstOrCreate(
            ['id' => 1],
            [
                'badge_text'          => 'Private & Tailor-Made Sri Lanka Tours',
                'heading_line1'       => 'Discover Sri Lanka in',
                'heading_line2'       => 'Comfort and Style',
                'subtitle'            => "Private, tailor-made journeys across Sri Lanka's most breathtaking landscapes — designed exclusively for discerning travelers.",
                'description'         => 'From golden beaches to misty highlands and ancient heritage cities, we craft seamless travel experiences with comfort, safety, and authenticity at the heart of every journey.',
                'trust_badge_1'       => 'No hidden fees',
                'trust_badge_2'       => 'No forced bookings',
                'trust_badge_3'       => 'No surprise charges',
                'btn_primary_text'    => 'Plan Your Private Journey',
                'btn_whatsapp_number' => '94XXXXXXXXX',
                'btn_whatsapp_text'   => 'Speak with Our Consultant',
                'stat_rating'         => '4.9/5',
                'stat_travelers'      => '10,000+',
                'stat_years'          => '15+',
                'stat_destinations'   => '50+',
                'video_mp4'           => null,
                'video_webm'          => null,
                'bg_image'            => null,
            ]
        );

        // ✅ AboutSection
        $about = AboutSection::firstOrCreate(
            ['id' => 1],
            [
                'section_label'         => 'Who We Are',
                'heading_line1'         => 'We Are a Sri Lanka-Based',
                'heading_line2'         => 'Private Travel Service',
                'paragraph_1'           => "Specialising in curated tours, luxury transfers, and personalised travel experiences across the island's most iconic and hidden destinations.",
                'paragraph_2'           => 'Our mission is to transform your visit into a meaningful journey — where every destination, route, and moment is thoughtfully designed around you.',
                'paragraph_2_highlight' => 'meaningful journey',
                'pillar1_icon'          => 'fas fa-umbrella-beach',
                'pillar1_title'         => 'Golden Beaches',
                'pillar1_text'          => 'Pristine coastlines from the south to the east coast of Sri Lanka.',
                'pillar2_icon'          => 'fas fa-cloud-sun',
                'pillar2_title'         => 'Misty Highlands',
                'pillar2_text'          => 'Lush tea country, cascading waterfalls, and cool mountain air.',
                'pillar3_icon'          => 'fas fa-landmark',
                'pillar3_title'         => 'Ancient Heritage',
                'pillar3_text'          => 'UNESCO-listed cities and temples steeped in history and culture.',
            ]
        );

       $discover = DiscoverSection::firstOrCreate(['id' => 1], [
    'badge_text'        => 'Discover Sri Lanka',
    'heading_line1'     => 'Discover the Magic of',
    'heading_highlight' => 'Sri Lanka',
    'paragraph'         => 'From the ancient rock fortress of <strong class="font-semibold text-dark-green">Sigiriya</strong> to the mist-covered hills of <strong class="font-semibold text-dark-green">Ella</strong>, Sri Lanka is a land of extraordinary contrasts.',
    'bullet_1'          => 'Stand before sacred temples in <strong>Kandy</strong>',
    'bullet_2'          => 'Spot wild elephants on safari in <strong>Yala</strong>',
    'bullet_3'          => 'Relax on golden southern beaches at sunset',
    'quote_text'        => "Within a few hours' drive, landscapes transform from tropical coastline to cool mountain air. This is not just a destination. It is a journey through culture, nature, and soul.",
    'quote_highlight'   => 'This is not just a destination. It is a journey through culture, nature, and soul.',
    'cta_text'          => 'Discover Our Story',
    'cta_url'           => 'about',
]);

$why = WhyChooseUsSection::firstOrCreate(['id' => 1], [
    'badge_text'        => 'Why Choose Us',
    'heading_line1'     => 'Why Choose Our',
    'heading_highlight' => 'Private Sri Lanka Tours?',
    'subheading'        => 'Designed for international travelers — clear communication, flexible planning, reliable service.',
    'card_1_icon' => 'fas fa-dollar-sign', 'card_1_title' => 'Transparent $85 Per Day Pricing',   'card_1_description' => 'Choose a full-day rate or travel flexibly at just $1 per kilometer.',
    'card_2_icon' => 'fas fa-route',       'card_2_title' => 'Personalized Itineraries',           'card_2_description' => 'We design custom travel routes based on your preferences.',
    'card_3_icon' => 'fas fa-hotel',       'card_3_title' => 'Total Hotel Freedom',                'card_3_description' => 'You choose your own hotels — no forced bookings ever.',
    'card_4_icon' => 'fas fa-plane-arrival','card_4_title' => 'Airport Pickup Included',           'card_4_description' => 'Convenient pickup from Bandaranaike International Airport.',
    'card_5_icon' => 'fas fa-globe-asia',  'card_5_title' => 'Designed for International Travelers','card_5_description' => 'Clear communication in English. Flexible planning.',
    'card_6_icon' => 'fas fa-headset',     'card_6_title' => '24/7 Support',                       'card_6_description' => 'Round-the-clock assistance throughout your Sri Lanka adventure.',
]);

return view('pages.home', compact('seo', 'hero', 'about', 'discover', 'why'));
    }

    // ============================
    // ABOUT
    // ============================
    public function about()
    {
        $seo = [
            'title'       => 'About Us – Ceylon Chronicles Tours | 15+ Years Sri Lanka Tour Experts',
            'description' => 'Meet the team behind Ceylon Chronicles Tours. Over 15 years of experience providing private, personalized Sri Lanka tours for international travelers.',
            'keywords'    => 'about Ceylon Chronicles Tours, Sri Lanka tour operator, experienced Sri Lanka guides, private tour company Sri Lanka',
            'url'         => route('about'),
            'image'       => asset('images/og-about.jpg'),
        ];

        return view('pages.about', compact('seo'));
    }

    // ============================
    // SERVICES
    // ============================
    public function services()
    {
        $seo = [
            'title'       => 'Services – Ceylon Chronicles Tours | Sri Lanka Tour Packages & Safaris',
            'description' => 'Discover our Sri Lanka tour services — cultural heritage tours, wildlife safaris, hill country trips, beach holidays, honeymoon packages and family tours.',
            'keywords'    => 'Sri Lanka tour services, cultural tours, wildlife safari Sri Lanka, hill country tours, beach tours Sri Lanka, honeymoon Sri Lanka',
            'url'         => route('services'),
            'image'       => asset('images/og-services.jpg'),
        ];

        $tours = [
            [
                'title'       => 'Cultural Heritage Tours',
                'icon'        => 'fa-landmark',
                'description' => 'Explore UNESCO World Heritage Sites including Sigiriya, Dambulla Cave Temple, and the ancient city of Polonnaruwa.',
                'badge'       => 'UNESCO Site',
                'image'       => 'images/dabulla.jpg',
                'duration'    => '1–14 Days',
            ],
            [
                'title'       => 'Wildlife Safari',
                'icon'        => 'fa-paw',
                'description' => 'Witness majestic elephants and elusive leopards in their natural habitat at Yala and Udawalawa National Parks.',
                'badge'       => 'Popular',
                'image'       => 'images/yala.jpg',
                'duration'    => '1–3 Days',
            ],
            [
                'title'       => 'Hill Country Scenic Tours',
                'icon'        => 'fa-mountain',
                'description' => 'Discover misty mountains, lush tea plantations, and breathtaking waterfalls in the cool central highlands of Ella and Nuwara Eliya.',
                'badge'       => 'Scenic',
                'image'       => 'images/culture.jpg',
                'duration'    => '2–5 Days',
            ],
            [
                'title'       => 'Beach & Relaxation',
                'icon'        => 'fa-umbrella-beach',
                'description' => 'Relax on pristine golden sands and crystal-clear turquoise waters of the Indian Ocean coastline.',
                'badge'       => 'Relaxation',
                'image'       => 'images/beach.jpg',
                'duration'    => '1–7 Days',
            ],
            [
                'title'       => 'Honeymoon Tours',
                'icon'        => 'fa-heart',
                'description' => 'Romantic getaways with private luxury vehicles, sunset dinners, and handpicked boutique hotels just for two.',
                'badge'       => 'Romantic',
                'image'       => 'images/honeymoon.jpg',
                'duration'    => '7–14 Days',
            ],
            [
                'title'       => 'Family Packages',
                'icon'        => 'fa-users',
                'description' => 'Safe, comfortable, and fun family tours designed for all ages with child-friendly itineraries and spacious vehicles.',
                'badge'       => 'Family',
                'image'       => 'images/family.jpg',
                'duration'    => '5–14 Days',
            ],
        ];

        return view('pages.services', compact('seo', 'tours'));
    }

    // ============================
    // LUXURY
    // ============================
    public function luxury()
    {
        $seo = [
            'title'       => 'Luxury Experience – Ceylon Chronicles Tours | Premium Sri Lanka Travel',
            'description' => 'Experience Sri Lanka in ultimate luxury. Private air-conditioned vehicles, expert chauffeurs, bespoke itineraries and 5-star experiences from $85/day.',
            'keywords'    => 'luxury Sri Lanka tours, premium travel Sri Lanka, private chauffeur Sri Lanka, VIP tours Sri Lanka',
            'url'         => route('luxury'),
            'image'       => asset('images/og-luxury.jpg'),
        ];

        $features = [
            [
                'icon'        => 'fa-car',
                'title'       => 'Private A/C Vehicles',
                'description' => 'Travel in comfort with modern, air-conditioned private vehicles — Toyota KDH, Land Cruiser, or luxury sedan based on your group size.',
            ],
            [
                'icon'        => 'fa-user-tie',
                'title'       => 'Expert Chauffeurs',
                'description' => 'Professional English-speaking drivers with 10+ years of experience and deep local knowledge of every corner of Sri Lanka.',
            ],
            [
                'icon'        => 'fa-route',
                'title'       => 'Bespoke Itineraries',
                'description' => 'Every journey is uniquely crafted around your preferences — culture, wildlife, beaches, adventure, or pure relaxation.',
            ],
            [
                'icon'        => 'fa-hotel',
                'title'       => 'Total Hotel Freedom',
                'description' => 'You choose your own hotels — luxury resorts, boutique villas, or budget stays. Zero forced bookings, ever.',
            ],
            [
                'icon'        => 'fa-plane-arrival',
                'title'       => 'Airport Transfers',
                'description' => 'Seamless arrival and departure transfers from Bandaranaike International Airport with meet & greet service.',
            ],
            [
                'icon'        => 'fa-headset',
                'title'       => '24/7 Support',
                'description' => 'Round-the-clock WhatsApp and phone support throughout your entire Sri Lanka journey.',
            ],
        ];

        return view('pages.luxury', compact('seo', 'features'));
    }

    // ============================
    // FAQ
    // ============================
    public function faq()
    {
        $seo = [
            'title'       => 'FAQ – Ceylon Chronicles Tours | Frequently Asked Questions',
            'description' => 'Get answers to your questions about our Sri Lanka private tours — pricing, itineraries, airport pickups, what\'s included and more.',
            'keywords'    => 'Sri Lanka tours FAQ, Ceylon Chronicles questions, tour pricing Sri Lanka, what is included Sri Lanka tour',
            'url'         => route('faq'),
            'image'       => asset('images/og-faq.jpg'),
        ];

        $faqs = [
            [
                'question' => 'How much does a private Sri Lanka tour cost?',
                'answer'   => 'Our tours start from just $85 per day for a full-day private tour with a professional chauffeur-driven vehicle. Alternatively, you can travel at $1 per kilometer. There are no hidden fees, no forced hotel bookings, and no surprise charges.',
            ],
            [
                'question' => 'What is included in the daily rate?',
                'answer'   => 'The daily rate includes a private air-conditioned vehicle, professional English-speaking driver, fuel costs, and driver expenses. Entry fees, meals, hotel bookings, and personal expenses are not included unless specified.',
            ],
            [
                'question' => 'Do you offer airport pickup?',
                'answer'   => 'Yes! We provide convenient pickup and drop-off from Bandaranaike International Airport (CMB) in Colombo with a meet & greet service.',
            ],
            [
                'question' => 'Can I customize my own itinerary?',
                'answer'   => 'Absolutely. We specialize in personalized, custom itineraries built around your interests — whether it\'s cultural heritage, wildlife safaris, beach relaxation, or adventure tours.',
            ],
            [
                'question' => 'Do I need to book hotels through you?',
                'answer'   => 'No. Unlike many tour operators, we never force hotel bookings. You have complete freedom to choose your own accommodations — luxury resorts, boutique guesthouses, or budget hotels.',
            ],
            [
                'question' => 'How do I book a tour?',
                'answer'   => 'Simply contact us via WhatsApp, email, or our contact form. We\'ll discuss your travel dates, preferences, and group size, then create a custom itinerary and quote for you — completely free.',
            ],
            [
                'question' => 'What type of vehicles do you use?',
                'answer'   => 'We use modern, air-conditioned vehicles suited to your group size — Toyota KDH vans for larger groups, sedans and SUVs for couples or small families, and 4WD vehicles for off-road safari tours.',
            ],
            [
                'question' => 'Is Sri Lanka safe for tourists?',
                'answer'   => 'Yes, Sri Lanka is a safe and welcoming destination for international travelers. Our drivers are licensed, insured, and experienced with international guests, ensuring your safety throughout the journey.',
            ],
        ];

        return view('pages.faq', compact('seo', 'faqs'));
    }

    // ============================
    // CONTACT
    // ============================
    public function contact()
    {
        $seo = [
            'title'       => 'Contact Us – Ceylon Chronicles Tours | Book Your Sri Lanka Tour',
            'description' => 'Ready to explore Sri Lanka? Contact Ceylon Chronicles Tours to book your private luxury tour. WhatsApp, email or fill out our form for a free quote.',
            'keywords'    => 'contact Ceylon Chronicles Tours, book Sri Lanka tour, Sri Lanka tour enquiry, WhatsApp Sri Lanka tour',
            'url'         => route('contact'),
            'image'       => asset('images/og-contact.jpg'),
        ];

        return view('pages.contact', compact('seo'));
    }

    // ============================
    // CONTACT FORM — POST
    // ============================
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:2000',
            'arrival' => 'nullable|date',
            'days'    => 'nullable|integer|min:1|max:365',
            'guests'  => 'nullable|integer|min:1|max:50',
        ]);

        // Mail::to('info@ceylonchroniclestours.com')->send(new ContactMail($validated));

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! We will contact you within 24 hours.');
    }
}