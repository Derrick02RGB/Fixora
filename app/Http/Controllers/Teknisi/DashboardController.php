<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingStatusLog;
use App\Models\Penugasan;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $petugas = Petugas::where('user_id', $user->id)->firstOrFail();

        $tab = $request->query('tab', 'active');

        $query = Penugasan::where('petugas_id', $petugas->id)
            ->with(['booking.details.layanan', 'booking.user', 'booking.pembayaran'])
            ->latest('tanggal_penugasan');

        if ($tab === 'active') {
            $query->whereIn('status_tugas', ['ditugaskan', 'diterima', 'menuju_lokasi', 'sedang_dikerjakan']);
        } elseif ($tab === 'completed') {
            $query->where('status_tugas', 'selesai');
        }

        $tasks = $query->paginate(8)->withQueryString();

        $counts = [
            'active' => Penugasan::where('petugas_id', $petugas->id)->whereIn('status_tugas', ['ditugaskan', 'diterima', 'menuju_lokasi', 'sedang_dikerjakan'])->count(),
            'today' => Penugasan::where('petugas_id', $petugas->id)->whereHas('booking', function ($q) {
                $q->whereDate('tanggal_booking', today());
            })->count(),
            'completed' => Penugasan::where('petugas_id', $petugas->id)->where('status_tugas', 'selesai')->count(),
        ];

        return view('teknisi.dashboard', compact('petugas', 'tasks', 'tab', 'counts'));
    }

    public function showTask($id)
    {
        $user = Auth::user();
        $petugas = Petugas::where('user_id', $user->id)->firstOrFail();

        $penugasan = Penugasan::where('id', $id)
            ->where('petugas_id', $petugas->id)
            ->with([
                'booking.details.layanan.kategori',
                'booking.user',
                'booking.address',
                'booking.pembayaran',
                'booking.statusLogs.user'
            ])
            ->firstOrFail();

        return view('teknisi.task_detail', compact('penugasan', 'petugas'));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        $petugas = Petugas::where('user_id', $user->id)->firstOrFail();

        $penugasan = Penugasan::where('id', $id)
            ->where('petugas_id', $petugas->id)
            ->with('booking.pembayaran')
            ->firstOrFail();

        $request->validate([
            'status_tugas' => 'required|in:diterima,menuju_lokasi,sedang_dikerjakan,selesai',
            'catatan_petugas' => 'nullable|string',
            'cash_collected' => 'nullable|boolean',
        ]);

        return DB::transaction(function () use ($request, $penugasan, $user) {
            $statusTugas = $request->status_tugas;
            $oldTaskStatus = $penugasan->status_tugas;
            $booking = $penugasan->booking;

            $updateData = [
                'status_tugas' => $statusTugas,
                'catatan_petugas' => $request->catatan_petugas ?? $penugasan->catatan_petugas,
            ];

            $bookingStatus = $booking->status;
            $logKeterangan = '';

            if ($statusTugas === 'diterima') {
                $logKeterangan = 'Teknisi menerima tugas pekerjaan.';
            } elseif ($statusTugas === 'menuju_lokasi') {
                $logKeterangan = 'Teknisi sedang dalam perjalanan menuju lokasi pelanggan.';
            } elseif ($statusTugas === 'sedang_dikerjakan') {
                $updateData['waktu_mulai'] = now();
                $bookingStatus = 'in_progress';
                $booking->update(['status' => 'in_progress']);
                $logKeterangan = 'Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.';
            } elseif ($statusTugas === 'selesai') {
                $updateData['waktu_selesai'] = now();
                $bookingStatus = 'completed';
                $booking->update(['status' => 'completed']);
                $logKeterangan = 'Pekerjaan telah selesai dilaksanakan oleh teknisi.';

                // Jika pembayaran tunai dan dikonfirmasi diterima
                if ($booking->pembayaran && in_array($booking->pembayaran->metode_pembayaran, ['tunai', 'cash'])) {
                    $booking->pembayaran->update([
                        'status_pembayaran' => 'lunas',
                        'waktu_pembayaran' => now(),
                        'waktu_verifikasi' => now(),
                        'catatan' => 'Pembayaran tunai diterima langsung oleh teknisi ' . $user->name,
                    ]);
                } elseif (!$booking->pembayaran) {
                    \App\Models\Pembayaran::create([
                        'booking_id' => $booking->id,
                        'user_id' => $booking->user_id,
                        'kode_pembayaran' => 'PAY-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5)),
                        'metode_pembayaran' => 'tunai',
                        'jumlah_bayar' => $booking->total_harga,
                        'status_pembayaran' => 'lunas',
                        'waktu_pembayaran' => now(),
                        'waktu_verifikasi' => now(),
                        'catatan' => 'Pembayaran tunai diterima langsung oleh teknisi ' . $user->name,
                    ]);
                }
            }

            $penugasan->update($updateData);

            BookingStatusLog::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'status_sebelumnya' => $oldTaskStatus,
                'status_terbaru' => $bookingStatus,
                'keterangan' => $logKeterangan,
            ]);

            return redirect()->back()->with('success', 'Status pekerjaan berhasil diperbarui menjadi: ' . strtoupper(str_replace('_', ' ', $statusTugas)));
        });
    }

    public function updateAvailability(Request $request)
    {
        $user = Auth::user();
        $petugas = Petugas::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'status_ketersediaan' => 'required|in:tersedia,sibuk',
        ]);

        $petugas->update([
            'status_ketersediaan' => $request->status_ketersediaan,
        ]);

        return redirect()->back()->with('success', 'Status ketersediaan berhasil diubah.');
    }
}
