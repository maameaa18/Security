@extends('layouts.account')
@section('title', 'Sign in')
@section('content')
<section class="card narrow">
    <h1>Welcome back</h1>
    <p class="muted">Sign in to your SecureScope account.</p>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required autocomplete="username" autofocus>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <button type="submit">Sign in</button>
    </form>
    <p class="muted">New here? <a href="{{ route('register') }}">Create an account</a>.</p>
</section>
@endsection
