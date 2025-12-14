<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservasi;
use App\Models\Kamar;
use Carbon\Carbon;

class AutoCompleteReservasi extends Command
{
    protected $signature = 'reservasi:auto-complete {--dry-run : Tampilkan hasil tanpa melakukan perubahan}';

    protected $description = 'Menandai reservasi yang sudah lewat tanggal check-out menjadi completed dan mengosongkan kamar';

    public function handle(): int
    {
        $today = Carbon::today();

        $query = Reservasi::query()
            ->whereDate('tanggal_check_out', '<', $today)
            ->whereNotIn('status_reservasi', ['completed', 'cancelled']);

        $count = $query->count();
        if ($count === 0) {
            $this->info('Tidak ada reservasi yang perlu di-complete.');
            return self::SUCCESS;
        }

        $this->info("Menemukan {$count} reservasi untuk diproses");

        $dryRun = (bool) $this->option('dry-run');

        $query->chunkById(100, function ($batch) use ($dryRun) {
            foreach ($batch as $reservasi) {
                $this->line("- Reservasi {$reservasi->id} ({$reservasi->kode_reservasi})");
                if ($dryRun) {
                    continue;
                }

                // Update status reservasi
                $reservasi->update(['status_reservasi' => 'completed']);

                // Kosongkan kamar terkait
                if ($reservasi->kamar_id) {
                    Kamar::where('id', $reservasi->kamar_id)->update(['status' => 'tersedia']);
                }
            }
        });

        if ($dryRun) {
            $this->info('Dry run selesai. Tidak ada perubahan yang disimpan.');
        } else {
            $this->info('Reservasi yang memenuhi kriteria telah di-complete dan kamar dikosongkan.');
        }

        return self::SUCCESS;
    }
}
