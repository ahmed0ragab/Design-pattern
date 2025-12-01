<?php

namespace App\Providers;

use App\Commands\CommandInvoker;
use App\Services\DocumentManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
public function register(): void {
    $this->app->singleton(DocumentManager::class, fn () => new DocumentManager());
}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
