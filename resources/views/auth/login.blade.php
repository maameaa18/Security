<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · SecureScope</title>
    <link rel="icon" href="{{ $siteFaviconUrl }}">
    <link rel="stylesheet" href="{{ asset('onj-login/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminhmd/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('onj-login/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login-reference.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="auth-body">
<main class="login-container">
    <section class="glass shadow">
        <div class="auth-layout">
            <aside class="auth-splash" style="--login-image:url('{{ $loginImageUrl }}')">
                <div class="auth-hue-overlay"></div>
                <div>
                    <a href="{{ route('home') }}" class="auth-badge mb-4 auth-home" aria-label="SecureScope homepage"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></a>
                    <a class="auth-brand" href="{{ route('home') }}" aria-label="SecureScope homepage"><img src="{{ $siteLogoUrl ?: asset('images/favicon.svg') }}" alt="SecureScope"></a>
                    <h1 class="auth-title-large">SecureScope</h1>
                    <p class="auth-subtitle-large">Security workspace</p>
                    <p class="auth-brand-copy mb-0">A clearer workspace for reviewing PHP code, understanding security findings, and tracking every fix.</p>
                </div>
                <div class="small text-white-50">Review code. Understand risk. Track the fix.</div>
            </aside>
            <div class="auth-content">
                <form id="loginForm" class="auth-form-wrap" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="auth-kicker"><i class="bi bi-shield-lock" aria-hidden="true"></i> Secure login</div>
                    <h2 class="auth-title">Sign in to SecureScope</h2>
                    <p class="auth-copy">Welcome back. Sign in to review your scans, investigate findings, and pick up where you left off.</p>
                    @if(session('status'))
                        <div class="alert alert-success" role="status">{{ session('status') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                    @endif
                    <div class="mb-3">
                        <label class="auth-label" for="email">Email address</label>
                        <div class="input-group input-group-alternative @error('email') has-error @enderror">
                            <span class="input-group-text"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="username" @error('email') aria-invalid="true" @enderror>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="auth-label" for="passwordField">Password</label>
                        <div class="input-group input-group-alternative @error('password') has-error @enderror">
                            <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                            <input id="passwordField" class="form-control" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password" @error('password') aria-invalid="true" @enderror>
                            <button type="button" id="togglePassword" class="btn btn-link px-2 text-decoration-none" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                        <p id="capsWarning" class="caps-warning mb-0" hidden>Caps Lock is on.</p>
                    </div>
                    <label class="auth-remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Keep me signed in</label>
                    <button id="loginBtn" class="btn btn-primary btn-login" type="submit">Sign in</button>
                    <div class="auth-register">New to SecureScope? <a href="{{ route('register') }}">Create an account</a></div>
                    <div class="auth-footer">Your security workspace, in one place.</div>
                    <a class="auth-back" href="{{ route('home') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to homepage</a>
                </form>
            </div>
        </div>
    </section>
</main>
<script src="{{ asset('js/login.js') }}" defer></script>
</body>
</html>
