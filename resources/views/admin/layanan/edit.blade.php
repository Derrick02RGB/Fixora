@extends('layouts.admin')

@section('title', 'Edit Layanan - FIXORA')
@section('header_title', 'Edit Layanan: '.$layanan->nama_layanan)

@section('content')
<div class="max-w-2xl">
    <div class="mb-5">
        <a href="{{ route('admin.layanan.index') }}" class="text-xs font-semibold text-[#8E8E93] hover:text-[#1D1D1F] flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke daftar layanan
        </a>
    </div>

    @if($errors->any())
    <div class="mb-4 bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] rounded-2xl px-4 py-3 text-xs">
        <ul class="list-disc pl-4 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="apple-card overflow-hidden">
        <div class="p-5 border-b border-black/5">
            <h2 class="font-semibold text-sm text-[#1D1D1F]">Ubah Informasi Layanan</h2>
        </div>
        <form method="POST" action="{{ route('admin.layanan.update', $layanan->id) }}" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Kategori <span class="text-red-500">*</span></label>
                <select name="kategori_id" required class="apple-input">
                    @foreach($categories as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id',$layanan->kategori_id)==$k->id?'selected':'' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Layanan <span class="text-red-500">*</span></label>
                <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required class="apple-input">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Tipe Harga <span class="text-red-500">*</span></label>
                    <select name="tipe_harga" required class="apple-input">
                        <option value="fixed" {{ old('tipe_harga',$layanan->tipe_harga)==='fixed'?'selected':'' }}>Harga Tetap</option>
                        <option value="estimasi" {{ old('tipe_harga',$layanan->tipe_harga)==='estimasi'?'selected':'' }}>Estimasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $layanan->harga) }}" min="0" step="1000" required class="apple-input">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Estimasi Durasi (menit)</label>
                <input type="number" name="estimasi_durasi" value="{{ old('estimasi_durasi', $layanan->estimasi_durasi) }}" min="5" class="apple-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" class="apple-input resize-none">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Deskripsi Lengkap</label>
                <textarea name="deskripsi_lengkap" rows="4" class="apple-input resize-none">{{ old('deskripsi_lengkap', $layanan->deskripsi_lengkap) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Foto Layanan</label>
                @if($layanan->foto)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ Storage::url($layanan->foto) }}" class="w-16 h-16 rounded-xl object-cover border border-black/8">
                        <span class="text-xs text-[#8E8E93]">Foto saat ini. Upload baru untuk mengganti.</span>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*" class="apple-input text-xs py-2">
            </div>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="status" id="status_check" value="1" class="w-4 h-4 rounded" {{ old('status',$layanan->status) ? 'checked' : '' }}>
                <label for="status_check" class="text-xs font-semibold text-[#3A3A3C]">Layanan aktif & tampil di website</label>
            </div>
            <div class="flex gap-2 pt-2 border-t border-black/5 mt-2">
                <button type="submit" class="apple-btn apple-btn-dark flex-1 justify-center">Simpan Perubahan</button>
                <a href="{{ route('admin.layanan.index') }}" class="apple-btn apple-btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
