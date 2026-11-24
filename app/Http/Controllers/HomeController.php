<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = KategoriLayanan::where('status', true)
            ->withCount('layanan')
            ->get();

        $featuredServices = Layanan::where('status', true)
            ->with('kategori')
            ->take(8)
            ->get();

        $testimonials = Ulasan::with(['user', 'petugas.user', 'booking'])
            ->where('rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        $totalServices = Layanan::where('status', true)->count();
        $totalCustomers = \App\Models\User::where('role', 'customer')->count();
        $totalCompleted = \App\Models\Booking::where('status', 'completed')->count();

        return view('frontend.home', compact(
            'categories',
            'featuredServices',
            'testimonials',
            'totalServices',
            'totalCustomers',
            'totalCompleted'
        ));
    }

    public function services(Request $request)
    {
        $query = Layanan::where('status', true)->with('kategori');

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_layanan', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe_harga', $request->tipe);
        }

        $services = $query->paginate(12)->withQueryString();
        $categories = KategoriLayanan::where('status', true)->withCount('layanan')->get();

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

        return view('frontend.service_detail', compact('service', 'relatedServices'));
    }
}
