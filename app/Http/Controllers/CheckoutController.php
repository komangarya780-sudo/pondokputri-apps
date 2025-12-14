<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $search = (string) $request->query('search', '');
        $status = (string) $request->query('status', '');

        $query = Checkout::with(['pelanggan.user', 'reservations.kamar', 'reservations.pembayarans']);

        if ($search !== '') {
            $s = $search;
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

        if ($status !== '') {
            // normalize pending/menunggu
            $normalized = strtolower($status) === 'pending' ? 'pending' : $status;
            $query->where(function ($q) use ($normalized) {
                if (in_array($normalized, ['menunggu', 'pending'])) {
                    $q->whereIn('status', ['menunggu', 'pending']);
                } else {
                    $q->where('status', $normalized);
                }
            });
        }

        $checkouts = $query->orderByDesc('created_at')->paginate(15)->appends($request->query());

        // Stats for info cards
        $stats = [
            'total' => Checkout::count(),
            'menunggu' => Checkout::whereIn('status', ['menunggu', 'pending'])->count(),
            'terverifikasi' => Checkout::where('status', 'terverifikasi')->count(),
            'ditolak' => Checkout::where('status', 'ditolak')->count(),
        ];

        return view('admin.checkouts.index', compact('checkouts', 'search', 'status', 'stats'));
    }

    public function show(Checkout $checkout)
    {
        $checkout->load(['pelanggan.user', 'reservations.kamar', 'reservations.pembayarans']);
        return view('admin.checkouts.show', compact('checkout'));
    }

    public function verify(Request $request, Checkout $checkout)
    {
        $request->validate([
            'status' => 'required|in:terverifikasi,ditolak',
        ]);

        // Izinkan status 'menunggu' atau 'pending' sebagai waiting state
        if (!in_array(strtolower((string)$checkout->status), ['menunggu', 'pending'])) {
            return back()->with('error', 'Checkout sudah diproses sebelumnya.');
        }

        if ($request->status === 'ditolak') {
            DB::transaction(function () use ($checkout) {
                $remaining = (float) $checkout->total_amount;

                $reservations = $checkout->reservations()
                    ->with(['pembayarans'])
                    ->orderBy('reservasis.created_at')
                    ->get();

                foreach ($reservations as $reservasi) {
                    if ($remaining <= 0) {
                        break;
                    }

                    $sisa = (float) $reservasi->sisa_bayar;
                    if ($sisa <= 0) {
                        continue;
                    }

                    $allocate = min($sisa, $remaining);

                    // Catat percobaan pembayaran yang ditolak
                    Pembayaran::create([
                        'reservasi_id' => $reservasi->id,
                        'nominal' => $allocate,
                        'bukti_path' => $checkout->bukti_path,
                        'status' => 'ditolak',
                        'keterangan' => 'Pembayaran melalui checkout #' . $checkout->id . ' ditolak oleh admin',
                    ]);

                    // Tandai reservasi sebagai dibatalkan (cancelled) bila belum completed/cancelled
                    $currentStatus = strtolower((string) $reservasi->status_reservasi);
                    if (!in_array($currentStatus, ['completed', 'cancelled'])) {
                        $reservasi->update(['status_reservasi' => 'cancelled']);
                    }

                    $remaining -= $allocate;
                }

                $checkout->update(['status' => 'ditolak']);
            });

            return back()->with('success', 'Checkout ditolak. Reservasi terkait telah ditandai sebagai dibatalkan.');
        }

        DB::transaction(function () use ($checkout) {
            $remaining = (float) $checkout->total_amount;

            // FIFO berdasarkan waktu pembuatan reservasi
            $reservations = $checkout->reservations()
                ->with(['pembayarans'])
                ->orderBy('reservasis.created_at')
                ->get();

            foreach ($reservations as $reservasi) {
                if ($remaining <= 0) {
                    break;
                }

                $sisa = (float) $reservasi->sisa_bayar;
                if ($sisa <= 0) {
                    // tetap catat allocated_amount = 0 pada pivot
                    $checkout->reservations()->updateExistingPivot($reservasi->id, [
                        'allocated_amount' => 0,
                    ]);
                    continue;
                }

                $allocate = min($sisa, $remaining);

                // Buat pembayaran terverifikasi untuk reservasi ini
                Pembayaran::create([
                    'reservasi_id' => $reservasi->id,
                    'nominal' => $allocate,
                    'bukti_path' => $checkout->bukti_path,
                    'status' => 'terverifikasi',
                    'keterangan' => 'Pembayaran melalui checkout #' . $checkout->id,
                ]);

                // Update pivot allocated_amount
                $checkout->reservations()->updateExistingPivot($reservasi->id, [
                    'allocated_amount' => $allocate,
                ]);

                // Jika setelah pembayaran ini sudah lunas, update status reservasi
                $reservasi->refresh();
                if ($reservasi->lunas) {
                    $reservasi->update(['status_reservasi' => 'terkonfirmasi']);
                    // Dispatch confirmation event for WhatsApp notification
                    event(new \App\Events\ReservationConfirmed($reservasi));
                }

                $remaining -= $allocate;
            }

            $checkout->update(['status' => 'terverifikasi']);
        });

        return back()->with('success', 'Checkout terverifikasi dan pembayaran dialokasikan.');
    }
}
