@extends('layouts.admin')

@section('title', 'Edit Hero Section')

@section('content')
<div style="max-width:860px;margin:0 auto;">

    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--color-text);">Hero Section</h1>
            <p style="font-size:0.8125rem;color:var(--color-text-muted);margin-top:0.25rem;">Manage the homepage hero content and media</p>
        </div>
        <a href="{{ route('home') }}" target="_blank"
            class="btn btn-secondary btn-sm"
            style="display:inline-flex;align-items:center;gap:0.5rem;">
            <i class="fas fa-external-link-alt"></i> Preview Site
        </a>
    </div>

    {{-- Success --}}
    @if(session('success'))
        <div style="display:flex;align-items:center;gap:0.75rem;padding:1rem 1.25rem;margin-bottom:1.25rem;color:var(--color-success);background:var(--color-success-light);border:1px solid var(--color-success);border-radius:var(--radius-lg);">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.sections.hero.update') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:1rem;">
        @csrf
        @method('PUT')

        {{-- TEXT CONTENT --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-heading" style="color:var(--color-primary);margin-right:0.5rem;"></i> Text Content
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">

                {{-- Badge --}}
                <div>
                    <label class="form-label">Badge Text</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $hero->badge_text) }}" class="form-input @error('badge_text') error @enderror">
                    @error('badge_text')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>

                {{-- Heading --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label class="form-label">Heading Line 1</label>
                        <input type="text" name="heading_line1" value="{{ old('heading_line1', $hero->heading_line1) }}" class="form-input">
                        @error('heading_line1')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Heading Line 2 <span style="color:var(--color-primary);font-weight:400;">(Green highlight)</span></label>
                        <input type="text" name="heading_line2" value="{{ old('heading_line2', $hero->heading_line2) }}" class="form-input">
                        @error('heading_line2')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Subtitle --}}
                <div>
                    <label class="form-label">Subtitle</label>
                    <textarea name="subtitle" rows="2" class="form-input" style="resize:none;">{{ old('subtitle', $hero->subtitle) }}</textarea>
                    @error('subtitle')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>

                {{-- Description --}}
                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-input" style="resize:none;">{{ old('description', $hero->description) }}</textarea>
                    @error('description')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>

            </div>
        </div>

        {{-- TRUST BADGES --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-check-circle" style="color:var(--color-success);margin-right:0.5rem;"></i> Trust Badges
                </span>
            </div>
            <div style="padding:1.25rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
                <div>
                    <label class="form-label">Badge 1</label>
                    <input type="text" name="trust_badge_1" value="{{ old('trust_badge_1', $hero->trust_badge_1) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Badge 2</label>
                    <input type="text" name="trust_badge_2" value="{{ old('trust_badge_2', $hero->trust_badge_2) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Badge 3</label>
                    <input type="text" name="trust_badge_3" value="{{ old('trust_badge_3', $hero->trust_badge_3) }}" class="form-input">
                </div>
            </div>
        </div>

        {{-- CTA BUTTONS --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-mouse-pointer" style="color:var(--color-info);margin-right:0.5rem;"></i> CTA Buttons
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label class="form-label">Primary Button Text</label>
                        <input type="text" name="btn_primary_text" value="{{ old('btn_primary_text', $hero->btn_primary_text) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">WhatsApp Button Text</label>
                        <input type="text" name="btn_whatsapp_text" value="{{ old('btn_whatsapp_text', $hero->btn_whatsapp_text) }}" class="form-input">
                    </div>
                </div>
                <div>
                    <label class="form-label">
                        WhatsApp Number
                        <span style="font-weight:400;color:var(--color-text-muted);">(country code + number, e.g. 94771234567)</span>
                    </label>
                    <input type="text" name="btn_whatsapp_number" value="{{ old('btn_whatsapp_number', $hero->btn_whatsapp_number) }}" class="form-input">
                </div>
            </div>
        </div>

        {{-- STATS --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-chart-bar" style="color:var(--color-warning);margin-right:0.5rem;"></i> Stats
                </span>
            </div>
            <div style="padding:1.25rem;display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;">
                <div>
                    <label class="form-label">Rating</label>
                    <input type="text" name="stat_rating" value="{{ old('stat_rating', $hero->stat_rating) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Happy Travelers</label>
                    <input type="text" name="stat_travelers" value="{{ old('stat_travelers', $hero->stat_travelers) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Years Experience</label>
                    <input type="text" name="stat_years" value="{{ old('stat_years', $hero->stat_years) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Destinations</label>
                    <input type="text" name="stat_destinations" value="{{ old('stat_destinations', $hero->stat_destinations) }}" class="form-input">
                </div>
            </div>
        </div>

 {{-- MEDIA --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fas fa-photo-video" style="color:var(--color-danger);margin-right:0.5rem;"></i> Media Files
        </span>
    </div>
    <div style="padding:1.25rem;display:grid;grid-template-columns:1fr 2fr;gap:1.25rem;align-items:start;">

        {{-- BG Image — upload OK (small file) --}}
        <div>
            <label class="form-label">Background Image</label>
            @if($hero->bg_image)
                <img src="{{ asset('storage/' . $hero->bg_image) }}" alt="Current BG"
                    style="width:100%;height:80px;object-fit:cover;border-radius:var(--radius-md);margin-bottom:0.5rem;border:1px solid var(--color-border);">
            @endif
            <input type="file" name="bg_image" accept="image/*" class="form-input" style="padding:0.375rem;">
            <p style="font-size:0.7rem;color:var(--color-text-muted);margin-top:0.25rem;">JPG, PNG, WebP — max 5MB</p>
        </div>

        {{-- Video — info only --}}
        <div style="background:var(--color-surface-offset);border-radius:var(--radius-lg);padding:1rem;border:1px solid var(--color-border);">
                    <p style="font-size:0.8125rem;font-weight:600;color:var(--color-text);margin-bottom:0.75rem;display:flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-info-circle" style="color:var(--color-info);"></i>
                Video Files — Manual Upload Required
            </p>
            <p style="font-size:0.8125rem;color:var(--color-text-muted);margin-bottom:0.75rem;line-height:1.6;">
                Large video files (500MB+) should not be uploaded via the browser admin panel. Timeout errors may occur.
            </p>
            <p style="font-size:0.8125rem;color:var(--color-text-muted);margin-bottom:0.5rem;font-weight:500;">
                To replace a video:
            </p>
            <ol style="font-size:0.8125rem;color:var(--color-text-muted);padding-left:1.25rem;line-height:1.8;">
                <li>Open cPanel → File Manager or an FTP client</li>
                <li>Navigate to the <code style="background:var(--color-surface-dynamic);padding:0.1rem 0.4rem;border-radius:4px;font-size:0.75rem;">public/video/</code> folder</li>
                <li>Upload the new file (keep the same filename)</li>
            </ol>
            <div style="margin-top:0.75rem;padding:0.625rem 0.875rem;background:var(--color-surface-dynamic);border-radius:var(--radius-md);font-size:0.75rem;color:var(--color-text-muted);">
                <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.25rem;">
                    <i class="fas fa-file-video" style="color:var(--color-success);"></i>
                    @if($hero->video_mp4)
                        <span style="color:var(--color-success);">MP4: {{ basename($hero->video_mp4) }}</span>
                    @else
                        <span>MP4: <code>public/video/ceylone_signature.mp4</code></span>
                    @endif
                </div>
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <i class="fas fa-file-video" style="color:var(--color-success);"></i>
                    @if($hero->video_webm)
                        <span style="color:var(--color-success);">WebM: {{ basename($hero->video_webm) }}</span>
                    @else
                        <span>WebM: <code>public/video/ceylone_signature.webm</code></span>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

        {{-- Submit --}}
        <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.75rem;padding-bottom:1.5rem;">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>

    </form>
</div>
@endsection