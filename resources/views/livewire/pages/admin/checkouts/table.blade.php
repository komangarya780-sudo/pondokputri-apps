<?php

use function Livewire\Volt\{ state, with, usesPagination };
use App\Models\Checkout;

usesPagination();

state([
    'search' => '',
    'statusFilter' => '',
]);

// Sync to URL to mirror other pages
state(['search'])->url();
state(['statusFilter'])->url();
state(['page' => 1])->url(as: 'p', history: true, keep: true);

$setStatus = function ($status) {
    $this->statusFilter = $status;
    $this->resetPage();
};

with(function () {
    $query = Checkout::with(['pelanggan.user', 'reservations']);

    if (!empty($this->search)) {
        $s = $this->search;
        $query->where(function ($q) use ($s) {
            $q->where('id', 'like', "%{$s}%")
              ->orWhere('total_amount', 'like', "%{$s}%")
              ->orWhereHas('pelanggan', function ($p) use ($s) {
                  $p->where('telepon', 'like', "%{$s}%")
                    ->orWhereHas('user', function ($u) use ($s) {
                        $u->where('name', 'like', "%{$s}%")
                          ->orWhere('email', 'like', "%{$s}%");
                    });
              });
        });
    }

    if (!empty($this->statusFilter)) {
        $status = strtolower($this->statusFilter);
        if (in_array($status, ['menunggu', 'pending'])) {
            $query->whereIn('status', ['menunggu', 'pending']);
        } else {
            $query->where('status', $status);
        }
    }

    $checkouts = $query->orderByDesc('created_at')->paginate(15);

    return compact('checkouts');
});

?>

<div>
    <!-- Search & Filter -->
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/5 via-purple-600/5 to-pink-600/5 rounded-3xl blur-3xl"></div>
            <div class="relative bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-3xl p-6 border border-white/30 dark:border-gray-700/50 shadow-2xl">
                <div class="flex flex-col lg:flex-row items-start lg:items-center lg:justify-between gap-6 w-full">
                    <!-- Search -->
                    <div class="flex-grow w-full">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input wire:model.live.debounce.300ms="search" type="text"
                                placeholder="Cari checkout (ID, pelanggan, email, total)..."
                                class="block w-full pl-14 pr-4 py-3 border-0 rounded-2xl bg-gray-50/80 dark:bg-gray-700/80 text-gray-900 dark:text-gray-100 placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:outline-none backdrop-blur-sm text-sm font-medium">
                        </div>
                    </div>

                    <!-- Status Filter Pills -->
                    <div class="flex gap-3 items-center lg:ml-4">
                        <button wire:click="setStatus('')" type="button"
                            class="group px-6 py-4 border border-gray-300/50 dark:border-gray-600/50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 text-gray-700 dark:text-gray-200 hover:from-gray-100 hover:to-gray-200 dark:hover:from-gray-600 dark:hover:to-gray-500 transition-all duration-300 backdrop-blur-sm font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-1 {{ !$statusFilter ? 'ring-2 ring-blue-500' : '' }}">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                                Semua
                            </span>
                        </button>
                        <button wire:click="setStatus('menunggu')" type="button"
                            class="group px-6 py-4 border border-gray-300/50 dark:border-gray-600/50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gradient-to-r from-yellow-50 to-amber-50 dark:from-yellow-900/20 dark:to-amber-900/20 text-yellow-700 dark:text-yellow-300 hover:from-yellow-100 hover:to-amber-100 dark:hover:from-yellow-800/30 dark:hover:to-amber-800/30 transition-all duration-300 backdrop-blur-sm font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-1 {{ $statusFilter === 'menunggu' ? 'ring-2 ring-blue-500' : '' }}">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Menunggu
                            </span>
                        </button>
                        <button wire:click="setStatus('terverifikasi')" type="button"
                            class="group px-6 py-4 border border-gray-300/50 dark:border-gray-600/50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 text-green-700 dark:text-green-300 hover:from-green-100 hover:to-emerald-100 dark:hover:from-green-800/30 dark:hover:to-emerald-800/30 transition-all duration-300 backdrop-blur-sm font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-1 {{ $statusFilter === 'terverifikasi' ? 'ring-2 ring-blue-500' : '' }}">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Terverifikasi
                            </span>
                        </button>
                        <button wire:click="setStatus('ditolak')" type="button"
                            class="group px-6 py-4 border border-gray-300/50 dark:border-gray-600/50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gradient-to-r from-red-50 to-pink-50 dark:from-red-900/20 dark:to-pink-900/20 text-red-700 dark:text-red-300 hover:from-red-100 hover:to-pink-100 dark:hover:from-red-800/30 dark:hover:to-pink-800/30 transition-all duration-300 backdrop-blur-sm font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-1 {{ $statusFilter === 'ditolak' ? 'ring-2 ring-blue-500' : '' }}">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Ditolak
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="relative bg-white/90 dark:bg-gray-800/90 shadow-2xl rounded-3xl overflow-hidden border border-white/30 dark:border-gray-700/50 backdrop-blur-xl">
        <table class="min-w-full divide-y divide-gray-200/50 dark:divide-gray-700/50">
            <thead class="bg-gradient-to-r from-gray-50/90 via-blue-50/50 to-purple-50/50 dark:from-gray-700/90 dark:via-blue-900/20 dark:to-purple-900/20">
                <tr>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Checkout</th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Total Dibayar</th>
                <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Reservasi</th>
                <th class="px-8 py-6 text-left text-sm font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Status</th>
                <th class="px-8 py-6"></th>
            </tr>
        </thead>
        <tbody class="bg-white/50 dark:bg-gray-800/50 divide-y divide-gray-200/30 dark:divide-gray-700/30">
            @forelse($checkouts as $checkout)
            <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-purple-50/50 dark:hover:from-blue-900/10 dark:hover:to-purple-900/10 transition-all duration-300">
                <td class="px-8 py-6 whitespace-nowrap text-sm text-gray-900 dark:text-white font-bold">#{{ $checkout->id }}</td>
                <td class="px-8 py-6 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                    {{ optional($checkout->pelanggan)->nama_lengkap ?? optional($checkout->pelanggan)->nama ?? '-' }}
                </td>
                <td class="px-8 py-6 whitespace-nowrap text-sm text-gray-900 dark:text-white font-bold">Rp {{ number_format($checkout->total_amount, 0, ',', '.') }}</td>
                <td class="px-8 py-6 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $checkout->reservations->count() }}</td>
                <td class="px-8 py-6 whitespace-nowrap text-sm">
                    @php $status = strtolower((string)$checkout->status); @endphp
                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-medium {{
                        in_array($status,['menunggu','pending'])
                            ? 'bg-gradient-to-r from-yellow-100 to-amber-100 text-yellow-700 dark:from-yellow-900/30 dark:to-amber-900/30 dark:text-yellow-300 border border-yellow-200/50 dark:border-yellow-700/50'
                            : ($status==='terverifikasi'
                                ? 'bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 dark:from-green-900/30 dark:to-emerald-900/30 dark:text-green-300 border border-green-200/50 dark:border-green-700/50'
                                : 'bg-gradient-to-r from-red-100 to-pink-100 text-red-700 dark:from-red-900/30 dark:to-pink-900/30 dark:text-red-300 border border-red-200/50 dark:border-red-700/50')
                    }}">
                        {{ $status==='pending' ? 'Menunggu' : ucfirst($status) }}
                    </span>
                </td>
                <td class="px-8 py-6 whitespace-nowrap text-right text-sm font-medium">
                    <a href="{{ route('admin.checkouts.show', $checkout) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 text-blue-600 hover:text-blue-800 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-300 dark:hover:text-blue-200 dark:hover:bg-blue-800/30 border border-blue-200/50 dark:border-blue-700/50 transition-colors duration-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-8 py-16 text-center">
                    <div class="mx-auto h-32 w-32 bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-600 dark:to-gray-700 rounded-full flex items-center justify-center mb-8 shadow-lg">
                        <svg class="h-16 w-16 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3">Belum ada data checkout</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-8">Checkout menunggu verifikasi akan tampil di sini.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @if(method_exists($checkouts, 'links'))
    <div class="px-8 py-6 bg-gradient-to-r from-gray-50/50 via-blue-50/30 to-purple-50/30 dark:from-gray-700/50 dark:via-blue-900/10 dark:to-purple-900/10 rounded-b-3xl">
        {{ $checkouts->links() }}
    </div>
    @endif
</div>
