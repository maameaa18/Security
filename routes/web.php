<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FindingController;
use App\Http\Controllers\HomepageContentController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SecurityController;
use App\Models\HomepageContent;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['homepage' => HomepageContent::query()->firstOrCreate(['id' => 1])->refresh()]);
})->name('home');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/scans', [ScanController::class, 'index'])->name('scans.index');
    Route::get('/scans/create', [ScanController::class, 'create'])->name('scans.create');
    Route::post('/scans', [ScanController::class, 'store'])->middleware('throttle:10,1')->name('scans.store');
    Route::get('/scans/{scan}', [ScanController::class, 'show'])->name('scans.show');
    Route::post('/scans/{scan}/retry', [ScanController::class, 'retry'])->middleware('throttle:10,1')->name('scans.retry');
    Route::delete('/scans/{scan}', [ScanController::class, 'destroy'])->name('scans.destroy');
    Route::get('/findings', [FindingController::class, 'index'])->name('findings.index');
    Route::patch('/findings/{finding}', [FindingController::class, 'update'])->name('findings.update');
    Route::get('/security-events', [SecurityController::class, 'events'])->name('events.index');
    Route::get('/alerts', [SecurityController::class, 'alerts'])->name('alerts.index');
    Route::patch('/alerts/{alert}', [SecurityController::class, 'update'])->name('alerts.update');
    Route::middleware('can:manage-website')->group(function () {
        Route::get('/homepage-content', [HomepageContentController::class, 'edit'])->name('homepage.edit');
        Route::put('/homepage-content', [HomepageContentController::class, 'update'])->name('homepage.update');
        Route::get('/branding', [BrandingController::class, 'edit'])->name('branding.edit');
        Route::put('/branding', [BrandingController::class, 'update'])->name('branding.update');
        Route::put('/branding/login-image', [BrandingController::class, 'updateLoginImage'])->name('branding.login-image.update');
    });
});
