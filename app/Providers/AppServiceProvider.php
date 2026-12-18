<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\DefaultRiskScoreCalculator;
use App\Services\RiskScoreCalculator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RiskScoreCalculator::class,DefaultRiskScoreCalculator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
