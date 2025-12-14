<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi Pondok Putri</title>
    <style>
        @page {
            margin: 24px 32px;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 4px;
            color: #111827;
        }

        .meta {
            margin-bottom: 16px;
        }

        .meta p {
            margin: 2px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f3f4f6;
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total {
            margin-top: 12px;
            font-size: 14px;
            font-weight: 600;
            text-align: right;
        }
    </style>
</head>

<body>
    <h1>Laporan Reservasi Pondok Putri</h1>
    <div class="meta">
        <p><strong>Filter:</strong> {{ $meta['filter'] ?? '-' }}</p>
        <p><strong>Dicetak pada:</strong> {{ $meta['generated_at'] ?? now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Tamu</th>
                <th>Kamar</th>
                <th>Tanggal Menginap</th>
                <th>Durasi</th>
                <th class="text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $index => $booking)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        <div><strong>{{ $booking->pelanggan->nama_lengkap ?? $booking->pelanggan->user->name ?? 'Tidak diketahui' }}</strong></div>
                        <div>Kode: {{ $booking->kode_reservasi }}</div>
                    </td>
                    <td>
                        {{ $booking->kamar->nomor_kamar ?? '-' }}
                        @if ($booking->kamar?->tipeKamar)
                            <div style="font-size: 11px; color: #6b7280;">{{ $booking->kamar->tipeKamar->nama_tipe }}</div>
                        @endif
                    </td>
                    <td>
                        {{ \Illuminate\Support\Carbon::parse($booking->tanggal_check_in)->translatedFormat('d M Y') }} -
                        {{ \Illuminate\Support\Carbon::parse($booking->tanggal_check_out)->translatedFormat('d M Y') }}
                    </td>
                    <td>{{ $booking->durasi ?? \Illuminate\Support\Carbon::parse($booking->tanggal_check_in)->diffInDays(\Illuminate\Support\Carbon::parse($booking->tanggal_check_out)) }} malam</td>
                    <td class="text-right">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total Pendapatan: Rp {{ number_format($meta['total'] ?? $bookings->sum('total_harga'), 0, ',', '.') }}
    </div>
</body>

</html>
