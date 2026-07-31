<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscoverSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DiscoverSectionController extends Controller
{
    public function edit()
    {
        $discover = DiscoverSection::firstOrCreate(['id' => 1], [
            'badge_text'        => 'Discover Sri Lanka',
            'heading_line1'     => 'Discover the Magic of',
            'heading_highlight' => 'Sri Lanka',
            'paragraph'         => '',
            'bullet_1'          => '', 'bullet_2' => '', 'bullet_3' => '',
            'quote_text'        => '', 'quote_highlight' => '',
            'cta_text'          => 'Discover Our Story',
            'cta_url'           => 'about',
        ]);

        return view('admin.sections.discover', compact('discover'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'badge_text'        => 'required|string|max:100',
            'heading_line1'     => 'required|string|max:255',
            'heading_highlight' => 'required|string|max:100',
            'paragraph'         => 'required|string',
            'bullet_1'          => 'required|string|max:255',
            'bullet_2'          => 'required|string|max:255',
            'bullet_3'          => 'required|string|max:255',
            'quote_text'        => 'required|string',
            'quote_highlight'   => 'required|string',
            'cta_text'          => 'required|string|max:100',
            'cta_url'           => 'required|string|max:255',
            'image_1'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'image_1_alt'       => 'required|string|max:255',
            'image_2'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'image_2_alt'       => 'required|string|max:255',
            'image_3'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'image_3_alt'       => 'required|string|max:255',
            'image_4'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'image_4_alt'       => 'required|string|max:255',
        ]);

        $discover = DiscoverSection::first();
        $data = $request->except([
            '_token', '_method',
            'image_1', 'image_2', 'image_3', 'image_4'
        ]);

        foreach ([1, 2, 3, 4] as $i) {
            if ($request->hasFile("image_{$i}")) {
                if ($discover->{"image_{$i}"}) {
                    Storage::disk('public')->delete($discover->{"image_{$i}"});
                }
                $data["image_{$i}"] = $request->file("image_{$i}")
                    ->store('sections/discover', 'public');
            }
        }

        $discover->update($data);

        return redirect()->route('admin.sections.discover')
            ->with('success', 'Discover section updated successfully!');
    }
}