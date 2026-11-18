<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FindingController;
use App\Http\Controllers\ScanController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Everything in this group needs a logged-in user.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Uploads and scans
    Route::get('/scans', [ScanController::class, 'index'])->name('scans.index');
    Route::get('/scans/create', [ScanController::class, 'create'])->name('scans.create');
    Route::post('/scans', [ScanController::class, 'store'])
        ->middleware('throttle:10,1') // at most 10 uploads per minute
        ->name('scans.store');
    Route::get('/scans/{scan}', [ScanController::class, 'show'])->name('scans.show');
    Route::delete('/scans/{scan}', [ScanController::class, 'destroy'])->name('scans.destroy');

    // Findings
    Route::get('/findings', [FindingController::class, 'index'])->name('findings.index');
    Route::patch('/findings/{finding}', [FindingController::class, 'update'])->name('findings.update');
});

/*
|--------------------------------------------------------------------------
| TEMPORARY development login
|--------------------------------------------------------------------------
| Victoria is building the real registration and login. Until that is
| merged, this logs you in as a test user so the pages above can be used.
| It only exists on a developer's own machine (APP_ENV=local).
| DELETE THIS BLOCK when the real /login route is added.
*/
if (app()->environment('local', 'testing')) {
    Route::get('/login', function () {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password']
        );

        Auth::login($user);

        return redirect()->route('dashboard');
    })->name('login');
}
