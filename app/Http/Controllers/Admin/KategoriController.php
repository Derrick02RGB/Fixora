<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $categories = KategoriLayanan::withCount('layanan')->latest()->get();
        return view('admin.kategori.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_layanan,nama_kategori',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'status' => 'nullable|boolean',
        ]);

        KategoriLayanan::create([
            'nama_kategori' => $request->nama_kategori,
            'slug' => Str::slug($request->nama_kategori),
            'deskripsi' => $request->deskripsi,
            'icon' => $request->icon ?? 'wrench',
            'status' => $request->boolean('status', true),
        ]);

        return redirect()->back()->with('success', 'Kategori layanan baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $category = KategoriLayanan::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_layanan,nama_kategori,' . $category->id,
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'status' => 'nullable|boolean',
        ]);

        $category->update([
            'nama_kategori' => $request->nama_kategori,
            'slug' => Str::slug($request->nama_kategori),
            'deskripsi' => $request->deskripsi,
            'icon' => $request->icon ?? 'wrench',
            'status' => $request->boolean('status'),
        ]);

        return redirect()->back()->with('success', 'Kategori layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $category = KategoriLayanan::findOrFail($id);

        if ($category->layanan()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori ini tidak dapat dihapus karena masih memiliki relasi layanan.');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Kategori layanan berhasil dihapus!');
    }
}
