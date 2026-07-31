@extends('layouts.admin')

@section('title', 'Edit About Section')

@section('content')
<div style="max-width:860px;margin:0 auto;">

    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--color-text);">About Section</h1>
            <p style="font-size:0.8125rem;color:var(--color-text-muted);margin-top:0.25rem;">Manage the homepage about/intro content</p>
        </div>
        <a href="{{ route('home') }}#about" target="_blank" class="btn btn-secondary btn-sm" style="display:inline-flex;align-items:center;gap:0.5rem;">
            <i class="fas fa-external-link-alt"></i> Preview
        </a>
    </div>

    {{-- Success --}}
    @if(session('success'))
        <div style="display:flex;align-items:center;gap:0.75rem;padding:1rem 1.25rem;margin-bottom:1.25rem;color:var(--color-success);background:var(--color-success-light);border:1px solid var(--color-success);border-radius:var(--radius-lg);">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.sections.about.update') }}" method="POST" style="display:flex;flex-direction:column;gap:1rem;">
        @csrf
        @method('PUT')

        {{-- HEADING --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-heading" style="color:var(--color-primary);margin-right:0.5rem;"></i> Section Heading
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
                <div>
                    <label class="form-label">Section Label <span style="color:var(--color-text-muted);font-weight:400;">(small text above heading)</span></label>
                    <input type="text" name="section_label" value="{{ old('section_label', $about->section_label) }}" class="form-input">
                    @error('section_label')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label class="form-label">Heading Line 1</label>
                        <input type="text" name="heading_line1" value="{{ old('heading_line1', $about->heading_line1) }}" class="form-input">
                        @error('heading_line1')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Heading Line 2 <span style="color:var(--color-primary);font-weight:400;">(Green)</span></label>
                        <input type="text" name="heading_line2" value="{{ old('heading_line2', $about->heading_line2) }}" class="form-input">
                        @error('heading_line2')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- PARAGRAPHS --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-align-left" style="color:var(--color-info);margin-right:0.5rem;"></i> Content
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
                <div>
                    <label class="form-label">Paragraph 1</label>
                    <textarea name="paragraph_1" rows="3" class="form-input" style="resize:none;">{{ old('paragraph_1', $about->paragraph_1) }}</textarea>
                    @error('paragraph_1')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Paragraph 2</label>
                    <textarea name="paragraph_2" rows="3" class="form-input" style="resize:none;">{{ old('paragraph_2', $about->paragraph_2) }}</textarea>
                    <p style="font-size:0.7rem;color:var(--color-text-muted);margin-top:0.25rem;">
                        <i class="fas fa-info-circle"></i> Highlight word/phrase එක below field එකේ enter කරන්න
                    </p>
                    @error('paragraph_2')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div style="max-width:320px;">
                    <label class="form-label">Highlighted Word <span style="color:var(--color-text-muted);font-weight:400;">(bold white text)</span></label>
                    <input type="text" name="paragraph_2_highlight" value="{{ old('paragraph_2_highlight', $about->paragraph_2_highlight) }}" class="form-input">
                    @error('paragraph_2_highlight')<p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- 3 PILLARS --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-th-large" style="color:var(--color-warning);margin-right:0.5rem;"></i> 3 Pillars
                </span>
                <span style="font-size:0.75rem;color:var(--color-text-muted);">
                    Icons: <a href="https://fontawesome.com/icons" target="_blank" style="color:var(--color-primary);">fontawesome.com/icons</a>
                </span>
            </div>
            <div style="padding:1.25rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;">

                @foreach([1,2,3] as $i)
                <div style="padding:1rem;background:var(--color-surface-offset);border-radius:var(--radius-lg);border:1px solid var(--color-border);display:flex;flex-direction:column;gap:0.75rem;">
                    <p style="font-size:0.8125rem;font-weight:600;color:var(--color-text);">Pillar {{ $i }}</p>
                    <div>
                        <label class="form-label">Icon Class</label>
                        <input type="text" name="pillar{{ $i }}_icon"
                            value="{{ old('pillar'.$i.'_icon', $about->{'pillar'.$i.'_icon'}) }}"
                            class="form-input"
                            placeholder="fas fa-umbrella-beach">
                        <p style="font-size:0.7rem;color:var(--color-text-muted);margin-top:0.25rem;">
                            Current: <i class="{{ $about->{'pillar'.$i.'_icon'} }} " style="color:var(--color-primary);"></i>
                            <code style="font-size:0.7rem;">{{ $about->{'pillar'.$i.'_icon'} }}</code>
                        </p>
                    </div>
                    <div>
                        <label class="form-label">Title</label>
                        <input type="text" name="pillar{{ $i }}_title"
                            value="{{ old('pillar'.$i.'_title', $about->{'pillar'.$i.'_title'}) }}"
                            class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="pillar{{ $i }}_text" rows="2" class="form-input" style="resize:none;">{{ old('pillar'.$i.'_text', $about->{'pillar'.$i.'_text'}) }}</textarea>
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