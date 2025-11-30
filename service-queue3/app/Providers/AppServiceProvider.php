<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Domain\Ticket\Repositories\TicketRepositoryInterface;
use App\Infrastructure\Ticket\Repositories\EloquentTicketRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            TicketRepositoryInterface::class,
            EloquentTicketRepository::class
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
