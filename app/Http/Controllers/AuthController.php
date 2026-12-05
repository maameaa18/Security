<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
       'email' => [
    'required',
    'email:rfc',
    'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
    'max:255',
    'unique:users,email',
],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ]);
        $user = DB::transaction(function () use ($data, $request) {
            $user = User::create($data);
            $user->securityEvents()->create(['event_type' => 'Account created', 'ip_address' => $request->ip()]);

            return $user;
        });
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Welcome to SecureScope. Upload your first PHP file to get started.');
    }

    public function login(Request $request)
    {
       $credentials = $request->validate([
    'email' => [
        'required',
        'email:rfc',
        'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
        'max:255',
    ],
    'password' => ['required', 'string'],
]);
        $credentials['email'] = strtolower(trim($credentials['email']));
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'The email or password is incorrect.']);
        }
        $request->session()->regenerate();
        $request->user()->securityEvents()->create(['event_type' => 'Signed in', 'ip_address' => $request->ip()]);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        $request->user()->securityEvents()->create(['event_type' => 'Signed out', 'ip_address' => $request->ip()]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
