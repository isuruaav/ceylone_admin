@extends('layouts.admin')
@section('title', 'Edit Why Choose Us Section')
@section('content')
<div style="max-width:860px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--color-text);">Why Choose Us Section</h1>
            <p style="font-size:0.8125rem;color:var(--color-text-muted);margin-top:0.25rem;">Manage the 6 feature cards and section heading</p>
        </div>
        <a href="{{ route('home') }}#why-choose-us" target="_blank" class="btn btn-secondary btn-sm"
            style="display:inline-flex;align-items:center;gap:0.5rem;">
            <i class="fas fa-external-link-alt"></i> Preview
        </a>
    </div>

    @if(session('success'))
        <div style="display:flex;align-items:center;gap:0.75rem;padding:1rem 1.25rem;margin-bottom:1.25rem;color:var(--color-success);background:var(--color-success-light);border:1px solid var(--color-success);border-radius:var(--radius-lg);">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.sections.why-choose-us.update') }}" method="POST"
        style="display:flex;flex-direction:column;gap:1rem;">
        @csrf
        @method('PUT')

        {{-- SECTION HEADER --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-heading" style="color:var(--color-primary);margin-right:0.5rem;"></i> Section Header
                </span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
                <div>
                    <label class="form-label">Badge Text</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $why->badge_text) }}" class="form-input">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label class="form-label">Heading Line 1</label>
                        <input type="text" name="heading_line1" value="{{ old('heading_line1', $why->heading_line1) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Highlighted Part <span style="color:var(--color-primary);font-weight:400;">(Green)</span></label>
                        <input type="text" name="heading_highlight" value="{{ old('heading_highlight', $why->heading_highlight) }}" class="form-input">
                    </div>
                </div>
                <div>
                    <label class="form-label">Subheading</label>
                    <input type="text" name="subheading" value="{{ old('subheading', $why->subheading) }}" class="form-input">
                </div>
            </div>
        </div>

        {{-- 6 CARDS --}}
        @php
        $cardColors = [
            1 => 'var(--color-primary)',
            2 => 'var(--color-success)',
            3 => 'var(--color-warning)',
            4 => 'var(--color-blue)',
            5 => 'var(--color-purple)',
            6 => 'var(--color-orange)',
        ];
        @endphp

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            @foreach(range(1,6) as $n)
            <div class="card">
                <div class="card-header">
                    <span class="card-title" style="display:flex;align-items:center;gap:0.5rem;">
                        <span style="width:26px;height:26px;border-radius:50%;background:{{ $cardColors[$n] }};color:white;display:inline-flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;flex-shrink:0;">{{ $n }}</span>
                        Card {{ $n }}
                    </span>
                    {{-- Live icon preview --}}
                    <i id="icon-preview-{{ $n }}" class="{{ old("card_{$n}_icon", $why->{"card_{$n}_icon"}) }}"
                        style="font-size:1.125rem;color:{{ $cardColors[$n] }};"></i>
                </div>
                <div style="padding:1rem;display:flex;flex-direction:column;gap:0.75rem;">
                    <div>
                        <label class="form-label">Icon <span style="color:var(--color-text-muted);font-weight:400;">(Font Awesome class)</span></label>
                        <div style="display:flex;gap:0.5rem;align-items:center;">
                            <input type="text" name="card_{{ $n }}_icon"
                                id="icon-input-{{ $n }}"
                                value="{{ old("card_{$n}_icon", $why->{"card_{$n}_icon"}) }}"
                                class="form-input"
                                placeholder="fas fa-star"
                                oninput="document.getElementById('icon-preview-{{ $n }}').className = this.value">
                        </div>
                        <p style="font-size:0.7rem;color:var(--color-text-muted);margin-top:0.25rem;">
                            <i class="fas fa-info-circle"></i>
                            <a href="https://fontawesome.com/icons" target="_blank" style="color:var(--color-primary);">fontawesome.com/icons</a> — eg: fas fa-star
                        </p>
                    </div>
                    <div>
                        <label class="form-label">Title</label>
                        <input type="text" name="card_{{ $n }}_title"
                            value="{{ old("card_{$n}_title", $why->{"card_{$n}_title"}) }}"
                            class="form-input">
                        @error("card_{$n}_title")
                            <p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="card_{{ $n }}_description" rows="3"
                            class="form-input" style="resize:none;">{{ old("card_{$n}_description", $why->{"card_{$n}_description"}) }}</textarea>
                        @error("card_{$n}_description")
                            <p style="font-size:0.75rem;color:var(--color-danger);margin-top:0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            @endforeach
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