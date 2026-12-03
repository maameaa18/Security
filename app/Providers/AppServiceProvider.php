<?php

namespace App\Providers;

use App\Contracts\Analyzer;
use App\Services\SemgrepAnalyzer;
use App\Models\HomepageContent;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Which analyzer the scan workflow uses. SemgrepAnalyzer is the real
        // one; PlaceholderAnalyzer can still be swapped in on this line.
        $this->app->bind(Analyzer::class, SemgrepAnalyzer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-website', fn (User $user): bool => $user->isAdministrator());

        View::composer(['layouts.app', 'layouts.homepage', 'layouts.guest', 'welcome', 'branding.edit', 'auth.login'], function ($view) {
            $branding = HomepageContent::query()->find(1);
            $path = $branding?->logo_path;
            $view->with('siteLogoUrl', $path ? asset('storage/'.$path) : null);
            $view->with('siteFaviconUrl', $path ? asset('storage/'.HomepageContent::faviconPath($path)) : asset('images/favicon.svg'));
            $view->with('loginImageUrl', $branding?->login_image_path ? asset('storage/'.$branding->login_image_path) : asset('images/security-workspace.jpg'));
        });
    }
}
