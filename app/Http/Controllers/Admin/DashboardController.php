<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\Request;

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

        $availableTeknisi = Petugas::with('user')
            ->where('status_ketersediaan', 'tersedia')
            ->get();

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
            'availableTeknisi'
        ));
    }
}
