<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SecureScope')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/scans.css') }}">
</head>
<body>

    <div class="app">

        <aside class="sidebar">
            <div class="sidebar__brand">SecureScope</div>

            <nav class="sidebar__nav">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('scans.create') }}" class="nav-link {{ request()->routeIs('scans.create') ? 'active' : '' }}">Upload</a>
                <a href="{{ route('scans.index') }}" class="nav-link {{ request()->routeIs('scans.index', 'scans.show') ? 'active' : '' }}">Scan History</a>
                <a href="{{ route('findings.index') }}" class="nav-link {{ request()->routeIs('findings.*') ? 'active' : '' }}">Findings</a>
                <a href="#" class="nav-link">Security Events</a>
                <a href="#" class="nav-link">Alerts</a>
            </nav>
        </aside>

        <div class="main">
            <header class="topbar">
    <h1 class="topbar__title">@yield('title', 'SecureScope')</h1>

    {{-- SAMPLE DATA: replace with the logged-in user once login is ready --}}
    <div class="user">
        <div class="user__avatar">A</div>
        <span class="user__name">Araba</span>
    </div>
</header>

            <main class="content">
                @if (session('status'))
                    <div class="notice">{{ session('status') }}</div>
                @endif

                @yield('content')
            </main>
        </div>

    </div>

</body>
</html>
