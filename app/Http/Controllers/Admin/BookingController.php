<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingStatusLog;
use App\Models\DetailBooking;
use App\Models\Pembayaran;
use App\Models\Penugasan;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $query = Booking::with(['user', 'details.layanan', 'penugasan.petugas.user', 'pembayaran'])
            ->latest();

        if ($status !== 'all' && !empty($status)) {
            if ($status === 'cancelled') {
                $query->whereIn('status', ['cancelled', 'rejected']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_booking', 'like', "%{$q}%")
                    ->orWhere('nama_penerima', 'like', "%{$q}%")
                    ->orWhere('telepon', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                    })
                    ->orWhereHas('penugasan.petugas.user', function ($ptg) use ($q) {
                        $ptg->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('details', function ($d) use ($q) {
                        $d->where('nama_layanan', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('tanggal_booking', $request->date);
        }

        $bookings = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'waiting_quote_approval' => Booking::where('status', 'waiting_quote_approval')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'assigned' => Booking::where('status', 'assigned')->count(),
            'in_progress' => Booking::where('status', 'in_progress')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::whereIn('status', ['rejected', 'cancelled'])->count(),
        ];

        return view('admin.booking.index', compact('bookings', 'status', 'statusCounts'));
    }

    public function show($id)
    {
        $booking = Booking::with([
            'user',
            'address',
            'details.layanan.kategori',
            'penugasan.petugas.user',
            'penugasan.admin',
            'pembayaran.verifikator',
            'ulasan.user',
            'statusLogs.user'
        ])->findOrFail($id);

        $availablePetugas = Petugas::with('user')
            ->where('status_ketersediaan', '!=', 'tidak_aktif')
            ->get();

        return view('admin.booking.show', compact('booking', 'availablePetugas'));
    }

    public function setQuote(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if (in_array($booking->status, ['completed', 'cancelled', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Penawaran harga tidak dapat diubah untuk pesanan yang sudah selesai atau dibatalkan.');
        }

        $request->validate([
            'quotes' => 'required|array',
            'quotes.*.detail_id' => 'required|exists:detail_booking,id',
            'quotes.*.harga_penawaran' => 'required|numeric|min:0',
            'quotes.*.catatan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $booking) {
            $oldStatus = $booking->status;
            $totalHarga = 0;

            foreach ($booking->details as $detail) {
                if ($detail->tipe_harga === 'estimasi' && isset($request->quotes[$detail->id])) {
                    $offer = (float) $request->quotes[$detail->id]['harga_penawaran'];
                    $catatan = $request->quotes[$detail->id]['catatan'] ?? null;

                    $detail->update([
                        'harga_penawaran' => $offer,
                        'subtotal' => $offer,
                        'catatan' => $catatan ?? $detail->catatan,
                    ]);
                    $totalHarga += $offer;
                } else {
                    $totalHarga += $detail->subtotal;
                }
            }

            $booking->update([
                'total_harga' => $totalHarga,
                'status' => 'waiting_quote_approval',
            ]);

            BookingStatusLog::create([
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'status_sebelumnya' => $oldStatus,
                'status_terbaru' => 'waiting_quote_approval',
                'keterangan' => 'Admin menetapkan estimasi penawaran total Rp ' . number_format($totalHarga, 0, ',', '.') . ' (Menunggu persetujuan pelanggan)',
            ]);

            return redirect()->back()->with('success', 'Penawaran harga estimasi berhasil dikirim ke pelanggan!');
        });
    }

    public function verifyPayment(Request $request, $id)
    {
        $booking = Booking::with('pembayaran')->findOrFail($id);

        $request->validate([
            'action' => 'required|in:terima,tolak',
            'catatan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $booking) {
            $pembayaran = $booking->pembayaran;
            if (!$pembayaran) {
                return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
            }

            if ($request->action === 'terima') {
                $pembayaran->update([
                    'status_pembayaran' => 'lunas',
                    'diverifikasi_oleh' => Auth::id(),
                    'waktu_verifikasi' => now(),
                    'catatan' => $request->catatan ?? 'Pembayaran diverifikasi lunas oleh admin.',
                ]);

                $oldStatus = $booking->status;

                // Jika booking belum ditugaskan, set ke confirmed
                if (in_array($booking->status, ['pending', 'waiting_quote_approval'])) {
                    $booking->update(['status' => 'confirmed']);
                }

                BookingStatusLog::create([
                    'booking_id' => $booking->id,
                    'user_id' => Auth::id(),
                    'status_sebelumnya' => $oldStatus,
                    'status_terbaru' => $booking->status,
                    'keterangan' => 'Pembayaran sebesar Rp ' . number_format($pembayaran->jumlah_bayar, 0, ',', '.') . ' diverifikasi LUNAS',
                ]);

                return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi lunas!');
            } else {
                $pembayaran->update([
                    'status_pembayaran' => 'ditolak',
                    'diverifikasi_oleh' => Auth::id(),
                    'waktu_verifikasi' => now(),
                    'catatan' => $request->catatan ?? 'Bukti pembayaran tidak valid.',
                ]);

                BookingStatusLog::create([
                    'booking_id' => $booking->id,
                    'user_id' => Auth::id(),
                    'status_sebelumnya' => $booking->status,
                    'status_terbaru' => $booking->status,
                    'keterangan' => 'Pembayaran ditolak: ' . ($request->catatan ?? 'Bukti tidak valid'),
                ]);

                return redirect()->back()->with('warning', 'Pembayaran ditolak.');
            }
        });
    }

    public function assignPetugas(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if (in_array($booking->status, ['completed', 'cancelled', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Teknisi tidak dapat ditugaskan pada pesanan yang sudah selesai atau dibatalkan.');
        }

        $request->validate([
            'petugas_id' => 'required|exists:petugas,id',
            'catatan_admin' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $booking) {
            $petugas = Petugas::with('user')->findOrFail($request->petugas_id);

            Penugasan::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'petugas_id' => $petugas->id,
                    'ditugaskan_oleh' => Auth::id(),
                    'tanggal_penugasan' => now(),
                    'status_tugas' => 'ditugaskan',
                    'catatan_admin' => $request->catatan_admin,
                ]
            );

            $oldStatus = $booking->status;
            $booking->update(['status' => 'assigned']);

            BookingStatusLog::create([
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'status_sebelumnya' => $oldStatus,
                'status_terbaru' => 'assigned',
                'keterangan' => 'Teknisi ' . $petugas->user->name . ' ditugaskan untuk pesanan ini.',
            ]);

            return redirect()->back()->with('success', 'Teknisi berhasil ditugaskan!');
        });
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,waiting_quote_approval,confirmed,assigned,in_progress,completed,rejected,cancelled',
            'keterangan' => 'nullable|string',
        ]);

        $oldStatus = $booking->status;
        $booking->update(['status' => $request->status]);

        BookingStatusLog::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'status_sebelumnya' => $oldStatus,
            'status_terbaru' => $request->status,
            'keterangan' => $request->keterangan ?? 'Status diubah secara manual oleh Admin.',
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function invoice($id)
    {
        $booking = Booking::with([
            'user',
            'details.layanan',
            'penugasan.petugas.user',
            'pembayaran',
        ])->findOrFail($id);

        return view('admin.booking.invoice', compact('booking'));
    }
}
