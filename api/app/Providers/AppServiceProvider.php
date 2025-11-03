<?php

namespace App\Providers;

use App\Repositories\CheckoutRepository;
use App\Repositories\CheckoutRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CheckoutRepositoryInterface::class,
            CheckoutRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
