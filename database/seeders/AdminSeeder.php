<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSection;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        HeroSection::create([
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
            'video_mp4'           => 'video/ceylone_signature.mp4',
            'video_webm'          => 'video/ceylone_signature.webm',
            'bg_image'            => 'web/images/hero-bg.jpg',
        ]);
    }
}