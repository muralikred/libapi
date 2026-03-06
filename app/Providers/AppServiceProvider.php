<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Contracts\BookRepositoryInterface::class, \App\Repositories\BookRepository::class);
        $this->app->bind(\App\Contracts\BookServiceInterface::class, \App\Services\BookService::class);
        $this->app->bind(\App\Contracts\AuthServiceInterface::class, \App\Services\AuthService::class);
        $this->app->bind(\App\Contracts\BorrowRepositoryInterface::class, \App\Repositories\BorrowRepository::class);
        $this->app->bind(\App\Contracts\BorrowServiceInterface::class, \App\Services\BorrowService::class);

        // Member Management Bindings
        $this->app->bind(\App\Contracts\MemberRepositoryInterface::class, \App\Repositories\MemberRepository::class);
        $this->app->bind(\App\Contracts\MemberServiceInterface::class, \App\Services\MemberService::class);

        // Media Management Bindings
        $this->app->bind(\App\Contracts\MediaRepositoryInterface::class, \App\Repositories\MediaRepository::class);
        $this->app->bind(\App\Contracts\MediaServiceInterface::class, \App\Services\MediaService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
