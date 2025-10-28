<?php

namespace App\Providers;

use App\Repositories\Implementation\ShortUrlRepository;
use App\Repositories\Interfaces\ShortUrlRepositoryInterface;
use Illuminate\Support\ServiceProvider;



class AppRepositoryProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ShortUrlRepositoryInterface::class, ShortUrlRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
    }
}
