<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhyChooseUsSection;

class WhyChooseUsSectionSeeder extends Seeder
{
    public function run(): void
    {
        WhyChooseUsSection::create([
            'badge_text'        => 'Why Choose Us',
            'heading_line1'     => 'Why Choose Our',
            'heading_highlight' => 'Private Sri Lanka Tours?',
            'subheading'        => 'Designed for international travelers — clear communication, flexible planning, reliable service.',

            'card_1_icon'        => 'fas fa-dollar-sign',
            'card_1_title'       => 'Transparent $85 Per Day Pricing',
            'card_1_description' => 'Choose a full-day rate or travel flexibly at just $1 per kilometer. Your daily rate includes a private air-conditioned vehicle and professional driver. No hidden driver accommodation costs. No surprise meal charges.',

            'card_2_icon'        => 'fas fa-route',
            'card_2_title'       => 'Personalized Itineraries',
            'card_2_description' => 'We design custom travel routes based on your preferences — culture, wildlife, beaches, adventure, or relaxation. Every journey is uniquely yours.',

            'card_3_icon'        => 'fas fa-hotel',
            'card_3_title'       => 'Total Hotel Freedom',
            'card_3_description' => 'Unlike standard tour packages, you choose your own hotels — luxury resorts, boutique villas, or budget stays. No forced bookings ever.',

            'card_4_icon'        => 'fas fa-plane-arrival',
            'card_4_title'       => 'Airport Pickup Included',
            'card_4_description' => 'Convenient pickup from Bandaranaike International Airport and a seamless, stress-free start to your Sri Lanka journey.',

            'card_5_icon'        => 'fas fa-globe-asia',
            'card_5_title'       => 'Designed for International Travelers',
            'card_5_description' => 'Clear communication in English. Flexible planning. Reliable service crafted specifically for visitors from around the world.',

            'card_6_icon'        => 'fas fa-headset',
            'card_6_title'       => '24/7 Support',
            'card_6_description' => 'Round-the-clock assistance ensures complete peace of mind throughout every moment of your Sri Lanka adventure.',
        ]);
    }
}