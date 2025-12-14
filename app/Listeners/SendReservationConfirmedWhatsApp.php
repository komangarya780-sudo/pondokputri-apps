<?php

namespace App\Listeners;

use App\Events\ReservationConfirmed;
use App\Services\WhatsappNotificationService;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class SendReservationConfirmedWhatsApp implements ShouldHandleEventsAfterCommit
{
    public function __construct(private WhatsappNotificationService $wa)
    {
    }

    public function handle(ReservationConfirmed $event): void
    {
        $reservasi = $event->reservasi->loadMissing(['pelanggan.user']);

        $userName = $reservasi->pelanggan?->user?->name ?? 'Pelanggan Pondok Putri';
        $toPhone = $reservasi->pelanggan?->telepon;
        if (!$toPhone) {
            return;
        }

        $message = "Halo {$userName}! \ud83c\udf89 Booking kamu di Pondok Putri sudah kami konfirmasi. " .
            "Kami akan segera menghubungimu untuk detail selanjutnya. Terima kasih sudah memilih Pondok Putri \ud83d\udc95";

        $this->wa->sendMessage($toPhone, $message);
    }
}

