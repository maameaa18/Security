@extends('layouts.app')
@section('title', 'Homepage content')
@push('styles')
<link rel="stylesheet" href="{{ asset('adminhmd/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('css/homepage-editor-vendor.css') }}">
<link rel="stylesheet" href="{{ asset('css/homepage-editor.css') }}">
@endpush
@section('content')
<div class="homepage-editor-page">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-window" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Website management</p>
                <h2 class="h3 mb-1">Homepage content</h2>
                <p class="text-muted mb-0">Shape the first impression of SecureScope.</p>
            </div>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View live homepage</a>
    </div>
    <form method="POST" action="{{ route('homepage.update') }}" id="homepage-form" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="editor-layout">
            <aside class="editor-navigation panel">
                <p class="editor-nav-label">PAGE SECTIONS</p>
                <nav aria-label="Homepage sections">
                    @foreach(config('homepage.groups') as $key => $group)
                    <a href="#section-{{ $key }}" class="editor-section-link {{ $loop->first ? 'is-active' : '' }}" data-section="{{ $key }}" @if($loop->first) aria-current="true" @endif>
                        <i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $group['label'] }}</span>
                        <span class="editor-section-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </a>
                    @endforeach
                </nav>
                <div class="editor-publish-note"><i class="bi bi-globe2" aria-hidden="true"></i><div><strong>Your public homepage</strong><p>Saved changes are immediately visible to visitors.</p></div></div>
            </aside>
            <div class="editor-panels">
                @foreach(config('homepage.groups') as $key => $group)
                <section class="panel editor-section" id="section-{{ $key }}" aria-labelledby="heading-{{ $key }}">
                    <div class="panel-header">
                        <div>
                            <h3 class="h5 mb-1 section-title" id="heading-{{ $key }}"><i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i><span>{{ $group['label'] }} content</span></h3>
                            <p class="text-muted mb-0">{{ $group['description'] }}</p>
                        </div>
                        <span class="editor-step">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / 06</span>
                    </div>
                    <div class="row g-3">
                        @foreach($group['fields'] as $field => $definition)
                        @php
                            [$label, $limit] = $definition;
                            $type = $definition[2] ?? 'text';
                            $value = old($field, $content->copy($field));
                        @endphp
                        <div class="{{ $type === 'textarea' || $type === 'url' ? 'col-12' : 'col-md-6' }}">
                            <div class="editor-field-label">
                                <label class="form-label" for="field-{{ $field }}">{{ $label }}</label>
                                <span class="editor-count" data-count-for="field-{{ $field }}">{{ mb_strlen($value ?? '') }} / {{ $limit }}</span>
                            </div>
                            @if($type === 'textarea')
                            <textarea class="form-control @error($field) is-invalid @enderror" id="field-{{ $field }}" name="{{ $field }}" rows="4" maxlength="{{ $limit }}" required @error($field) aria-invalid="true" aria-describedby="error-{{ $field }}" @enderror>{{ $value }}</textarea>
                            @else
                            <input class="form-control @error($field) is-invalid @enderror" id="field-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ $value }}" maxlength="{{ $limit }}" @if($type !== 'url') required @else placeholder="https://example.com/image.jpg" @endif @error($field) aria-invalid="true" aria-describedby="error-{{ $field }}" @enderror>
                            @endif
                            @error($field)<div class="invalid-feedback" id="error-{{ $field }}">{{ $message }}</div>@enderror
                            @if($type === 'url')<p class="form-text mb-0">Used in the About panel. Leave empty to use the default image.</p>@endif
                        </div>
                        @endforeach
                        @if($key === 'hero')
                        <div class="col-12 appearance-image-editor" data-image-editor data-default-image="{{ asset('aigocy/assets/images/section/hero-1.jpg') }}">
                            <div class="appearance-image-heading"><label class="form-label" for="hero-background">Hero background image</label><span class="form-text">Main homepage banner</span></div>
                            <div class="appearance-image-preview hero-image-preview">
                                <img data-image-preview src="{{ $content->hero_background_path ? asset('storage/'.$content->hero_background_path) : asset('aigocy/assets/images/section/hero-1.jpg') }}" alt="Current homepage hero background">
                            </div>
                            <input class="form-control @error('hero_background') is-invalid @enderror" id="hero-background" data-image-input name="hero_background" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="hero-background-help">
                            @error('hero_background')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <p class="form-text" id="hero-background-help">PNG, JPG or WebP, up to 5 MB. A landscape image around 1920 × 1080 works best. It fills the hero behind the text; leave the centre clear for readability.</p>
                            @if($content->hero_background_path)
                                <label class="branding-remove"><input data-image-remove type="checkbox" name="remove_hero_background" value="1"> Restore the original hero background</label>
                            @endif
                            <p class="form-text" data-image-feedback role="status">Choose an image to preview it. Click Save changes to publish.</p>
                        </div>
                        @endif
                    </div>
                </section>
                @endforeach
                <div class="editor-savebar">
                    <div class="editor-save-state" role="status" aria-live="polite"><span class="editor-state-dot"></span><span id="editor-state">{{ session('status') ? 'All changes saved' : 'No unsaved changes' }}</span><small id="editor-saved-at">
                        @if($content->updated_at)
                            Last saved {{ $content->updated_at->format('d M Y, H:i') }} UTC
                        @endif
                    </small></div>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save changes</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/homepage-editor.js') }}" defer></script>
<script src="{{ asset('js/appearance-images.js') }}" defer></script>
@endpush
