<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')
            ->with(['addresses', 'bookings.pembayaran'])
            ->withCount([
                'bookings as total_bookings',
                'bookings as completed_bookings' => function ($q) {
                    $q->where('status', 'completed');
                }
            ]);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pelanggan.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = User::where('role', 'customer')
            ->with([
                'addresses',
                'bookings.details.layanan',
                'bookings.penugasan.petugas.user',
                'bookings.pembayaran',
                'bookings.ulasan'
            ])
            ->findOrFail($id);

        $totalSpent = $customer->bookings()
            ->whereHas('pembayaran', function ($p) {
                $p->where('status_pembayaran', 'lunas');
            })
            ->sum('total_harga');

        return view('admin.pelanggan.show', compact('customer', 'totalSpent'));
    }
}
