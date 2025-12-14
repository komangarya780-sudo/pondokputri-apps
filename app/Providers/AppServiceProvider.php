<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\ReservationCreated;
use App\Listeners\SendReservationWhatsApp;
use App\Events\ReservationConfirmed;
use App\Listeners\SendReservationConfirmedWhatsApp;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register event listeners
        Event::listen(ReservationCreated::class, SendReservationWhatsApp::class);
        Event::listen(ReservationConfirmed::class, SendReservationConfirmedWhatsApp::class);
    }
}
