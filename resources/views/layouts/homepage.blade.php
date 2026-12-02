<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $homepage->hero_body }}">
    <title>@yield('title', 'SecureScope')</title>
    <link rel="icon" href="{{ $siteFaviconUrl }}">
    <link rel="stylesheet" href="{{ asset('aigocy/assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('aigocy/assets/icon/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('aigocy/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aigocy/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aigocy/assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aigocy-home.css') }}">
</head>
<body class="counter-scroll">
    @yield('content')
    <script src="{{ asset('aigocy/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('aigocy/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('aigocy/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('aigocy/assets/js/carousel.js') }}"></script>
    <script src="{{ asset('aigocy/assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('aigocy/assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('js/homepage.js') }}"></script>
</body>
</html>
