@extends('layouts.homepage')
@section('title', 'SecureScope — PHP security analysis')
@section('content')
<main id="wrapper">
<header class="tf-header header2">
<div class="header-inner">
<a class="logo-site" href="{{ route('home') }}"><img class="scope-navbar-logo" src="{{ $siteLogoUrl ?: asset('images/favicon.svg') }}" alt=""><span>SecureScope</span></a>
<div class="box-navigation">
<ul class="nav-menu-main"><li class="menu-item"><a class="item-link link1" href="#top">Home</a></li><li class="menu-item"><a class="item-link link1" href="#about">About</a></li><li class="menu-item"><a class="item-link link1" href="#features">Features</a></li><li class="menu-item"><a class="item-link link1" href="#workflow">Workflow</a></li><li class="menu-item"><a class="item-link link1" href="#faqs">FAQs</a></li></ul>
</div>
<a class="tf-btn d-lg-flex d-none" href="{{ auth()->check() ? route('scans.create') : route('register') }}">{{ $homepage->copy('primary_cta') }}</a>
<button aria-controls="scope-mobile-nav" aria-expanded="false" aria-label="Open navigation" class="tf-btn d-lg-none d-flex scope-menu-toggle" type="button">☰</button>
</div>
<nav aria-label="Mobile navigation" class="scope-mobile-nav" hidden="" id="scope-mobile-nav"><a href="#top">Home</a><a href="#about">About</a><a href="#features">Features</a><a href="#workflow">Workflow</a><a href="#faqs">FAQs</a><a href="{{ route('login') }}">Sign in</a></nav></header>
<div class="section-hero" id="top">
<div class="hero-image" @if($homepage->hero_background_path) style="background-image:url('{{ asset('storage/'.$homepage->hero_background_path) }}')" @endif></div>
<div class="container">
<div class="content-wrap text-center">
<div class="sub fw-semibold effectFade fadeUp"><svg fill="none" height="20" viewbox="0 0 20 20" width="20" xmlns="http://www.w3.org/2000/svg">
<path d="M3.53252 12.0966C3.75106 11.5025 4.59108 11.5025 4.81645 12.0966L5.54037 14.0567C5.60866 14.2411 5.75891 14.3913 5.9433 14.4596L7.90335 15.1835C8.49751 15.4021 8.49751 16.2421 7.90335 16.4674L5.9433 17.1914C5.75891 17.2597 5.60866 17.4099 5.54037 17.5943L4.81645 19.5543C4.59791 20.1485 3.75789 20.1485 3.53252 19.5543L2.8086 17.5943C2.74031 17.4099 2.59006 17.2597 2.40566 17.1914L0.44562 16.4674C-0.14854 16.2489 -0.14854 15.4089 0.44562 15.1835L2.40566 14.4596C2.59006 14.3913 2.74031 14.2411 2.8086 14.0567L3.53252 12.0966Z" fill="url(#paint0_linear_580_105)"></path>
<path d="M3.53252 12.0966C3.75106 11.5025 4.59108 11.5025 4.81645 12.0966L5.54037 14.0567C5.60866 14.2411 5.75891 14.3913 5.9433 14.4596L7.90335 15.1835C8.49751 15.4021 8.49751 16.2421 7.90335 16.4674L5.9433 17.1914C5.75891 17.2597 5.60866 17.4099 5.54037 17.5943L4.81645 19.5543C4.59791 20.1485 3.75789 20.1485 3.53252 19.5543L2.8086 17.5943C2.74031 17.4099 2.59006 17.2597 2.40566 17.1914L0.44562 16.4674C-0.14854 16.2489 -0.14854 15.4089 0.44562 15.1835L2.40566 14.4596C2.59006 14.3913 2.74031 14.2411 2.8086 14.0567L3.53252 12.0966Z" fill="url(#paint1_linear_580_105)"></path>
<path d="M11.4068 0.670991C11.7346 -0.223664 12.9981 -0.223664 13.3259 0.670991L14.7874 4.61157C14.8898 4.89157 15.1152 5.11011 15.3952 5.21938L19.3358 6.68088C20.2304 7.00869 20.2304 8.27214 19.3358 8.59995L15.3952 10.0614C15.1152 10.1639 14.8967 10.3893 14.7874 10.6693L13.3259 14.6098C12.9981 15.5045 11.7346 15.5045 11.4068 14.6098L9.94534 10.6693C9.8429 10.3893 9.61753 10.1707 9.33752 10.0614L5.39694 8.59995C4.50229 8.27214 4.50229 7.00869 5.39694 6.68088L9.33752 5.21938C9.61753 5.11694 9.83607 4.89157 9.94534 4.61157L11.4068 0.670991Z" fill="url(#paint2_linear_580_105)"></path>
<path d="M11.4068 0.670991C11.7346 -0.223664 12.9981 -0.223664 13.3259 0.670991L14.7874 4.61157C14.8898 4.89157 15.1152 5.11011 15.3952 5.21938L19.3358 6.68088C20.2304 7.00869 20.2304 8.27214 19.3358 8.59995L15.3952 10.0614C15.1152 10.1639 14.8967 10.3893 14.7874 10.6693L13.3259 14.6098C12.9981 15.5045 11.7346 15.5045 11.4068 14.6098L9.94534 10.6693C9.8429 10.3893 9.61753 10.1707 9.33752 10.0614L5.39694 8.59995C4.50229 8.27214 4.50229 7.00869 5.39694 6.68088L9.33752 5.21938C9.61753 5.11694 9.83607 4.89157 9.94534 4.61157L11.4068 0.670991Z" fill="url(#paint3_linear_580_105)"></path>
<defs>
<lineargradient gradientunits="userSpaceOnUse" id="paint0_linear_580_105" x1="10.2993" x2="21.6031" y1="-1.30435" y2="11.1057">
<stop offset="1" stop-color="#555D64"></stop>
<stop offset="1" stop-color="#292C2E"></stop>
</lineargradient>
<lineargradient gradientunits="userSpaceOnUse" id="paint1_linear_580_105" x1="10.0034" x2="10.0034" y1="0" y2="20">
<stop offset="1" stop-color="#EA2B16"></stop>
<stop offset="1" stop-color="#FF3B26"></stop>
</lineargradient>
<lineargradient gradientunits="userSpaceOnUse" id="paint2_linear_580_105" x1="10.2993" x2="21.6031" y1="-1.30435" y2="11.1057">
<stop offset="1" stop-color="#555D64"></stop>
<stop offset="1" stop-color="#292C2E"></stop>
</lineargradient>
<lineargradient gradientunits="userSpaceOnUse" id="paint3_linear_580_105" x1="10.0034" x2="10.0034" y1="0" y2="20">
<stop offset="1" stop-color="#EA2B16"></stop>
<stop offset="1" stop-color="#FF3B26"></stop>
</lineargradient>
</defs>
</svg>{{ $homepage->copy('eyebrow') }}</div>
<div class="title text-display-2 effectFade fadeRotateX">
<span class="title1 fw-semibold text-gradient-1">{{ $homepage->copy('hero_title') }}</span>
<br/>
<div class="title2 d-flex gap-20 justify-content-center flex-wrap">
<span class="fw-semibold text-gradient-1">{{ $homepage->copy('hero_accent') }}</span>
<div class="title-icon">
<div class="box"></div>
<div class="title-icon-wrap">
<img alt="" class="img-1 img-transform-3" src="{{ asset('aigocy/assets/images/item/hero-1.svg') }}"/>
<img alt="" class="img-2 img-transform-3" src="{{ asset('aigocy/assets/images/item/hero-2.svg') }}"/>
<img alt="" class="img-3 img-transform-3" src="{{ asset('aigocy/assets/images/item/hero-3.svg') }}"/>
</div>
</div>
</div>
</div>
<p class="text effectFade fadeUp">{{ $homepage->copy('hero_body') }}</p>
<div class="bot-btns effectFade fadeRotateX">
<a class="tf-btn" href="{{ auth()->check() ? route('scans.create') : route('register') }}">{{ $homepage->copy('primary_cta') }}</a>
<a class="tf-btn-2" href="#about">{{ $homepage->copy('secondary_cta') }}</a>
</div>
</div>
</div>
<a class="scroll-more" href="#about">
<span class="fw-semibold link1">Scroll for more</span>
<i class="icon icon-long-arrow-alt-down-solid"></i>
</a>
</div>
<div class="section-about-us flat-spacing" id="about">
<div class="container">
<div class="row">
<div class="col-12">
<div class="heading-section">
<div class="heading-sub fw-semibold effectFade fadeUp">{{ $homepage->copy('about_eyebrow') }}</div>
<div class="heading-title text-gradient-2 effectFade fadeRotateX">{{ $homepage->copy('about_title') }}</div>
</div>
</div>
<div class="col-xxl-7 col-lg-6 lg-mb-24">
<div class="col-left">
<div class="position-relative z-5">
<div class="sub text-white">{{ $homepage->copy('about_status') }}</div>
<h5 class="title fw-semibold text-white">{{ $homepage->copy('about_card_title') }}</h5>
<a class="tf-btn" href="{{ auth()->check() ? route('scans.create') : route('register') }}">{{ $homepage->copy('primary_cta') }}</a>
</div>
<img alt="" class="effectFade fadeRotateX" src="{{ asset('aigocy/assets/images/item/earth.png') }}"/>
</div>
</div>
<div class="col-xxl-5 col-lg-6">
<div class="review-box mb-24">
<div class="desc fw-semibold text-body-1">{{ $homepage->copy('about_body') }}</div>
<div class="d-flex justify-content-between flex-wrap align-items-end gap-12"><div class="scope-review-label"><span class="scope-brand-mark">S</span> SecureScope <span class="text-secondary">PHP source analysis</span></div></div>
</div>
<div class="box-quotes effectFade fadeRotateX">
<div class="image">
<img alt="Code review workspace" src="{{ $homepage->hero_image ?: asset('images/security-workspace.jpg') }}"/>
</div>
<div class="content">
<div class="icon mb-8">
<svg fill="none" height="20" viewbox="0 0 23 20" width="23" xmlns="http://www.w3.org/2000/svg">
<path d="M12.9375 20V10.3597C12.9375 7.72182 13.824 5.51559 15.5969 3.74101C17.4177 1.91847 19.8854 0.671463 23 0V6.40288C21.8021 6.78657 21.0115 7.26619 20.6281 7.84173C20.2448 8.3693 20.0292 9.04077 19.9813 9.85612H23V20H12.9375ZM0 20V10.3597C0 7.72182 0.886459 5.51559 2.65938 3.74101C4.48021 1.91847 6.94792 0.671463 10.0625 0V6.40288C8.9125 6.78657 8.12187 7.26619 7.69062 7.84173C7.30729 8.3693 7.09167 9.04077 7.04375 9.85612H10.0625V20H0Z" fill="#E4E4E7"></path>
</svg>
</div>
<div class="text-body-1 fw-semibold desc">{{ $homepage->copy('about_note') }}</div>
<div class="cite">
<div class="name text-body-3 fw-semibold">{{ $homepage->copy('about_eyebrow') }}</div>
<div class="line"></div>
<div class="sub text-body-3">SecureScope</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="section-benefits flat-spacing pt-0" id="features">
<div class="container">
<div class="heading-section center mb-70">
<div class="heading-sub fw-semibold effectFade fadeUp">{{ $homepage->copy('features_label') }}</div>
<div class="heading-title text-gradient-3 effectFade fadeRotateX">{{ $homepage->copy('features_heading') }}</div>
</div>
<div class="row mb-24">
<div class="col-lg-7">
<div class="benefits-box benefits-progress">
<div class="benefits-progress-inner">
<div class="benefits-progress-item">
<div class="progress-line" data-progress="60"></div>
<div class="progress-text fw-semibold"><i class="icon icon-bullseye-solid"></i>Investigate</div>
</div>
<div class="benefits-progress-item">
<div class="progress-line" data-progress="100"></div>
<div class="progress-text fw-semibold"><i class="icon icon-tachometer-alt-solid"></i>Review</div>
</div>
<div class="benefits-progress-item">
<div class="progress-line" data-progress="40"></div>
<div class="progress-text fw-semibold"><i class="icon icon-shield-alt-solid"></i>Resolve</div>
</div>
<div class="benefits-progress-item">
<div class="progress-line" data-progress="80"></div>
<div class="progress-text fw-semibold"><i class="icon icon-coins-solid"></i>Rescan</div>
</div>
</div>
<div class="content">
<h6 class="fw-semibold title">{{ $homepage->copy('feature_one_title') }}</h6>
<p class="text text-secondary">{{ $homepage->copy('feature_one_body') }}</p>
</div>
</div>
</div>
<div class="col-lg-5">
<div class="benefits-box benefits-step effectFade fadeUp">
<div class="benefits-step-inner">
<div class="line-step"></div>
<div class="step-item">
<i class="icon icon-check-solid"></i>
</div>
<div class="step-item">
<i class="icon icon-check-solid"></i>
</div>
<div class="step-item">
<i class="icon icon-check-solid"></i>
</div>
</div>
<div class="content">
<h6 class="fw-semibold title">{{ $homepage->copy('feature_two_title') }}</h6>
<p class="text text-secondary">{{ $homepage->copy('feature_two_body') }}</p>
</div>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-5">
<div class="benefits-box benefits-secure">
<div class="benefits-secure-inner text-center">
<img alt="" src="{{ asset('aigocy/assets/images/item/benefits-1.svg') }}"/>
</div>
<div class="content">
<h6 class="fw-semibold title">{{ $homepage->copy('feature_three_title') }}</h6>
<p class="text text-secondary">{{ $homepage->copy('feature_three_body') }}</p>
</div>
</div>
</div>
<div class="col-lg-7">
<div class="benefits-box benefits-design">
<div class="benefits-design-inner">
<img alt="" class="item-img-1" src="{{ asset('aigocy/assets/images/item/benefits-2.svg') }}"/>
<img alt="" class="item-img-2 rightleft" src="{{ asset('aigocy/assets/images/item/benefits-3.png') }}"/>
<img alt="" class="item-img-3 updown" src="{{ asset('aigocy/assets/images/item/benefits-4.png') }}"/>
</div>
<div class="content">
<h6 class="fw-semibold title">{{ $homepage->copy('feature_four_title') }}</h6>
<p class="text text-secondary">{{ $homepage->copy('feature_four_body') }}</p>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="section-process flat-spacing pt-0" id="workflow">
<div class="container">
<div class="row">
<div class="col-lg-5">
<div class="process-heading h-100">
<div class="heading-section mb-80">
<div class="heading-sub fw-semibold effectFade fadeUp">{{ $homepage->copy('workflow_label') }}</div>
<div class="heading-title text-gradient-3 effectFade fadeRotateX">{{ $homepage->copy('workflow_heading') }}</div>
</div>
<div class="group-btn-slider">
<button aria-label="Previous step" class="nav-prev-swiper" type="button">
<i class="icon icon-angle-left-solid"></i>
</button>
<button aria-label="Next step" class="nav-next-swiper" type="button">
<i class="icon icon-angle-right-solid"></i>
</button>
</div>
</div>
</div>
<div class="col-lg-7">
<div class="process-slide">
<div class="swiper tf-swiper swiper-box-shadow" data-center="false" data-loop="false" data-mobile="1" data-mobile-sm="1" data-preview="1.78" data-space="30" data-space-lg="24" data-space-md="24" data-tablet="2" dir="ltr">
<div class="swiper-wrapper">
<div class="swiper-slide">
<div class="process-card">
<i class="icon icon-search-solid"></i>
<div class="content">
<h4 class="title fw-semibold">{{ $homepage->copy('step_one_title') }}</h4>
<p class="text text-secondary">{{ $homepage->copy('step_one_body') }}</p>
</div>
<div class="bot">
<div class="time fw-semibold">STEP 01</div>
<div class="number">
<span class="text-neutral-400">01</span>
<span class="text-neutral-200">/03</span>
</div>
</div>
</div>
</div>
<div class="swiper-slide">
<div class="process-card">
<i class="icon icon-bolt-solid"></i>
<div class="content">
<h4 class="title fw-semibold">{{ $homepage->copy('step_two_title') }}</h4>
<p class="text text-secondary">{{ $homepage->copy('step_two_body') }}</p>
</div>
<div class="bot">
<div class="time fw-semibold">STEP 02</div>
<div class="number">
<span class="text-neutral-400">02</span>
<span class="text-neutral-200">/03</span>
</div>
</div>
</div>
</div>
<div class="swiper-slide">
<div class="process-card">
<i class="icon icon-user-check-solid-1"></i>
<div class="content">
<h4 class="title fw-semibold">{{ $homepage->copy('step_three_title') }}</h4>
<p class="text text-secondary">{{ $homepage->copy('step_three_body') }}</p>
</div>
<div class="bot">
<div class="time fw-semibold">STEP 03</div>
<div class="number">
<span class="text-neutral-400">03</span>
<span class="text-neutral-200">/03</span>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="section-faqs flat-spacing pt-0" id="faqs">
<div class="container">
<div class="heading-section center mb-64">
<div class="heading-sub fw-semibold effectFade fadeUp">{{ $homepage->copy('faq_label') }}</div>
<div class="heading-title text-gradient-3 effectFade fadeRotateX">{{ $homepage->copy('faq_heading') }}</div>
</div>
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="accordion-asked" id="accordion-asked">
<div class="accordion-asked-item effectFade fadeRotateX">
<div class="accordion-asked-title" id="asked1">
<button aria-controls="collapse1" aria-expanded="true" class="accordion-button text-body-1 fw-semibold" data-bs-target="#collapse1" data-bs-toggle="collapse" type="button">{{ $homepage->copy('faq_one_question') }}<span class="right-icon"></span></button>
</div>
<div aria-labelledby="asked1" class="accordion-collapse collapse show" data-bs-parent="#accordion-asked" id="collapse1" role="region">
<div class="accordion-body">{{ $homepage->copy('faq_one_answer') }}</div>
</div>
</div>
<div class="accordion-asked-item effectFade fadeRotateX" data-delay="0.1">
<div class="accordion-asked-title" id="asked2">
<button aria-controls="collapse2" aria-expanded="false" class="accordion-button text-body-1 fw-semibold collapsed" data-bs-target="#collapse2" data-bs-toggle="collapse" type="button">{{ $homepage->copy('faq_two_question') }}<span class="right-icon"></span></button>
</div>
<div aria-labelledby="asked2" class="accordion-collapse collapse" data-bs-parent="#accordion-asked" id="collapse2" role="region">
<div class="accordion-body">{{ $homepage->copy('faq_two_answer') }}</div>
</div>
</div>
<div class="accordion-asked-item effectFade fadeRotateX" data-delay="0.2">
<div class="accordion-asked-title" id="asked3">
<button aria-controls="collapse3" aria-expanded="false" class="accordion-button text-body-1 fw-semibold collapsed" data-bs-target="#collapse3" data-bs-toggle="collapse" type="button">{{ $homepage->copy('faq_three_question') }}<span class="right-icon"></span></button>
</div>
<div aria-labelledby="asked3" class="accordion-collapse collapse" data-bs-parent="#accordion-asked" id="collapse3" role="region">
<div class="accordion-body">{{ $homepage->copy('faq_three_answer') }}</div>
</div>
</div>
<div class="accordion-asked-item effectFade fadeRotateX" data-delay="0.3">
<div class="accordion-asked-title" id="asked4">
<button aria-controls="collapse4" aria-expanded="false" class="accordion-button text-body-1 fw-semibold collapsed" data-bs-target="#collapse4" data-bs-toggle="collapse" type="button">{{ $homepage->copy('faq_four_question') }}<span class="right-icon"></span></button>
</div>
<div aria-labelledby="asked4" class="accordion-collapse collapse" data-bs-parent="#accordion-asked" id="collapse4" role="region">
<div class="accordion-body">{{ $homepage->copy('faq_four_answer') }}</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<footer id="contact">
<div class="footer-image">
<span class="scope-footer-wordmark">SecureScope</span>
</div>
<div class="container">
<div class="footer-content">
<a class="footer-logo" href="{{ route('home') }}">
@if($siteLogoUrl)<img class="scope-custom-logo" src="{{ $siteLogoUrl }}" alt="SecureScope">@else<span class="scope-footer-brand">SecureScope</span>@endif
</a>
<div class="title h6 fw-semibold">{{ $homepage->copy('footer_heading') }}</div>
<div class="text">{{ $homepage->copy('footer_body') }}</div>

</div>
<div class="footer-bottom">
<ul class="footer-links d-flex gap-24 align-items-center"><li><a class="fw-semibold link-underline link1" href="#about">About</a></li><li><a class="fw-semibold link-underline link1" href="#features">Features</a></li><li><a class="fw-semibold link-underline link1" href="#faqs">FAQs</a></li></ul>
<p class="text-secondary coppy-rights text-center">© {{ date('Y') }} SecureScope</p>
<a class="action-go-top d-flex gap-8 align-items-center justify-content-end link1" href="#top">
<span class="fw-semibold">Back to top</span>
<i class="icon icon-long-arrow-alt-up-solid fs-20"></i>
</a>
</div>
</div>
</footer>
</main>
@endsection
