@extends('layouts.app')
@section('title', 'System branding')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/homepage-editor-vendor.css') }}">
<link rel="stylesheet" href="{{ asset('css/homepage-editor.css') }}">
@endpush
@section('content')
<div class="homepage-editor-page">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-palette" aria-hidden="true"></i></span>
            <div><p class="eyebrow mb-1">Website management</p><h2 class="h3 mb-1">System branding</h2><p class="text-muted mb-0">Give your workspace a consistent identity.</p></div>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-primary" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View live homepage</a>
    </div>
    <form method="POST" action="{{ route('branding.update') }}" enctype="multipart/form-data" id="branding-form">
        @csrf
        @method('PUT')
        <div class="branding-layout">
            <section class="panel editor-section">
                <div class="panel-header"><div><h3 class="h5 mb-1 section-title"><i class="bi bi-image" aria-hidden="true"></i><span>System logo</span></h3><p class="text-muted mb-0">Shown on the homepage, admin sidebar, sign-in pages, and browser tabs.</p></div></div>
                <label class="form-label" for="logo">Upload a logo</label>
                <div class="branding-upload">
                    <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
                    <strong>Choose your brand image</strong>
                    <p>PNG, JPG or WebP · Up to 2 MB</p>
                    <input class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="logo-help">
                    @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <p class="form-text" id="logo-help">A transparent PNG works best. Use a horizontal logo with some space around its edges; the image will be fitted without cropping. Maximum dimensions: 4096 × 4096 pixels.</p>
                @if($siteLogoUrl)
                <label class="branding-remove"><input type="checkbox" name="remove_logo" value="1" id="remove-logo"> Remove current logo and restore the default</label>
                @endif
                <p class="branding-feedback" id="branding-feedback" role="status" aria-live="polite">Choose a file to preview it before saving.</p>
                <div class="branding-actions"><span class="text-muted">Changes go live when you save.</span><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save logo</button></div>
            </section>
            <aside class="panel editor-section">
                <div class="panel-header"><div><h3 class="h5 mb-1 section-title"><i class="bi bi-eye" aria-hidden="true"></i><span>Logo preview</span></h3><p class="text-muted mb-0">Check your logo on both backgrounds.</p></div></div>
                <p class="branding-preview-label">PUBLIC HOMEPAGE</p>
                <div class="branding-preview branding-preview-light">
                    <img class="branding-preview-image" src="{{ $siteLogoUrl ?? '' }}" alt="Logo preview on a light background" @if(!$siteLogoUrl) hidden @endif>
                    <span class="branding-default" @if($siteLogoUrl) hidden @endif><i class="bi bi-shield-check" aria-hidden="true"></i> SecureScope</span>
                </div>
                <p class="branding-preview-label">ADMIN SIDEBAR</p>
                <div class="branding-preview branding-preview-dark">
                    <img class="branding-preview-image" src="{{ $siteLogoUrl ?? '' }}" alt="Logo preview on a dark background" @if(!$siteLogoUrl) hidden @endif>
                    <span class="branding-default" @if($siteLogoUrl) hidden @endif><i class="bi bi-shield-check" aria-hidden="true"></i> SecureScope</span>
                </div>
                <p class="branding-preview-label">BROWSER TAB / FAVICON</p>
                <div class="branding-tab-preview"><img class="branding-favicon-preview" src="{{ $siteFaviconUrl }}" alt="Favicon preview"><span>SecureScope</span><i class="bi bi-x" aria-hidden="true"></i></div>
                <p class="form-text mb-0">A square 64 × 64 favicon is generated automatically. Replacing or removing the logo also updates the favicon.</p>
            </aside>
        </div>
    </form>
    <form method="POST" action="{{ route('branding.login-image.update') }}" enctype="multipart/form-data" id="login-appearance" class="login-appearance-form">
        @csrf
        @method('PUT')
        <section class="panel editor-section appearance-image-editor" data-image-editor data-default-image="{{ asset('images/security-workspace.jpg') }}">
            <div class="panel-header"><div><h3 class="h5 mb-1 section-title"><i class="bi bi-image" aria-hidden="true"></i><span>Login appearance</span></h3><p class="text-muted mb-0">Change the large photo on the left side of the login page.</p></div></div>
            <div class="branding-layout">
                <div>
                    <label for="login-image" class="form-label">Login photo</label>
                    <div class="branding-upload">
                        <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i><strong>Choose your login image</strong><p>PNG, JPG or WebP · Up to 5 MB</p>
                        <input class="form-control @error('login_image') is-invalid @enderror" data-image-input id="login-image" name="login_image" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="login-image-help">
                        @error('login_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <p class="form-text" id="login-image-help">Use a high-resolution photo, ideally 1600 × 1200 or larger. It fills the left panel with a red overlay. Maximum dimensions: 6000 × 6000 pixels.</p>
                    @if($content->login_image_path)
                        <label class="branding-remove"><input data-image-remove type="checkbox" name="remove_login_image" value="1"> Restore default image</label>
                    @endif
                    <p class="branding-feedback" data-image-feedback role="status">Choose a file to preview it before saving.</p>
                    <div class="branding-actions"><span class="text-muted">Updates the login page only.</span><button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save login image</button></div>
                </div>
                <div>
                    <p class="branding-preview-label">LOGIN PANEL PREVIEW</p>
                    <div class="appearance-image-preview login-image-preview"><img data-image-preview src="{{ $loginImageUrl }}" alt="Login background preview"><div class="login-preview-shade"></div><div class="login-preview-copy"><strong>SecureScope</strong><span>SECURITY WORKSPACE</span></div></div>
                    <p class="form-text">The overlay keeps the login text readable.</p>
                </div>
            </div>
        </section>
    </form>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/branding.js') }}" defer></script>
<script src="{{ asset('js/appearance-images.js') }}" defer></script>
@endpush
