@extends('layouts.account')
@section('title', 'My profile')
@section('content')
<h1>My profile</h1>
<section class="card">
    <h2>Account details</h2>
    <p class="muted">Email: {{ auth()->user()->email }} · Role: {{ auth()->user()->role }}</p>
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PATCH')
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" maxlength="255" required autocomplete="name">
        <button type="submit">Save profile</button>
    </form>
</section>
<section class="card">
    <h2>Change password</h2>
    <p class="muted">Use at least 12 characters. You will sign in again after changing your password.</p>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf @method('PUT')
        <label for="current_password">Current password</label>
        <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
        <label for="password">New password</label>
        <input id="password" name="password" type="password" minlength="12" required autocomplete="new-password">
        <label for="password_confirmation">Confirm new password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" required autocomplete="new-password">
        <button type="submit">Change password</button>
    </form>
</section>
@endsection
