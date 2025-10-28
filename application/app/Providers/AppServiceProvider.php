<?php

namespace App\Providers;

use App\Services\Implementation\ShortUrlService;
use App\Services\Interfaces\ShortUrlServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ShortUrlServiceInterface::class, ShortUrlService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
    }
}
