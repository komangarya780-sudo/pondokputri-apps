@extends('components.layouts.admin.sidebar')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 via-purple-600/10 to-pink-600/10 rounded-3xl blur-3xl"></div>
            <div class="relative bg-white/70 dark:bg-gray-800/70 backdrop-blur-xl rounded-3xl p-6 border border-white/30 dark:border-gray-700/50 shadow-2xl">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-gray-900 via-blue-800 to-purple-800 dark:from-white dark:via-blue-200 dark:to-purple-200 bg-clip-text text-transparent">
                        Detail Checkout #{{ $checkout->id }}
                    </h1>
                    <a href="{{ route('admin.checkouts.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 transition-colors duration-200">&larr; Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 relative bg-white/90 dark:bg-gray-800/90 shadow-2xl rounded-3xl overflow-hidden border border-white/30 dark:border-gray-700/50 backdrop-blur-xl">
            <h2 class="text-lg font-semibold px-6 pt-6">Reservasi Dipilih</h2>
            <div class="overflow-x-auto mt-2">
                <table class="min-w-full divide-y divide-gray-200/50 dark:divide-gray-700/50">
                    <thead class="bg-gradient-to-r from-gray-50/90 via-blue-50/50 to-purple-50/50 dark:from-gray-700/90 dark:via-blue-900/20 dark:to-purple-900/20">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Kamar</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Terbayar</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Sisa</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">Allocated</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/50 dark:bg-gray-800/50 divide-y divide-gray-200/30 dark:divide-gray-700/30">
                        @foreach($checkout->reservations as $res)
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-purple-50/50 dark:hover:from-blue-900/10 dark:hover:to-purple-900/10 transition-all duration-300">
                            <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white">{{ $res->kode_reservasi }}</td>
                            <td class="px-6 py-3 text-sm text-gray-800 dark:text-gray-100">{{ optional($res->kamar)->nomor_kamar ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-sm text-gray-800 dark:text-gray-100">Rp {{ number_format($res->total_terbayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-sm text-gray-800 dark:text-gray-100">Rp {{ number_format($res->sisa_bayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-sm text-gray-800 dark:text-gray-100">{{ $res->pivot->allocated_amount ? 'Rp '.number_format($res->pivot->allocated_amount, 0, ',', '.') : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="relative bg-white/90 dark:bg-gray-800/90 shadow-2xl rounded-3xl overflow-hidden border border-white/30 dark:border-gray-700/50 backdrop-blur-xl p-6">
            <h2 class="text-lg font-semibold mb-3">Informasi Checkout</h2>
            @php $status = strtolower((string)$checkout->status); @endphp
            <div class="mb-4 flex items-center gap-3">
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-medium {{
                    in_array($status,['menunggu','pending'])
                        ? 'bg-gradient-to-r from-yellow-100 to-amber-100 text-yellow-700 border border-yellow-200/50'
                        : ($status==='terverifikasi'
                            ? 'bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 border border-green-200/50'
                            : 'bg-gradient-to-r from-red-100 to-pink-100 text-red-700 border border-red-200/50')
                }}">
                    {{ $status==='pending' ? 'Menunggu' : ucfirst($status) }}
                </span>
                <div class="text-sm text-gray-500">Checkout #{{ $checkout->id }}</div>
            </div>

            <dl class="text-sm text-gray-700 dark:text-gray-200 space-y-2">
                <div class="flex justify-between"><dt>Pelanggan</dt><dd>{{ optional($checkout->pelanggan)->nama_lengkap ?? optional($checkout->pelanggan)->nama ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt>Total Dibayar</dt><dd class="font-bold text-gray-900 dark:text-white">Rp {{ number_format($checkout->total_amount, 0, ',', '.') }}</dd></div>
                @if($checkout->keterangan)
                <div><dt class="mb-1">Keterangan</dt><dd class="text-gray-600 dark:text-gray-300">{{ $checkout->keterangan }}</dd></div>
                @endif
                <div class="mt-3">
                    <a href="{{ asset('storage/'.$checkout->bukti_path) }}" target="_blank"
                       class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold shadow hover:bg-emerald-700 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Lihat Bukti Pembayaran
                    </a>
                </div>
            </dl>

            @php $waiting = in_array(strtolower((string)$checkout->status), ['menunggu','pending']); @endphp
            @if($waiting)
            <form action="{{ route('admin.checkouts.verify', $checkout) }}" method="POST" class="mt-6">
                @csrf
                <div class="flex gap-3">
                    <button name="status" value="terverifikasi"
                        class="inline-flex items-center px-5 py-2 rounded-2xl bg-green-600 text-white font-semibold shadow hover:bg-green-700 transition-colors duration-200">
                        Verifikasi
                    </button>
                    <button name="status" value="ditolak"
                        class="inline-flex items-center px-5 py-2 rounded-2xl bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition-colors duration-200">
                        Tolak
                    </button>
                </div>
            </form>
            @else
            <div class="mt-4 text-sm text-gray-600 dark:text-gray-300">Checkout sudah diproses.</div>
            @endif
        </div>
    </div>
</div>
@endsection
