<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $query = Layanan::with('kategori')->latest();

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('q')) {
            $query->where('nama_layanan', 'like', "%{$request->q}%");
        }

        $layananList = $query->paginate(10)->withQueryString();
        $categories = KategoriLayanan::all();

        return view('admin.layanan.index', compact('layananList', 'categories'));
    }

    public function create()
    {
        $categories = KategoriLayanan::where('status', true)->get();
        return view('admin.layanan.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_layanan,id',
            'nama_layanan' => 'required|string|max:150',
            'tipe_harga' => 'required|in:fixed,estimasi',
            'harga' => 'required|numeric|min:0',
            'estimasi_durasi' => 'nullable|integer|min:5',
            'deskripsi' => 'nullable|string',
            'deskripsi_lengkap' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'status' => 'nullable|boolean',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('layanan_foto', 'public');
        }

        $slug = Str::slug($request->nama_layanan);
        $count = Layanan::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        Layanan::create([
            'kategori_id' => $request->kategori_id,
            'nama_layanan' => $request->nama_layanan,
            'slug' => $slug,
            'tipe_harga' => $request->tipe_harga,
            'harga' => $request->harga,
            'estimasi_durasi' => $request->estimasi_durasi,
            'deskripsi' => $request->deskripsi,
            'deskripsi_lengkap' => $request->deskripsi_lengkap,
            'foto' => $fotoPath,
            'status' => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan baru berhasil ditambahkan!');
    }

    public function show($id)
    {
        return redirect()->route('admin.layanan.edit', $id);
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        $categories = KategoriLayanan::all();

        return view('admin.layanan.edit', compact('layanan', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required|exists:kategori_layanan,id',
            'nama_layanan' => 'required|string|max:150',
            'tipe_harga' => 'required|in:fixed,estimasi',
            'harga' => 'required|numeric|min:0',
            'estimasi_durasi' => 'nullable|integer|min:5',
            'deskripsi' => 'nullable|string',
            'deskripsi_lengkap' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'status' => 'nullable|boolean',
        ]);

        $fotoPath = $layanan->foto;
        if ($request->hasFile('foto')) {
            if ($layanan->foto) {
                Storage::disk('public')->delete($layanan->foto);
            }
            $fotoPath = $request->file('foto')->store('layanan_foto', 'public');
        }

        $layanan->update([
            'kategori_id' => $request->kategori_id,
            'nama_layanan' => $request->nama_layanan,
            'tipe_harga' => $request->tipe_harga,
            'harga' => $request->harga,
            'estimasi_durasi' => $request->estimasi_durasi,
            'deskripsi' => $request->deskripsi,
            'deskripsi_lengkap' => $request->deskripsi_lengkap,
            'foto' => $fotoPath,
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);

        if ($layanan->detailBookings()->count() > 0) {
            return redirect()->route('admin.layanan.index')
                ->with('error', 'Layanan ini tidak dapat dihapus karena sudah memiliki riwayat pemesanan. Silakan nonaktifkan statusnya lewat menu Edit.');
        }

        if ($layanan->foto) {
            Storage::disk('public')->delete($layanan->foto);
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus!');
    }
}
