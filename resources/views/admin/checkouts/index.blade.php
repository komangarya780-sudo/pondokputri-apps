@extends('components.layouts.admin.sidebar')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 via-purple-600/10 to-pink-600/10 rounded-3xl blur-3xl"></div>
            <div class="relative bg-white/70 dark:bg-gray-800/70 backdrop-blur-xl rounded-3xl p-6 border border-white/30 dark:border-gray-700/50 shadow-2xl">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <div class="flex-1">
                        <div class="flex items-center gap-4 mb-1">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h10M5 7h14M4 19h16"></path>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold bg-gradient-to-r from-gray-900 via-blue-800 to-purple-800 dark:from-white dark:via-blue-200 dark:to-purple-200 bg-clip-text text-transparent">Checkouts (Batch Pembayaran)</h1>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300 font-medium">Kelola batch checkout pembayaran dan status verifikasinya</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    @isset($stats)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total -->
        <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 p-6 text-white shadow-2xl">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h10M5 7h14M4 19h16"/></svg>
                    </div>
                </div>
                <h3 class="text-2xl font-bold">{{ $stats['total'] ?? 0 }}</h3>
                <p class="text-blue-100 text-xs font-medium">Total Checkouts</p>
            </div>
        </div>
        <!-- Menunggu -->
        <button onclick="window.location='{{ request()->fullUrlWithQuery(['statusFilter' => 'menunggu']) }}'" class="text-left group relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-400 via-amber-500 to-orange-500 p-6 text-white shadow-2xl">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v6m4-4v6m4-2v6"/></svg>
                    </div>
                </div>
                <h3 class="text-2xl font-bold">{{ $stats['menunggu'] ?? 0 }}</h3>
                <p class="text-amber-100 text-xs font-medium">Menunggu</p>
            </div>
        </button>
        <!-- Terverifikasi -->
        <button onclick="window.location='{{ request()->fullUrlWithQuery(['statusFilter' => 'terverifikasi']) }}'" class="text-left group relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 via-green-600 to-emerald-700 p-6 text-white shadow-2xl">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <h3 class="text-2xl font-bold">{{ $stats['terverifikasi'] ?? 0 }}</h3>
                <p class="text-emerald-100 text-xs font-medium">Terverifikasi</p>
            </div>
        </button>
        <!-- Ditolak -->
        <button onclick="window.location='{{ request()->fullUrlWithQuery(['statusFilter' => 'ditolak']) }}'" class="text-left group relative overflow-hidden rounded-3xl bg-gradient-to-br from-rose-500 via-rose-600 to-pink-700 p-6 text-white shadow-2xl">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                </div>
                <h3 class="text-2xl font-bold">{{ $stats['ditolak'] ?? 0 }}</h3>
                <p class="text-rose-100 text-xs font-medium">Ditolak</p>
            </div>
        </button>
    </div>
    @endisset

    <livewire:pages.admin.checkouts.table />
    </div>
</div>
@endsection
