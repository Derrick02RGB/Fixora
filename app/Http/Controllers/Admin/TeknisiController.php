<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penugasan;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeknisiController extends Controller
{
    public function index()
    {
        $totalPenugasanGlobal = Penugasan::where('status_tugas', '!=', 'dibatalkan')->count();

        $teknisiList = Petugas::with(['user', 'penugasan.booking'])
            ->withCount([
                'penugasan as total_tugas' => function ($q) {
                    $q->where('status_tugas', '!=', 'dibatalkan');
                },
                'penugasan as tugas_selesai' => function ($q) {
                    $q->where('status_tugas', 'selesai');
                },
                'penugasan as tugas_aktif' => function ($q) {
                    $q->whereIn('status_tugas', ['ditugaskan', 'diterima', 'menuju_lokasi', 'sedang_dikerjakan']);
                },
            ])
            ->get()
            ->map(function ($t) use ($totalPenugasanGlobal) {
                $t->porsi_tugas_persen = $totalPenugasanGlobal > 0
                    ? round(($t->total_tugas / $totalPenugasanGlobal) * 100, 1)
                    : 0;

                $t->rasio_selesai_persen = $t->total_tugas > 0
                    ? round(($t->tugas_selesai / $t->total_tugas) * 100, 1)
                    : 0;

                $totalNilaiSelesai = $t->penugasan
                    ->where('status_tugas', 'selesai')
                    ->sum(fn ($p) => (float) ($p->booking?->total_harga ?? 0));

                $komisi = $t->persentase_komisi ?? 70;
                $t->total_nilai_selesai = $totalNilaiSelesai;
                $t->pendapatan_petugas = $totalNilaiSelesai * ($komisi / 100);
                $t->pendapatan_platform = $totalNilaiSelesai - $t->pendapatan_petugas;

                return $t;
            });

        return view('admin.teknisi.index', compact('teknisiList', 'totalPenugasanGlobal'));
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
            'persentase_komisi' => 'required|integer|min:1|max:100',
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
                'persentase_komisi' => (int) $request->persentase_komisi,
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
            'persentase_komisi' => 'required|integer|min:1|max:100',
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
                'persentase_komisi' => (int) $request->persentase_komisi,
            ]);

            return redirect()->back()->with('success', 'Data teknisi berhasil diperbarui!');
        });
    }
}
