<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Penugasan;
use App\Models\Petugas;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $pendingBookings = Booking::whereIn('status', ['pending', 'waiting_quote_approval'])->count();
        $activeBookings = Booking::whereIn('status', ['confirmed', 'assigned', 'in_progress'])->count();
        $completedBookings = Booking::where('status', 'completed')->count();

        $totalRevenue = Pembayaran::where('status_pembayaran', 'lunas')->sum('jumlah_bayar');
        $totalCustomers = User::where('role', 'customer')->count();
        $totalTeknisi = Petugas::count();
        $totalLayanan = Layanan::where('status', true)->count();

        $recentBookings = Booking::with(['user', 'details.layanan', 'penugasan.petugas.user', 'pembayaran'])
            ->latest()
            ->take(6)
            ->get();

        $totalPenugasanGlobal = Penugasan::where('status_tugas', '!=', 'dibatalkan')->count();

        $availableTeknisi = Petugas::with('user')
            ->withCount([
                'penugasan as total_tugas' => fn ($q) => $q->where('status_tugas', '!=', 'dibatalkan'),
                'penugasan as tugas_selesai' => fn ($q) => $q->where('status_tugas', 'selesai'),
            ])
            ->get()
            ->map(function ($t) use ($totalPenugasanGlobal) {
                $t->porsi_tugas_persen = $totalPenugasanGlobal > 0
                    ? round(($t->total_tugas / $totalPenugasanGlobal) * 100, 1)
                    : 0;
                return $t;
            });

        return view('admin.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'activeBookings',
            'completedBookings',
            'totalRevenue',
            'totalCustomers',
            'totalTeknisi',
            'totalLayanan',
            'recentBookings',
            'availableTeknisi',
            'totalPenugasanGlobal'
        ));
    }
}
