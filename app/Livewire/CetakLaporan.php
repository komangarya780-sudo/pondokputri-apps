<?php

namespace App\Livewire;

use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CetakLaporan extends Component
{
    #[Url]
    public string $filterMode = 'date_range';

    #[Url]
    public ?string $startDate = null;

    #[Url]
    public ?string $endDate = null;

    #[Url]
    public ?int $filterMonth = null;

    #[Url]
    public ?int $filterYear = null;

    #[Url]
    public ?int $filterYearOnly = null;

    public function mount(): void
    {
        $today = Carbon::today();

        $this->startDate ??= $today->copy()->startOfMonth()->toDateString();
        $this->endDate ??= $today->copy()->endOfMonth()->toDateString();
        $this->filterMonth ??= (int) $today->format('m');
        $this->filterYear ??= (int) $today->format('Y');
        $this->filterYearOnly ??= (int) $today->format('Y');
    }

    public function updatedFilterMode(): void
    {
        $today = Carbon::today();

        $this->startDate = $today->copy()->startOfMonth()->toDateString();
        $this->endDate = $today->copy()->endOfMonth()->toDateString();
        $this->filterMonth = (int) $today->format('m');
        $this->filterYear = (int) $today->format('Y');
        $this->filterYearOnly = (int) $today->format('Y');
    }

    public function render()
    {
        $bookings = $this->bookings;
        $totalPendapatan = $bookings->sum('total_harga');

        return view('livewire.cetak-laporan', [
            'bookings' => $bookings,
            'totalPendapatan' => $totalPendapatan,
            'filterSummary' => $this->filterSummary(),
        ])->layout('components.layouts.admin');
    }

    public function downloadPdf(): ?StreamedResponse
    {
        $bookings = $this->bookings;

        if ($bookings->isEmpty()) {
            session()->flash('error', 'Tidak ada data untuk diunduh dengan filter saat ini.');
            return null;
        }

        $meta = [
            'generated_at' => Carbon::now()->translatedFormat('d F Y H:i'),
            'filter' => $this->filterSummary(),
            'total' => $bookings->sum('total_harga'),
        ];

        $pdf = Pdf::loadView('laporan.booking', [
            'bookings' => $bookings,
            'meta' => $meta,
        ])->setPaper('a4', 'landscape');

        $fileName = 'laporan-reservasi-' . Carbon::now()->format('Ymd-His') . '.pdf';

        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    #[Computed]
    public function bookings(): Collection
    {
        $query = Reservasi::query()
            ->with(['pelanggan.user', 'kamar.tipeKamar'])
            ->orderBy('tanggal_check_in');

        if ($this->filterMode === 'date_range' && $this->startDate && $this->endDate) {
            $start = Carbon::parse($this->startDate)->startOfDay();
            $end = Carbon::parse($this->endDate)->endOfDay();

            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }

            $query->whereBetween('tanggal_check_in', [$start, $end]);
        }

        if ($this->filterMode === 'month' && $this->filterMonth && $this->filterYear) {
            $query->whereMonth('tanggal_check_in', $this->filterMonth)
                ->whereYear('tanggal_check_in', $this->filterYear);
        }

        if ($this->filterMode === 'year' && $this->filterYearOnly) {
            $query->whereYear('tanggal_check_in', $this->filterYearOnly);
        }

        return $query->get();
    }

    protected function filterSummary(): string
    {
        return match ($this->filterMode) {
            'date_range' => sprintf(
                'Rentang tanggal %s s/d %s',
                $this->startDate ? Carbon::parse($this->startDate)->translatedFormat('d F Y') : '-',
                $this->endDate ? Carbon::parse($this->endDate)->translatedFormat('d F Y') : '-'
            ),
            'month' => sprintf(
                'Bulan %s %s',
                $this->filterMonth
                    ? Carbon::createFromDate(null, $this->filterMonth, 1)->translatedFormat('F')
                    : '-',
                $this->filterYear ?? '-'
            ),
            'year' => sprintf('Tahun %s', $this->filterYearOnly ?? '-'),
            default => 'Semua rentang',
        };
    }
}
