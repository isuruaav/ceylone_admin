<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $fillable = [
        'section_label',
        'heading_line1',
        'heading_line2',
        'paragraph_1',
        'paragraph_2',
        'paragraph_2_highlight',
        'pillar1_icon', 'pillar1_title', 'pillar1_text',
        'pillar2_icon', 'pillar2_title', 'pillar2_text',
        'pillar3_icon', 'pillar3_title', 'pillar3_text',
    ];
}
