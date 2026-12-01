<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Petugas;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function buildReportData(Request $request): array
    {
        $periodeMode = $request->input('periode_mode');
        $bulan = $request->input('bulan');

        if (!$periodeMode) {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $periodeMode = 'rentang';
            } elseif ($request->filled('bulan')) {
                $periodeMode = 'bulanan';
            } else {
                // Default: tampilkan bulan berjalan jika ada data, jika kosong arahkan ke bulan transaksi terbaru atau semua
                $currentMonth = now()->format('Y-m');
                $hasCurrentMonth = Booking::whereBetween('tanggal_booking', [
                    now()->startOfMonth()->format('Y-m-d'),
                    now()->endOfMonth()->format('Y-m-d'),
                ])->exists();

                if ($hasCurrentMonth) {
                    $periodeMode = 'bulanan';
                    $bulan = $currentMonth;
                } else {
                    $latestDate = Booking::max('tanggal_booking');
                    if ($latestDate) {
                        $periodeMode = 'bulanan';
                        $bulan = Carbon::parse($latestDate)->format('Y-m');
                    } else {
                        $periodeMode = 'semua';
                        $bulan = $currentMonth;
                    }
                }
            }
        }

        $bulan = $bulan ?: now()->format('Y-m');
        $startDate = null;
        $endDate = null;

        if ($periodeMode === 'rentang' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
        } elseif ($periodeMode === 'bulanan') {
            try {
                $monthDate = Carbon::createFromFormat('Y-m', $bulan);
            } catch (\Throwable) {
                $monthDate = now();
                $bulan = $monthDate->format('Y-m');
            }
            $startDate = $monthDate->copy()->startOfMonth()->format('Y-m-d');
            $endDate = $monthDate->copy()->endOfMonth()->format('Y-m-d');
        } else {
            $periodeMode = 'semua';
            $startDate = Booking::min('tanggal_booking') ?? now()->startOfMonth()->format('Y-m-d');
            $endDate = Booking::max('tanggal_booking') ?? now()->endOfMonth()->format('Y-m-d');
        }

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $status = $request->input('status', 'all');
        $search = trim((string) $request->input('q', ''));

        $query = Booking::with(['user', 'details.layanan', 'penugasan.petugas.user', 'pembayaran'])
            ->latest('tanggal_booking');

        if ($periodeMode !== 'semua') {
            $query->whereBetween('tanggal_booking', [$startDate, $endDate]);
        }

        if ($status !== 'all' && !empty($status)) {
            if ($status === 'cancelled') {
                $query->whereIn('status', ['cancelled', 'rejected']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('kode_booking', 'like', "%{$search}%")
                    ->orWhere('nama_penerima', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('penugasan.petugas.user', function ($ptg) use ($search) {
                        $ptg->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->get();
        $filteredIds = $bookings->pluck('id');

        $totalRevenue = $filteredIds->isNotEmpty()
            ? Pembayaran::whereIn('booking_id', $filteredIds)
                ->where('status_pembayaran', 'lunas')
                ->sum('jumlah_bayar')
            : 0;

        $totalNilaiOrder = $bookings->sum('total_harga');
        $totalBookings = $bookings->count();
        $completedCount = $bookings->where('status', 'completed')->count();
        $cancelledCount = $bookings->whereIn('status', ['rejected', 'cancelled'])->count();

        // Pembagian persenan petugas dari tugas yang telah diberikan pada hasil filter laporan ini
        $bookingsWithTask = $bookings->filter(fn ($b) => $b->penugasan && $b->penugasan->status_tugas !== 'dibatalkan');
        $totalAssignedInReport = $bookingsWithTask->count();

        $allPetugas = Petugas::with('user')->get();
        $teknisiBreakdown = $allPetugas->map(function ($ptg) use ($bookingsWithTask, $totalAssignedInReport) {
            $ptgBookings = $bookingsWithTask->filter(fn ($b) => $b->penugasan?->petugas_id === $ptg->id);
            $jumlahTugas = $ptgBookings->count();
            $selesaiCount = $ptgBookings->where('status', 'completed')->count();
            $nilaiOrder = $ptgBookings->where('status', 'completed')->sum('total_harga');
            $komisi = $ptg->persentase_komisi ?? 70;

            return (object) [
                'id' => $ptg->id,
                'nama' => $ptg->user?->name ?? 'Teknisi',
                'jumlah_tugas' => $jumlahTugas,
                'porsi_persen' => $totalAssignedInReport > 0 ? round(($jumlahTugas / $totalAssignedInReport) * 100, 1) : 0,
                'selesai_count' => $selesaiCount,
                'nilai_order' => $nilaiOrder,
                'komisi_persen' => $komisi,
                'pendapatan_teknisi' => $nilaiOrder * ($komisi / 100),
            ];
        });

        $statusLabels = Booking::STATUS_LABELS;

        return compact(
            'bookings',
            'periodeMode',
            'bulan',
            'startDate',
            'endDate',
            'status',
            'search',
            'totalRevenue',
            'totalNilaiOrder',
            'totalBookings',
            'completedCount',
            'cancelledCount',
            'totalAssignedInReport',
            'teknisiBreakdown',
            'statusLabels'
        );
    }

    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->buildReportData($request));
    }

    public function print(Request $request)
    {
        return view('admin.laporan.print', $this->buildReportData($request));
    }
}
