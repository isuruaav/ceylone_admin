<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'badge_text',
        'heading_line1',
        'heading_line2',
        'subtitle',
        'description',
        'trust_badge_1',
        'trust_badge_2',
        'trust_badge_3',
        'btn_primary_text',
        'btn_whatsapp_number',
        'btn_whatsapp_text',
        'stat_rating',
        'stat_travelers',
        'stat_years',
        'stat_destinations',
        'video_mp4',
        'video_webm',
        'bg_image',
    ];
}