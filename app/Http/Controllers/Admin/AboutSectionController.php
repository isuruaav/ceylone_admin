<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AboutSectionController extends Controller
{
    public function edit()
    {
        $about = AboutSection::firstOrCreate(['id' => 1], [
            'section_label' => 'Who We Are',
            'heading_line1' => 'We Are a Sri Lanka-Based',
            'heading_line2' => 'Private Travel Service',
            'paragraph_1'   => '',
            'paragraph_2'   => '',
        ]);

        return view('admin.sections.about', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'section_label'         => 'required|string|max:100',
            'heading_line1'         => 'required|string|max:255',
            'heading_line2'         => 'required|string|max:255',
            'paragraph_1'           => 'required|string',
            'paragraph_2'           => 'required|string',
            'paragraph_2_highlight' => 'required|string|max:100',
            'pillar1_icon'          => 'required|string|max:100',
            'pillar1_title'         => 'required|string|max:100',
            'pillar1_text'          => 'required|string',
            'pillar2_icon'          => 'required|string|max:100',
            'pillar2_title'         => 'required|string|max:100',
            'pillar2_text'          => 'required|string',
            'pillar3_icon'          => 'required|string|max:100',
            'pillar3_title'         => 'required|string|max:100',
            'pillar3_text'          => 'required|string',
        ]);

        AboutSection::first()->update($request->except(['_token', '_method']));

        return redirect()->route('admin.sections.about')
            ->with('success', 'About section updated successfully!');
    }
}
