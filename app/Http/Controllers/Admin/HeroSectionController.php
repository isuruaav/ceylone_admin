<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSectionController extends Controller
{
    public function edit()
    {
        $hero = HeroSection::firstOrCreate([], [
            'badge_text'    => 'Private & Tailor-Made Sri Lanka Tours',
            'heading_line1' => 'Discover Sri Lanka in',
            'heading_line2' => 'Comfort and Style',
        ]);

        return view('admin.sections.hero', compact('hero'));
    }


    public function update(Request $request)
    {
        $request->validate([
            'badge_text'          => 'required|string|max:255',
            'heading_line1'       => 'required|string|max:255',
            'heading_line2'       => 'required|string|max:255',
            'subtitle'            => 'required|string',
            'description'         => 'required|string',
            'trust_badge_1'       => 'required|string|max:100',
            'trust_badge_2'       => 'required|string|max:100',
            'trust_badge_3'       => 'required|string|max:100',
            'btn_primary_text'    => 'required|string|max:100',
            'btn_whatsapp_number' => 'required|string|max:20',
            'btn_whatsapp_text'   => 'required|string|max:100',
            'stat_rating'         => 'required|string|max:20',
            'stat_travelers'      => 'required|string|max:20',
            'stat_years'          => 'required|string|max:20',
            'stat_destinations'   => 'required|string|max:20',
            'bg_image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            // ✅ video validation නෑ
        ]);

        $hero = HeroSection::first();
        $data = $request->except(['bg_image', '_token', '_method', 'video_mp4', 'video_webm']);

        // BG Image only — small file, upload OK
        if ($request->hasFile('bg_image')) {
            if ($hero->bg_image) Storage::disk('public')->delete($hero->bg_image);
            $data['bg_image'] = $request->file('bg_image')->store('web/images', 'public');
        }

        // ✅ video fields touch නොකෙරෙනවා

        $hero->update($data);

        return redirect()->route('admin.sections.hero')
            ->with('success', 'Hero section updated successfully!');
    }
}
