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
                <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">My profile</a>
                @can('manage-users')
                    <a href="{{ route('admin.users.index') }}" class="nav-link">Users</a>
                @endcan
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link" style="background:transparent;border:0;font:inherit;cursor:pointer;width:100%;text-align:left">Sign out</button>
                </form>
            </nav>
        </aside>

        <div class="main">
            <header class="topbar">
                <h1 class="topbar__title">@yield('title', 'SecureScope')</h1>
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
