<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DiscoverSection;

class DiscoverSectionSeeder extends Seeder
{
    public function run(): void
    {
        DiscoverSection::create([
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
            'image_1'           => null,
            'image_1_alt'       => 'Sigiriya Rock Fortress, Sri Lanka',
            'image_2'           => null,
            'image_2_alt'       => 'Pristine beach in Sri Lanka',
            'image_3'           => null,
            'image_3_alt'       => 'Elephant at Yala National Park',
            'image_4'           => null,
            'image_4_alt'       => 'Tea plantations in Sri Lanka hill country',
        ]);
    }
}