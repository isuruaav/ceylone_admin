<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyChooseUsSection extends Model
{
    protected $fillable = [
        'badge_text', 'heading_line1', 'heading_highlight', 'subheading',
        'card_1_icon', 'card_1_title', 'card_1_description',
        'card_2_icon', 'card_2_title', 'card_2_description',
        'card_3_icon', 'card_3_title', 'card_3_description',
        'card_4_icon', 'card_4_title', 'card_4_description',
        'card_5_icon', 'card_5_title', 'card_5_description',
        'card_6_icon', 'card_6_title', 'card_6_description',
    ];
}