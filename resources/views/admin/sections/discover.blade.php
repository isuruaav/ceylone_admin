@extends('layouts.admin')
@section('title', 'Edit Discover Section')
@section('content')
<div style="max-width:860px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--color-text);">Discover Section</h1>
            <p style="font-size:0.8125rem;color:var(--color-text-muted);margin-top:0.25rem;">Manage the homepage discover/about section</p>
        </div>
        <a href="{{ route('home') }}#about" target="_blank" class="btn btn-secondary btn-sm"
            style="display:inline-flex;align-items:center;gap:0.5rem;">
            <i class="fas fa-external-link-alt"></i> Preview
        </a>
    </div>

    @if(session('success'))
        <div style="display:flex;align-items:center;gap:0.75rem;padding:1rem 1.25rem;margin-bottom:1.25rem;color:var(--color-success);background:var(--color-success-light);border:1px solid var(--color-success);border-radius:var(--radius-lg);">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.sections.discover.update') }}" method="POST"
        enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:1rem;">
        @csrf
        @method('PUT')

        {{-- HEADING --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-heading" style="color:var(--color-primary);margin-right:0.5rem;"></i> Heading
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
                <div>
                    <label class="form-label">Badge Text</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $discover->badge_text) }}" class="form-input">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label class="form-label">Heading Line 1</label>
                        <input type="text" name="heading_line1" value="{{ old('heading_line1', $discover->heading_line1) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Highlighted Word <span style="color:var(--color-primary);font-weight:400;">(Green)</span></label>
                        <input type="text" name="heading_highlight" value="{{ old('heading_highlight', $discover->heading_highlight) }}" class="form-input">
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-align-left" style="color:var(--color-info);margin-right:0.5rem;"></i> Content
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
                <div>
                    <label class="form-label">Paragraph</label>
                    <textarea name="paragraph" rows="3" class="form-input" style="resize:none;">{{ old('paragraph', $discover->paragraph) }}</textarea>
                    <p style="font-size:0.7rem;color:var(--color-text-muted);margin-top:0.25rem;">
                        <i class="fas fa-info-circle"></i> Bold: &lt;strong class="font-semibold text-dark-green"&gt;word&lt;/strong&gt;
                    </p>
                </div>
                <div>
                    <label class="form-label">Bullet Points</label>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        @foreach([1,2,3] as $b)
                        <div style="display:flex;align-items:center;gap:0.75rem;">
                            <i class="fas fa-check-circle" style="color:var(--color-success);flex-shrink:0;"></i>
                            <input type="text" name="bullet_{{ $b }}"
                                value="{{ old('bullet_'.$b, $discover->{'bullet_'.$b}) }}"
                                class="form-input" placeholder="Bullet {{ $b }}">
                        </div>
                        @endforeach
                    </div>
                    <p style="font-size:0.7rem;color:var(--color-text-muted);margin-top:0.375rem;">
                        <i class="fas fa-info-circle"></i> Bold: &lt;strong&gt;word&lt;/strong&gt;
                    </p>
                </div>
            </div>
        </div>

        {{-- QUOTE --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-quote-left" style="color:var(--color-warning);margin-right:0.5rem;"></i> Blockquote
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
                <div>
                    <label class="form-label">Full Quote Text</label>
                    <textarea name="quote_text" rows="3" class="form-input" style="resize:none;">{{ old('quote_text', $discover->quote_text) }}</textarea>
                </div>
                <div>
                    <label class="form-label">Bold Part <span style="color:var(--color-text-muted);font-weight:400;">(quote text එකේ කොටසක්)</span></label>
                    <input type="text" name="quote_highlight" value="{{ old('quote_highlight', $discover->quote_highlight) }}" class="form-input">
                </div>
            </div>
        </div>

        {{-- CTA --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-mouse-pointer" style="color:var(--color-primary);margin-right:0.5rem;"></i> CTA Button
                </span>
            </div>
            <div style="padding:1.25rem;display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <label class="form-label">Button Text</label>
                    <input type="text" name="cta_text" value="{{ old('cta_text', $discover->cta_text) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Button URL</label>
                    <input type="text" name="cta_url" value="{{ old('cta_url', $discover->cta_url) }}" class="form-input">
                </div>
            </div>
        </div>

        {{-- IMAGES --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-images" style="color:var(--color-danger);margin-right:0.5rem;"></i> Gallery Images (4)
                </span>
                <span style="font-size:0.75rem;color:var(--color-text-muted);">JPG, PNG, WebP — max 3MB each</span>
            </div>

            {{-- Layout Preview --}}
            <div style="padding:1rem 1.25rem 0;display:flex;align-items:center;gap:0.75rem;margin-bottom:0.25rem;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:4px;width:80px;flex-shrink:0;">
                    <div style="height:24px;background:var(--color-primary);border-radius:3px;opacity:0.8;display:flex;align-items:center;justify-content:center;font-size:9px;color:white;font-weight:700;">1</div>
                    <div style="height:24px;background:var(--color-primary);border-radius:3px;opacity:0.6;margin-top:8px;display:flex;align-items:center;justify-content:center;font-size:9px;color:white;font-weight:700;">2</div>
                    <div style="height:24px;background:var(--color-primary);border-radius:3px;opacity:0.6;margin-top:-8px;display:flex;align-items:center;justify-content:center;font-size:9px;color:white;font-weight:700;">3</div>
                    <div style="height:24px;background:var(--color-primary);border-radius:3px;opacity:0.8;display:flex;align-items:center;justify-content:center;font-size:9px;color:white;font-weight:700;">4</div>
                </div>
                <p style="font-size:0.75rem;color:var(--color-text-muted);">
                    Image 1 & 4 normal position — Image 2 offset down — Image 3 offset up (staggered layout)
                </p>
            </div>

            <div style="padding:1.25rem;display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                @php
                $imgMeta = [
                    1 => 'Top Left',
                    2 => 'Top Right (offset ↓)',
                    3 => 'Bottom Left (offset ↑)',
                    4 => 'Bottom Right',
                ];
                @endphp

                @foreach($imgMeta as $i => $pos)
                <div style="padding:1rem;background:var(--color-surface-offset);border-radius:var(--radius-lg);border:1px solid var(--color-border);">

                    <p style="font-size:0.8125rem;font-weight:600;color:var(--color-text);margin-bottom:0.75rem;display:flex;align-items:center;gap:0.5rem;">
                        <span style="width:22px;height:22px;background:var(--color-primary);color:white;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;flex-shrink:0;">{{ $i }}</span>
                        {{ $pos }}
                    </p>

                    {{-- Current Image Preview --}}
                    @if($discover->{"image_{$i}"})
                        <div style="position:relative;margin-bottom:0.75rem;">
                            <img src="{{ asset('storage/' . $discover->{"image_{$i}"}) }}"
                                alt="{{ $discover->{"image_{$i}_alt"} }}"
                                style="width:100%;height:120px;object-fit:cover;border-radius:var(--radius-md);border:1px solid var(--color-border);">
                            <span style="position:absolute;top:6px;right:6px;background:var(--color-success);color:white;font-size:0.65rem;padding:2px 8px;border-radius:var(--radius-full);font-weight:600;">
                                Current
                            </span>
                        </div>
                    @else
                        <div style="width:100%;height:80px;background:var(--color-surface-dynamic);border-radius:var(--radius-md);border:2px dashed var(--color-border);display:flex;align-items:center;justify-content:center;margin-bottom:0.75rem;">
                            <span style="font-size:0.75rem;color:var(--color-text-faint);">
                                <i class="fas fa-image" style="margin-right:0.25rem;"></i> No image
                            </span>
                        </div>
                    @endif

                    {{-- Upload --}}
                    <div style="margin-bottom:0.75rem;">
                        <label class="form-label">Upload New Image</label>
                        <input type="file" name="image_{{ $i }}" accept="image/*"
                            class="form-input" style="padding:0.375rem;">
                    </div>

                    {{-- Alt Text --}}
                    <div>
                        <label class="form-label">Alt Text <span style="color:var(--color-text-muted);font-weight:400;">(SEO)</span></label>
                        <input type="text" name="image_{{ $i }}_alt"
                            value="{{ old('image_'.$i.'_alt', $discover->{'image_'.$i.'_alt'}) }}"
                            class="form-input" placeholder="Describe the image...">
                        @error("image_{$i}_alt")
                            <p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
                @endforeach
            </div>
        </div>

        {{-- Submit --}}
        <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.75rem;padding-bottom:1.5rem;">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>

    </form>
</div>
@endsection