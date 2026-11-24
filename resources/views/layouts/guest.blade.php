<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>@yield('title', 'SecureScope') · SecureScope</title><link rel="icon" href="{{ $siteFaviconUrl }}"><link rel="stylesheet" href="{{ asset('css/app.css') }}"><link rel="stylesheet" href="{{ asset('css/scans.css') }}"></head>
<body class="guest-body"><header class="guest-header"><a class="brand" href="{{ route('home') }}">
@if($siteLogoUrl)
<img src="{{ $siteLogoUrl }}" alt="SecureScope" style="max-width:190px;max-height:48px;object-fit:contain">
@else
SecureScope
@endif
</a><a href="{{ route('home') }}">Back to homepage</a></header><main class="guest-main">@yield('content')</main></body></html>
