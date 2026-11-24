@extends('layouts.admin')

@section('title', 'Edit Layanan ' . $layanan->nama_layanan . ' - FIXORA Admin')
@section('header_title', 'Edit Layanan: ' . $layanan->nama_layanan)

@section('content')
<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.layanan.index') }}" class="text-xs font-bold text-slate-500 hover:text-[#4778D8] flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Katalog Layanan</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Kategori Jasa</label>
                    <select name="kategori_id" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('kategori_id', $layanan->kategori_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Layanan</label>
                    <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required
                        class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Tipe Biaya</label>
                    <select name="tipe_harga" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                        <option value="fixed" {{ old('tipe_harga', $layanan->tipe_harga) === 'fixed' ? 'selected' : '' }}>Harga Tetap (Pasti)</option>
                        <option value="estimasi" {{ old('tipe_harga', $layanan->tipe_harga) === 'estimasi' ? 'selected' : '' }}>Estimasi (Butuh Survei/Admin)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Biaya / Harga Dasar (Rp)</label>
                    <input type="number" step="1000" name="harga" value="{{ old('harga', $layanan->harga) }}" required
                        class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Estimasi Durasi (Menit)</label>
                    <input type="number" name="estimasi_durasi" value="{{ old('estimasi_durasi', $layanan->estimasi_durasi) }}"
                        class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Deskripsi Lengkap / Ruang Lingkup</label>
                <textarea name="deskripsi_lengkap" rows="4" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">{{ old('deskripsi_lengkap', $layanan->deskripsi_lengkap) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="status" name="status" value="1" {{ old('status', $layanan->status) ? 'checked' : '' }} class="rounded border-slate-300 text-[#4778D8]">
                <label for="status" class="text-xs font-bold text-slate-700">Aktifkan layanan ini (dapat dipesan pelanggan)</label>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.layanan.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
