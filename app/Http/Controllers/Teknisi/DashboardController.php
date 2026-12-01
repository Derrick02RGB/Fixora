<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\BookingStatusLog;
use App\Models\Pembayaran;
use App\Models\Penugasan;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $petugas = Petugas::firstOrCreate(
            ['user_id' => $user->id],
            [
                'keahlian' => 'Teknisi Umum Home Service',
                'status_ketersediaan' => 'tersedia',
                'persentase_komisi' => 70,
            ]
        );

        $tab = $request->query('tab', 'active');
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Penugasan::where('petugas_id', $petugas->id)
            ->whereHas('booking')
            ->with(['booking.details.layanan', 'booking.user', 'booking.pembayaran'])
            ->latest('tanggal_penugasan');

        if ($statusFilter !== 'all' && !empty($statusFilter)) {
            $query->where('status_tugas', $statusFilter);
            $tab = $statusFilter === 'selesai' ? 'completed' : 'active';
        } elseif ($tab === 'active') {
            $query->whereIn('status_tugas', ['ditugaskan', 'diterima', 'menuju_lokasi', 'sedang_dikerjakan']);
        } elseif ($tab === 'completed') {
            $query->where('status_tugas', 'selesai');
        }

        if ($search !== '') {
            $query->whereHas('booking', function ($b) use ($search) {
                $b->where('kode_booking', 'like', "%{$search}%")
                    ->orWhere('nama_penerima', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhereHas('details', function ($d) use ($search) {
                        $d->where('nama_layanan', 'like', "%{$search}%");
                    });
            });
        }

        $tasks = $query->paginate(8)->withQueryString();

        $counts = [
            'active' => Penugasan::where('petugas_id', $petugas->id)->whereIn('status_tugas', ['ditugaskan', 'diterima', 'menuju_lokasi', 'sedang_dikerjakan'])->count(),
            'today' => Penugasan::where('petugas_id', $petugas->id)->whereHas('booking', function ($q) {
                $q->whereDate('tanggal_booking', today());
            })->count(),
            'completed' => Penugasan::where('petugas_id', $petugas->id)->where('status_tugas', 'selesai')->count(),
        ];

        // Pembagian persenan tugas & komisi teknisi ini
        $totalPenugasanGlobal = Penugasan::where('status_tugas', '!=', 'dibatalkan')->count();
        $myTotalTugas = Penugasan::where('petugas_id', $petugas->id)->where('status_tugas', '!=', 'dibatalkan')->count();
        $porsiTugasPersen = $totalPenugasanGlobal > 0 ? round(($myTotalTugas / $totalPenugasanGlobal) * 100, 1) : 0;

        $completedTaskValue = Penugasan::where('petugas_id', $petugas->id)
            ->where('status_tugas', 'selesai')
            ->with('booking')
            ->get()
            ->sum(fn ($p) => (float) ($p->booking?->total_harga ?? 0));

        $komisiPersen = $petugas->persentase_komisi ?? 70;
        $totalEarnings = $completedTaskValue * ($komisiPersen / 100);

        return view('teknisi.dashboard', compact(
            'petugas',
            'tasks',
            'tab',
            'statusFilter',
            'counts',
            'totalPenugasanGlobal',
            'myTotalTugas',
            'porsiTugasPersen',
            'komisiPersen',
            'totalEarnings'
        ));
    }

    public function showTask($id)
    {
        $user = Auth::user();
        $petugas = Petugas::firstOrCreate(
            ['user_id' => $user->id],
            ['keahlian' => 'Teknisi Umum Home Service', 'status_ketersediaan' => 'tersedia', 'persentase_komisi' => 70]
        );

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

        // Cek progres tidak boleh mundur atau diubah setelah selesai
        if (in_array($penugasan->status_tugas, ['selesai', 'dibatalkan'], true)) {
            return redirect()->back()->with('error', 'Pekerjaan sudah berstatus selesai dan progres tidak dapat diubah kembali.');
        }

        if (!$penugasan->canTransitionTo($request->status_tugas)) {
            return redirect()->back()->with('error', 'Progres pekerjaan tidak dapat dibalik ke tahap sebelumnya.');
        }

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
                $updateData['waktu_mulai'] = $penugasan->waktu_mulai ?? now();
                $bookingStatus = 'in_progress';
                $booking->update(['status' => 'in_progress']);
                $logKeterangan = 'Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.';
            } elseif ($statusTugas === 'selesai') {
                $updateData['waktu_mulai'] = $penugasan->waktu_mulai ?? now();
                $updateData['waktu_selesai'] = now();
                $bookingStatus = 'completed';
                $booking->update(['status' => 'completed']);
                $logKeterangan = 'Pekerjaan telah selesai dilaksanakan oleh teknisi.';

                if ($booking->pembayaran && in_array($booking->pembayaran->metode_pembayaran, ['tunai', 'cash'])) {
                    $booking->pembayaran->update([
                        'status_pembayaran' => 'lunas',
                        'waktu_pembayaran' => $booking->pembayaran->waktu_pembayaran ?? now(),
                        'waktu_verifikasi' => now(),
                        'catatan' => 'Pembayaran tunai diterima langsung oleh teknisi ' . $user->name,
                    ]);
                } elseif (!$booking->pembayaran) {
                    Pembayaran::create([
                        'booking_id' => $booking->id,
                        'user_id' => $booking->user_id,
                        'kode_pembayaran' => 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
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

            if ($oldTaskStatus !== $statusTugas) {
                BookingStatusLog::create([
                    'booking_id' => $booking->id,
                    'user_id' => $user->id,
                    'status_sebelumnya' => $oldTaskStatus,
                    'status_terbaru' => $bookingStatus,
                    'keterangan' => $logKeterangan,
                ]);
            }

            return redirect()->back()->with('success', 'Progres pekerjaan berhasil diperbarui menjadi: ' . (Penugasan::STATUS_LABELS[$statusTugas] ?? $statusTugas));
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
