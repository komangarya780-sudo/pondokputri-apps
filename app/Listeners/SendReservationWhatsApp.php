<?php

namespace App\Listeners;

use App\Events\ReservationCreated;
use App\Models\Kamar;
use App\Services\WhatsappNotificationService;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class SendReservationWhatsApp implements ShouldHandleEventsAfterCommit
{
    public function __construct(private WhatsappNotificationService $wa)
    {
    }

    public function handle(ReservationCreated $event): void
    {
        $reservasi = $event->reservasi->loadMissing(['kamar.tipeKamar', 'pelanggan.user']);

        $userName = $reservasi->pelanggan?->user?->name ?? 'Pelanggan Pondok Putri';
        $toPhone = $reservasi->pelanggan?->telepon;
        if (!$toPhone) {
            return; // no phone to send
        }

        $tipeKamar = $reservasi->kamar?->tipeKamar?->nama_tipe ?? '-';
        $durasiLabel = match ($reservasi->tipe_paket) {
            'harian' => 'Harian',
            'mingguan' => 'Mingguan',
            'bulanan' => 'Bulanan',
            default => ucfirst((string)$reservasi->tipe_paket),
        };
        $total = number_format((float)$reservasi->total_harga, 0, ',', '.');

        $bankName = config('services.whatsapp.bank_name');
        $bankAcc = config('services.whatsapp.bank_account');
        $bankHolder = config('services.whatsapp.bank_holder');

        $message = "Halo {$userName},\n".
            "Terima kasih telah melakukan reservasi di Pondok Putri.\n".
            "Berikut detail pesanan Anda:\n".
            "- Kamar: {$tipeKamar}\n".
            "- Durasi: {$durasiLabel} ({$reservasi->durasi})\n".
            "- Total: Rp {$total}\n\n".
            "Silakan transfer ke {$bankName}:\n".
            "No. Rek: {$bankAcc}\n".
            "a.n: {$bankHolder}\n\n".
            "Setelah transfer, mohon upload bukti pembayaran di menu Reservasi Saya.";

        $this->wa->sendMessage($toPhone, $message);
    }
}
