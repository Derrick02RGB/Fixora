@extends('layouts.admin')

@section('title', 'Tambah Layanan - FIXORA')
@section('header_title', 'Tambah Layanan Baru')

@section('content')
<div class="max-w-2xl">
    <div class="mb-5">
        <a href="{{ route('admin.layanan.index') }}" class="text-xs font-semibold text-[#8E8E93] hover:text-[#1D1D1F] flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke daftar layanan
        </a>
    </div>
    <div class="apple-card overflow-hidden">
        <div class="p-5 border-b border-black/5">
            <h2 class="font-semibold text-sm text-[#1D1D1F]">Informasi Layanan</h2>
            <p class="text-xs text-[#8E8E93] mt-0.5">Isi detail layanan yang ingin ditambahkan.</p>
        </div>
        <form method="POST" action="{{ route('admin.layanan.store') }}" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Kategori <span class="text-red-500">*</span></label>
                <select name="kategori_id" required class="apple-input">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id')==$k->id?'selected':'' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('kategori_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Layanan <span class="text-red-500">*</span></label>
                <input type="text" name="nama_layanan" value="{{ old('nama_layanan') }}" required class="apple-input" placeholder="Contoh: Pasang AC 1 PK">
                @error('nama_layanan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Tipe Harga <span class="text-red-500">*</span></label>
                    <select name="tipe_harga" required class="apple-input">
                        <option value="fixed" {{ old('tipe_harga')==='fixed'?'selected':'' }}>Harga Tetap</option>
                        <option value="estimasi" {{ old('tipe_harga')==='estimasi'?'selected':'' }}>Estimasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" step="1000" required class="apple-input" placeholder="150000">
                    @error('harga')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Estimasi Durasi (menit)</label>
                <input type="number" name="estimasi_durasi" value="{{ old('estimasi_durasi') }}" min="5" class="apple-input" placeholder="60">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" class="apple-input resize-none" placeholder="Ringkasan singkat layanan ini...">{{ old('deskripsi') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Deskripsi Lengkap</label>
                <textarea name="deskripsi_lengkap" rows="4" class="apple-input resize-none" placeholder="Penjelasan detail, termasuk apa yang dikerjakan, alat yang digunakan, dll.">{{ old('deskripsi_lengkap') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Foto Layanan</label>
                <input type="file" name="foto" accept="image/*" class="apple-input text-xs py-2">
                <p class="text-[11px] text-[#8E8E93] mt-1">JPG/PNG/WebP, maks. 3MB.</p>
            </div>
            <div class="flex items-center gap-3 pt-1">
                <input type="checkbox" name="status" id="status_check" value="1" class="w-4 h-4 rounded" {{ old('status',1) ? 'checked' : '' }}>
                <label for="status_check" class="text-xs font-semibold text-[#3A3A3C]">Aktifkan layanan ini</label>
            </div>
            <div class="flex gap-2 pt-2 border-t border-black/5 mt-2">
                <button type="submit" class="apple-btn apple-btn-dark flex-1 justify-center">Simpan Layanan</button>
                <a href="{{ route('admin.layanan.index') }}" class="apple-btn apple-btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
