@extends('layouts.account')
@section('title', 'Create account')
@section('content')
<section class="card narrow">
    <h1>Create your account</h1>
    <p class="muted">Get started with your application security workspace.</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name') }}" maxlength="255" required autocomplete="name" autofocus>
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required autocomplete="username">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" minlength="12" required autocomplete="new-password" aria-describedby="password-hint">
        <small id="password-hint" class="muted">Use at least 12 characters. A long, unique passphrase works well.</small>
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" required autocomplete="new-password">
        <button type="submit">Create account</button>
    </form>
    <p class="muted">Already registered? <a href="{{ route('login') }}">Sign in</a>.</p>
</section>
@endsection
