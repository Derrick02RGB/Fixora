<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeknisiController extends Controller
{
    public function index()
    {
        $teknisiList = Petugas::with(['user', 'penugasan.booking'])
            ->withCount([
                'penugasan as total_tugas',
                'penugasan as tugas_selesai' => function ($q) {
                    $q->where('status_tugas', 'selesai');
                }
            ])
            ->get();

        return view('admin.teknisi.index', compact('teknisiList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'keahlian' => 'required|string',
            'alamat' => 'nullable|string',
            'status_ketersediaan' => 'required|in:tersedia,sibuk,tidak_aktif',
        ]);

        return DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'role' => 'teknisi',
                'password' => Hash::make($request->password),
            ]);

            Petugas::create([
                'user_id' => $user->id,
                'keahlian' => $request->keahlian,
                'alamat' => $request->alamat,
                'status_ketersediaan' => $request->status_ketersediaan,
            ]);

            return redirect()->back()->with('success', 'Teknisi baru berhasil ditambahkan!');
        });
    }

    public function update(Request $request, $id)
    {
        $petugas = Petugas::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'keahlian' => 'required|string',
            'alamat' => 'nullable|string',
            'status_ketersediaan' => 'required|in:tersedia,sibuk,tidak_aktif',
            'password' => 'nullable|string|min:6',
        ]);

        return DB::transaction(function () use ($request, $petugas) {
            $userData = [
                'name' => $request->name,
                'phone' => $request->phone,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $petugas->user->update($userData);

            $petugas->update([
                'keahlian' => $request->keahlian,
                'alamat' => $request->alamat,
                'status_ketersediaan' => $request->status_ketersediaan,
            ]);

            return redirect()->back()->with('success', 'Data teknisi berhasil diperbarui!');
        });
    }
}
