<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutSection;

class AboutSectionSeeder extends Seeder
{
    public function run(): void
    {
        AboutSection::create([
            'section_label'         => 'Who We Are',
            'heading_line1'         => 'We Are a Sri Lanka-Based',
            'heading_line2'         => 'Private Travel Service',
            'paragraph_1'           => "Specialising in curated tours, luxury transfers, and personalised travel experiences across the island's most iconic and hidden destinations.",
            'paragraph_2'           => 'Our mission is to transform your visit into a — where every destination, route, and moment is thoughtfully designed around you.',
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
        ]);
    }
}