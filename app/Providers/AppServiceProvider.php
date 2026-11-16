<?php

namespace App\Providers;

use App\Contracts\Analyzer;
use App\Services\PlaceholderAnalyzer;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Which analyzer the scan workflow uses. When David's analyzer is
        // ready, swap PlaceholderAnalyzer for his class on this one line.
        $this->app->bind(Analyzer::class, PlaceholderAnalyzer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
