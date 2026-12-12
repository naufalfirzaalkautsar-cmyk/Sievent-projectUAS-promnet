<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    public function register(): void
    {
            if (class_exists(\Illuminate\Foundation\Console\ServeCommand::class)) {
        \Illuminate\Foundation\Console\ServeCommand::$passthroughVariables[] = 'SystemRoot';
        }

    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');
    }
}
