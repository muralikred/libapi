<?php

namespace App\Providers;

use App\Contracts\AuthServiceInterface;
use App\Services\AuthService;
use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Contracts\AuthServiceInterface::class, \App\Services\AuthService::class);
        $this->app->bind(\App\Contracts\BookRepositoryInterface::class, \App\Repositories\BookRepository::class);
        $this->app->bind(\App\Contracts\BookServiceInterface::class, \App\Services\BookService::class);
        $this->app->bind(\App\Contracts\BorrowRepositoryInterface::class, \App\Repositories\BorrowRepository::class);
        $this->app->bind(\App\Contracts\BorrowServiceInterface::class, \App\Services\BorrowService::class);

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
