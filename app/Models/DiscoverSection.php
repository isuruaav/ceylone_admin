<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscoverSection extends Model
{
    protected $fillable = [
        'badge_text', 'heading_line1', 'heading_highlight',
        'paragraph', 'bullet_1', 'bullet_2', 'bullet_3',
        'quote_text', 'quote_highlight',
        'cta_text', 'cta_url',
        'image_1', 'image_1_alt',
        'image_2', 'image_2_alt',
        'image_3', 'image_3_alt',
        'image_4', 'image_4_alt',
    ];
}
