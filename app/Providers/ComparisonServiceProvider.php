<?php

namespace App\Providers;

use App\Services\ComparisonService;
use Illuminate\Support\ServiceProvider;

class ComparisonServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(ComparisonService::class, fn () => new ComparisonService());
    }

    public function boot()
    {
        //
    }
}