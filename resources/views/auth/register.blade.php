@extends('layouts.guest')
@section('title', 'Create account')
@section('content')
<section class="auth-card card">
    <p class="eyebrow">START WITH SAFER CODE</p>
    <h1>Create your account</h1>
    <p class="muted">Keep your scans and findings in one private workspace.</p>
    @include('partials.errors')
    <form class="form auth-form" method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Your name</label>
        <input id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required autofocus>
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" minlength="12" autocomplete="new-password" aria-describedby="password-help" required>
        <p class="muted" id="password-help">At least 12 characters, including a letter and a number.</p>
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        <button class="btn" type="submit">Create account</button>
    </form>
    <p class="auth-switch">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</section>
@endsection

