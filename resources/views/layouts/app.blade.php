<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SecureScope') · Security workspace</title>
    <link rel="icon" href="{{ $siteFaviconUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('adminhmd/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/scans.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar-reference.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
<div class="app-shell">
    <button class="sidebar-backdrop" aria-label="Close navigation" tabindex="-1" hidden></button>
    <aside class="sidebar" id="workspace-sidebar" aria-label="Main navigation">
        <div class="sidebar-brand-row">
            <a class="sidebar-brand {{ $siteLogoUrl ? 'has-custom-logo' : '' }}" href="{{ route('dashboard') }}">
                @if($siteLogoUrl)
                    <img class="system-logo" src="{{ $siteLogoUrl }}" alt="SecureScope">
                @else
                    <span class="brand-glyph"><i class="bi bi-shield-check" aria-hidden="true"></i></span><span><strong>Secure<span>Scope</span></strong><small>Security workspace</small></span>
                @endif
            </a>
            <button type="button" class="sidebar-close" aria-label="Close navigation"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
        </div>
        <div class="sidebar-profile">
            <div class="profile-mark">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="sidebar-profile-copy"><strong>{{ auth()->user()->name }}</strong><small>Signed in to your workspace</small></div>
        </div>
        <div class="sidebar-scroll">
            @php
                $navigation = [
                    'Workspace' => [
                        ['dashboard', 'Dashboard', 'grid-1x2', ['dashboard']],
                        ['scans.create', 'New scan', 'plus-square', ['scans.create']],
                        ['scans.index', 'Scan history', 'clock-history', ['scans.index', 'scans.show']],
                        ['findings.index', 'Findings', 'shield-exclamation', ['findings.*']],
                    ],
                    'Website' => [
                        ...(auth()->user()->can('manage-website') ? [
                            ['homepage.edit', 'Homepage content', 'window', ['homepage.*']],
                            ['branding.edit', 'System branding', 'palette', ['branding.*']],
                        ] : []),
                        ['home', 'View homepage', 'box-arrow-up-right', []],
                    ],
                    'Security' => [
                        ['events.index', 'Activity log', 'activity', ['events.*']],
                        ['alerts.index', 'Alerts', 'bell', ['alerts.*']],
                    ],
                ];
            @endphp
            @foreach($navigation as $group => $items)
            <div class="sidebar-group">
                <div class="sidebar-caption"><i aria-hidden="true"></i>{{ $group }}</div>
                <nav class="sidebar__nav" aria-label="{{ $group }}">
                    @foreach($items as [$route, $label, $icon, $patterns])
                    @php($active = count($patterns) && request()->routeIs(...$patterns))
                    <a href="{{ route($route) }}" class="nav-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif @if($route === 'home') target="_blank" rel="noopener" @endif>
                        <span class="nav-icon"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span><span>{{ $label }}</span>
                    </a>
                    @endforeach
                </nav>
            </div>
            @endforeach
        </div>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="sidebar-logout" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Log out</span><i class="bi bi-arrow-right-short logout-arrow" aria-hidden="true"></i></button></form>
            <p>SecureScope <span>PHP source analysis</span></p>
        </div>
    </aside>
    <div class="main">
        <header class="topbar">
            <button class="sidebar-toggle" type="button" aria-controls="workspace-sidebar" aria-expanded="false" aria-label="Open navigation"><i class="bi bi-list" aria-hidden="true"></i></button>
            <div class="topbar-heading"><span class="topbar-kicker">SECURESCOPE / WORKSPACE</span><h1 class="topbar__title">@yield('title', 'Dashboard')</h1></div>
            <div class="topbar-actions"><a class="topbar-home" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-globe2" aria-hidden="true"></i> View website <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a><span class="topbar-divider"></span><div class="user user--compact"><div class="user__avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div><span class="user__name">{{ auth()->user()->name }}</span></div></div>
        </header>
        <main class="content">
            @include('partials.errors')
            @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/sidebar.js') }}" defer></script>
@stack('scripts')
</body>
</html>
