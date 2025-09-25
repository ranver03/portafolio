<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\demostration\user\domain\repositories\UserRepositoryInterface;
use Src\demostration\user\infrastructure\repositories\EloquentUserRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
