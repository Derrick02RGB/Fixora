<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $status = $request->input('status', 'all');

        $query = Booking::with(['user', 'details.layanan', 'penugasan.petugas.user', 'pembayaran'])
            ->whereBetween('tanggal_booking', [$startDate, $endDate])
            ->latest('tanggal_booking');

        if ($status !== 'all' && !empty($status)) {
            $query->where('status', $status);
        }

        $bookings = $query->get();

        $totalRevenue = Pembayaran::whereHas('booking', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('tanggal_booking', [$startDate, $endDate]);
        })->where('status_pembayaran', 'lunas')->sum('jumlah_bayar');

        $totalBookings = $bookings->count();
        $completedCount = $bookings->where('status', 'completed')->count();
        $cancelledCount = $bookings->whereIn('status', ['rejected', 'cancelled'])->count();

        return view('admin.laporan.index', compact(
            'bookings',
            'startDate',
            'endDate',
            'status',
            'totalRevenue',
            'totalBookings',
            'completedCount',
            'cancelledCount'
        ));
    }

    public function print(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $status = $request->input('status', 'all');

        $query = Booking::with(['user', 'details.layanan', 'penugasan.petugas.user', 'pembayaran'])
            ->whereBetween('tanggal_booking', [$startDate, $endDate])
            ->latest('tanggal_booking');

        if ($status !== 'all' && !empty($status)) {
            $query->where('status', $status);
        }

        $bookings = $query->get();

        $totalRevenue = Pembayaran::whereHas('booking', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('tanggal_booking', [$startDate, $endDate]);
        })->where('status_pembayaran', 'lunas')->sum('jumlah_bayar');

        return view('admin.laporan.print', compact(
            'bookings',
            'startDate',
            'endDate',
            'status',
            'totalRevenue'
        ));
    }
}
