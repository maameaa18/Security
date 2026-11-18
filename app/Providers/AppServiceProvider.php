<?php

namespace App\Providers;

use App\Contracts\Analyzer;
use App\Services\SemgrepAnalyzer;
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
        //
    }
}
