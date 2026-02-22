<?php

namespace App\Providers;

use App\Repositories\Contracts\Core\Auth\AuthRepositoryInterface;
use App\Repositories\Eloquent\Core\Auth\AuthRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            AuthRepositoryInterface::class, AuthRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
