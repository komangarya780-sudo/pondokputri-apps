<?php

namespace App\Events;

use App\Models\Reservasi;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Reservasi $reservasi)
    {
        //
    }
}

