<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChooseUsSection;
use Illuminate\Http\Request;

class WhyChooseUsSectionController extends Controller
{
    public function edit()
    {
        $why = WhyChooseUsSection::firstOrCreate(['id' => 1], [
            'badge_text'        => 'Why Choose Us',
            'heading_line1'     => 'Why Choose Our',
            'heading_highlight' => 'Private Sri Lanka Tours?',
            'subheading'        => 'Designed for international travelers.',
            'card_1_icon' => 'fas fa-dollar-sign', 'card_1_title' => '', 'card_1_description' => '',
            'card_2_icon' => 'fas fa-route',       'card_2_title' => '', 'card_2_description' => '',
            'card_3_icon' => 'fas fa-hotel',       'card_3_title' => '', 'card_3_description' => '',
            'card_4_icon' => 'fas fa-plane-arrival','card_4_title' => '', 'card_4_description' => '',
            'card_5_icon' => 'fas fa-globe-asia',  'card_5_title' => '', 'card_5_description' => '',
            'card_6_icon' => 'fas fa-headset',     'card_6_title' => '', 'card_6_description' => '',
        ]);

        return view('admin.sections.why-choose-us', compact('why'));
    }

    public function update(Request $request)
    {
        $rules = [
            'badge_text'        => 'required|string|max:100',
            'heading_line1'     => 'required|string|max:255',
            'heading_highlight' => 'required|string|max:255',
            'subheading'        => 'required|string|max:500',
        ];

        foreach (range(1, 6) as $n) {
            $rules["card_{$n}_icon"]        = 'required|string|max:100';
            $rules["card_{$n}_title"]       = 'required|string|max:255';
            $rules["card_{$n}_description"] = 'required|string|max:1000';
        }

        $request->validate($rules);

        WhyChooseUsSection::first()->update($request->except(['_token', '_method']));

        return redirect()->route('admin.sections.why-choose-us')
            ->with('success', 'Why Choose Us section updated successfully!');
    }
}