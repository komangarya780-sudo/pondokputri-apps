<div class="px-4 py-6 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col gap-2">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Cetak Laporan Reservasi</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            Gunakan filter di bawah ini untuk menampilkan data reservasi sesuai kebutuhan, lalu unduh laporan dalam format PDF.
        </p>
    </div>

    @if (session()->has('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/60 dark:text-red-200">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <div class="h-full rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Filter Laporan</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih salah satu metode filter berikut.</p>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Mode Filter</label>
                        <select wire:model.live="filterMode"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100">
                            <option value="date_range">Rentang Tanggal</option>
                            <option value="month">Per Bulan</option>
                            <option value="year">Per Tahun</option>
                        </select>
                    </div>

                    @if ($filterMode === 'date_range')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Mulai</label>
                                <input type="date" wire:model.live="startDate"
                                    class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100" />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Selesai</label>
                                <input type="date" wire:model.live="endDate"
                                    class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100" />
                            </div>
                        </div>
                    @elseif ($filterMode === 'month')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Bulan</label>
                                <select wire:model.live="filterMonth"
                                    class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100">
                                    @foreach (range(1, 12) as $monthNumber)
                                        <option value="{{ $monthNumber }}">{{ \Illuminate\Support\Carbon::createFromDate(null, $monthNumber, 1)->translatedFormat('F') }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Tahun</label>
                                <input type="number" min="2000" max="2100" wire:model.live="filterYear"
                                    class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100" />
                            </div>
                        </div>
                    @elseif ($filterMode === 'year')
                        <div>
                            <label class="text-sm font-medium text-gray-700 dark:text-gray-200">Tahun</label>
                            <input type="number" min="2000" max="2100" wire:model.live="filterYearOnly"
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-100" />
                        </div>
                    @endif

                    <div class="flex items-center justify-between rounded-lg bg-blue-50 px-3 py-2 text-xs text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">
                        <span>Filter aktif:</span>
                        <span class="font-medium">{{ $filterSummary }}</span>
                    </div>

                    <button type="button" wire:click="downloadPdf"
                        @if ($bookings->isEmpty()) disabled @endif
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400 dark:bg-blue-500 dark:hover:bg-blue-600">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M5 2a1 1 0 011-1h8a1 1 0 011 1v5a1 1 0 102 0V2a3 3 0 00-3-3H6a3 3 0 00-3 3v5a1 1 0 102 0V2zm3.293 8.293a1 1 0 011.414 0L11 11.586V7a1 1 0 112 0v4.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414zM5 15a1 1 0 100 2h10a1 1 0 100-2H5z"
                                clip-rule="evenodd" />
                        </svg>
                        Download PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Ringkasan Data</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $filterSummary }}</p>
                    </div>
                    <div class="rounded-lg bg-blue-50 px-4 py-2 text-right text-sm text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">
                        <p class="font-medium">Total Pendapatan</p>
                        <p class="text-lg font-semibold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-800">
                    <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-950">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">#</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Nama Tamu</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Kamar</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Durasi Menginap</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-800 dark:bg-gray-900">
                            @forelse ($bookings as $index => $booking)
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-800/60">
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-gray-900 dark:text-gray-100">
                                                {{ $booking->pelanggan->nama_lengkap ?? $booking->pelanggan->user->name ?? 'Tidak diketahui' }}
                                            </span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Kode: {{ $booking->kode_reservasi }}</span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ \Illuminate\Support\Carbon::parse($booking->tanggal_check_in)->translatedFormat('d M Y') }}
                                                -
                                                {{ \Illuminate\Support\Carbon::parse($booking->tanggal_check_out)->translatedFormat('d M Y') }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">
                                        <span class="font-medium">{{ $booking->kamar->nomor_kamar ?? '-' }}</span>
                                        <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $booking->kamar->tipeKamar->nama_tipe ?? '' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">
                                        {{ $booking->durasi ?? \Illuminate\Support\Carbon::parse($booking->tanggal_check_in)->diffInDays(\Illuminate\Support\Carbon::parse($booking->tanggal_check_out)) }} malam
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Tidak ada data yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
