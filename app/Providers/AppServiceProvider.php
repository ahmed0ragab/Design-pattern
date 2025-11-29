<?php

namespace App\Providers;

use App\Commands\CommandInvoker;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
public function register(): void {
    // $this->app->scoped(CommandInvoker::class, fn() => new CommandInvoker());
}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
