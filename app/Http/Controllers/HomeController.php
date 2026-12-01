<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = KategoriLayanan::where('status', true)
            ->withCount(['layanan' => fn ($q) => $q->where('status', true)])
            ->get();

        $featuredServices = Layanan::where('status', true)
            ->whereHas('kategori', fn ($q) => $q->where('status', true))
            ->with('kategori')
            ->take(8)
            ->get();

        $heroServices = $featuredServices->take(3);

        $testimonials = Ulasan::with(['user', 'petugas.user', 'booking'])
            ->where('rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        $totalServices = Layanan::where('status', true)->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalCompleted = Booking::where('status', 'completed')->count();

        return view('frontend.home', compact(
            'categories',
            'featuredServices',
            'heroServices',
            'testimonials',
            'totalServices',
            'totalCustomers',
            'totalCompleted'
        ));
    }

    public function services(Request $request)
    {
        $query = Layanan::where('status', true)
            ->whereHas('kategori', fn ($q) => $q->where('status', true))
            ->with('kategori');

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_layanan', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi_lengkap', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe_harga', $request->tipe);
        }

        $services = $query->paginate(12)->withQueryString();
        $categories = KategoriLayanan::where('status', true)
            ->withCount(['layanan' => fn ($q) => $q->where('status', true)])
            ->get();

        return view('frontend.services', compact('services', 'categories'));
    }

    public function serviceDetail($slug)
    {
        $service = Layanan::where('slug', $slug)
            ->where('status', true)
            ->with('kategori')
            ->firstOrFail();

        $relatedServices = Layanan::where('kategori_id', $service->kategori_id)
            ->where('id', '!=', $service->id)
            ->where('status', true)
            ->take(4)
            ->get();

        $reviews = Ulasan::with(['user', 'petugas.user'])
            ->whereHas('booking.details', function ($q) use ($service) {
                $q->where('layanan_id', $service->id);
            })
            ->latest()
            ->take(6)
            ->get();

        $avgRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 5.0;

        return view('frontend.service_detail', compact('service', 'relatedServices', 'reviews', 'avgRating'));
    }
}
