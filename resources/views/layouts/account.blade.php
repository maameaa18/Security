<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Account') · SecureScope</title>
    <style>
        :root{font-family:system-ui,sans-serif;color:#142a3d;background:#edf3f7;color-scheme:light}
        *{box-sizing:border-box}body{margin:0}header{background:#102b40;color:white;padding:20px max(24px,calc((100vw - 1000px)/2));display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap}
        header a{color:white;text-decoration:none}nav{display:flex;gap:18px;align-items:center;flex-wrap:wrap}.brand{font-weight:750;font-size:1.3rem}main{max-width:1000px;margin:40px auto;padding:0 24px}h1{font-size:2rem;margin-top:0}h2{font-size:1.3rem}.card{background:white;border:1px solid #cedce6;border-radius:14px;padding:28px;margin-bottom:24px}.narrow{max-width:520px;margin:auto}.muted{color:#536779;line-height:1.6}label{display:block;font-weight:600;margin:18px 0 7px}input{width:100%;padding:12px;border:1px solid #8c9fad;border-radius:6px;font:inherit}input:focus-visible,button:focus-visible,a:focus-visible{outline:3px solid #51b7dc;outline-offset:3px}button,.button{display:inline-block;background:#146486;color:white;border:0;border-radius:6px;padding:11px 18px;font:inherit;font-weight:600;cursor:pointer;text-decoration:none}form button{margin-top:20px}header form button{margin:0;background:#284b63}.notice{padding:16px 20px;background:#e2f5ed;border:1px solid #559c7c;border-radius:8px;margin-bottom:20px}.errors{background:#fff0ed;border-color:#c97964}a{color:#125e86}table{width:100%;border-collapse:collapse;text-align:left}th,td{padding:14px 10px;border-bottom:1px solid #dce5ec}td form button{margin:0}.table-wrap{overflow:auto}.badge{font-size:.85rem;background:#e6eef4;padding:4px 8px;border-radius:5px}footer{color:#536779;max-width:1000px;margin:30px auto;padding:0 24px;font-size:.9rem}ul{line-height:1.8}.pagination{margin-top:20px;display:flex;gap:18px;align-items:center}
    </style>
</head>
<body>
<header>
    <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">SecureScope</a>
    <nav aria-label="Account navigation">
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('profile.edit') }}">My profile</a>
            @can('manage-users')<a href="{{ route('admin.users.index') }}">Users</a>@endcan
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
        @else
            <a href="{{ route('login') }}">Sign in</a>
            <a href="{{ route('register') }}">Create account</a>
        @endauth
    </nav>
</header>
<main>
    @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())
        <div class="notice errors" role="alert"><strong>Please check the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
<footer>SecureScope · Application security workspace</footer>
</body>
</html>
