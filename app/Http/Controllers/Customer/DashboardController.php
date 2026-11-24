<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $activeBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'waiting_quote_approval', 'confirmed', 'assigned', 'in_progress'])
            ->with(['details.layanan', 'penugasan.petugas.user', 'pembayaran'])
            ->latest()
            ->get();

        $completedCount = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $recentHistory = Booking::where('user_id', $user->id)
            ->with(['details', 'penugasan.petugas.user', 'ulasan'])
            ->latest()
            ->take(5)
            ->get();

        $savedAddresses = $user->addresses()->latest()->get();

        return view('customer.dashboard', compact(
            'user',
            'activeBookings',
            'completedCount',
            'recentHistory',
            'savedAddresses'
        ));
    }
}
