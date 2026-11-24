@extends('layouts.admin')

@section('title', 'Data Mitra Teknisi - FIXORA Admin')
@section('header_title', 'Kelola Data Teknisi & Petugas')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base text-[#111B35]">Daftar Mitra Teknisi FIXORA</h3>
            <p class="text-xs text-slate-400">Petugas lapangan yang menangani perbaikan dan perawatan rumah pelanggan.</p>
        </div>
        <button type="button" onclick="document.getElementById('modalAddTeknisi').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shadow-md transition-colors flex items-center gap-1.5">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Teknisi Baru</span>
        </button>
    </div>

    <!-- Teknisi Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($teknisiList as $t)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-teal-50 text-[#20B8A6] flex items-center justify-center font-bold text-lg">
                            {{ substr($t->user->name, 0, 1) }}
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $t->status_ketersediaan === 'tersedia' ? 'bg-emerald-50 text-emerald-700' : ($t->status_ketersediaan === 'sibuk' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-500') }}">
                            {{ ucfirst($t->status_ketersediaan) }}
                        </span>
                    </div>

                    <h4 class="font-bold text-base text-[#111B35]">{{ $t->user->name }}</h4>
                    <span class="text-xs font-mono text-slate-500 block mb-2">{{ $t->user->email }}</span>
                    <span class="text-xs font-semibold text-[#4778D8] flex items-center gap-1 mb-3">
                        <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                        {{ $t->user->phone ?? '-' }}
                    </span>

                    <div class="bg-[#F3F6FC] p-3 rounded-xl border border-slate-200/60 text-xs text-slate-600 mb-4">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">Keahlian:</span>
                        <p class="leading-relaxed mt-0.5">{{ $t->keahlian }}</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px]">Tugas Selesai:</span>
                        <span class="font-black text-[#111B35]">{{ $t->tugas_selesai }} / {{ $t->total_tugas }} tugas</span>
                    </div>

                    <button type="button" onclick="openEditTeknisi({{ json_encode($t) }}, {{ json_encode($t->user) }})" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-[#4778D8] hover:text-white text-slate-600 font-bold transition-colors">
                        Edit
                    </button>
                </div>
            </div>
        @endforeach
    </div>

</div>

<!-- Modal Tambah Teknisi -->
<div id="modalAddTeknisi" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h3 class="font-bold text-base text-[#111B35]">Tambah Mitra Teknisi Baru</h3>
            <button type="button" onclick="document.getElementById('modalAddTeknisi').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.teknisi.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Teknisi</label>
                    <input type="text" name="name" required placeholder="Budi Santoso" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Login</label>
                    <input type="email" name="email" required placeholder="teknisi@fixora.com" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Telepon / WA</label>
                    <input type="text" name="phone" required placeholder="08123456789" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Password</label>
                    <input type="password" name="password" required placeholder="Min 6 karakter" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Spesialisasi & Keahlian</label>
                <textarea name="keahlian" rows="2" required placeholder="Contoh: Ahli Servis AC Split, Instalasi Listrik, Pemasangan Lampu" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Domisili</label>
                    <input type="text" name="alamat" placeholder="Kota Batam" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status Ketersediaan</label>
                    <select name="status_ketersediaan" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                        <option value="tersedia">Tersedia (Siap Tugas)</option>
                        <option value="sibuk">Sibuk</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalAddTeknisi').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#4778D8] text-white text-xs font-bold shadow-md">
                    Simpan Teknisi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Teknisi -->
<div id="modalEditTeknisi" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h3 class="font-bold text-base text-[#111B35]">Edit Mitra Teknisi</h3>
            <button type="button" onclick="document.getElementById('modalEditTeknisi').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="formEditTeknisi" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Teknisi</label>
                    <input type="text" name="name" id="editName" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Telepon / WA</label>
                    <input type="text" name="phone" id="editPhone" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Spesialisasi & Keahlian</label>
                <textarea name="keahlian" id="editKeahlian" rows="2" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Domisili</label>
                    <input type="text" name="alamat" id="editAlamat" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status Ketersediaan</label>
                    <select name="status_ketersediaan" id="editStatus" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                        <option value="tersedia">Tersedia (Siap Tugas)</option>
                        <option value="sibuk">Sibuk</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Ganti Password (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalEditTeknisi').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#4778D8] text-white text-xs font-bold shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditTeknisi(ptg, user) {
        document.getElementById('formEditTeknisi').action = "/admin/teknisi/" + ptg.id;
        document.getElementById('editName').value = user.name;
        document.getElementById('editPhone').value = user.phone || '';
        document.getElementById('editKeahlian').value = ptg.keahlian || '';
        document.getElementById('editAlamat').value = ptg.alamat || '';
        document.getElementById('editStatus').value = ptg.status_ketersediaan;
        document.getElementById('modalEditTeknisi').classList.remove('hidden');
    }
</script>
@endpush
