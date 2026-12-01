@extends('layouts.admin')

@section('title', 'Kategori Layanan - FIXORA')
@section('header_title', 'Kategori Layanan')

@section('content')
<div class="space-y-5">

    <div class="flex justify-end">
        <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="apple-btn apple-btn-dark">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Kategori
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($categories as $cat)
        <div class="apple-card p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-[#F5F5F7] flex items-center justify-center flex-shrink-0">
                        <i data-lucide="{{ $cat->icon ?? 'wrench' }}" class="w-5 h-5 text-[#3A3A3C]"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-[#1D1D1F]">{{ $cat->nama_kategori }}</div>
                        <div class="text-xs text-[#8E8E93] mt-0.5">{{ $cat->layanan_count }} layanan</div>
                    </div>
                </div>
                @if($cat->status)
                    <span class="badge badge-green flex-shrink-0">Aktif</span>
                @else
                    <span class="badge badge-gray flex-shrink-0">Nonaktif</span>
                @endif
            </div>
            @if($cat->deskripsi)
            <p class="text-xs text-[#8E8E93] mt-3 leading-relaxed">{{ $cat->deskripsi }}</p>
            @endif
            <div class="flex gap-2 mt-4 pt-3 border-t border-black/5">
                <button onclick="openEdit({{ $cat->id }}, '{{ addslashes($cat->nama_kategori) }}', '{{ addslashes($cat->deskripsi ?? '') }}', '{{ $cat->icon ?? 'wrench' }}', {{ $cat->status ? 'true' : 'false' }})"
                    class="apple-btn apple-btn-secondary text-xs py-1.5 flex-1 justify-center">Edit</button>
                @if($cat->layanan_count === 0)
                <form method="POST" action="{{ route('admin.kategori.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="apple-btn text-xs py-1.5 px-3 text-[#B91C1C] bg-[#FEF2F2] hover:bg-[#FEE2E2]">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-16 text-[#8E8E93] text-sm">
            Belum ada kategori layanan.
        </div>
        @endforelse
    </div>
</div>

{{-- Add Modal --}}
<div id="modal-add" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden" style="background:rgba(0,0,0,0.4);">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
        <div class="p-5 border-b border-black/5 flex items-center justify-between">
            <h3 class="font-semibold text-sm text-[#1D1D1F]">Tambah Kategori</h3>
            <button onclick="document.getElementById('modal-add').classList.add('hidden')" class="text-[#8E8E93] hover:text-[#1D1D1F]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.kategori.store') }}" class="p-5 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Kategori</label>
                <input type="text" name="nama_kategori" required class="apple-input" placeholder="Contoh: AC & Pendingin Udara">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Ikon (Lucide icon name)</label>
                <input type="text" name="icon" class="apple-input" placeholder="Contoh: wind, zap, droplets">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="apple-input resize-none" placeholder="Deskripsi singkat kategori..."></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="status" id="add_status" value="1" checked class="w-4 h-4 rounded">
                <label for="add_status" class="text-xs font-semibold text-[#3A3A3C]">Aktif</label>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="apple-btn apple-btn-dark flex-1 justify-center">Simpan</button>
                <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="apple-btn apple-btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="modal-edit" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden" style="background:rgba(0,0,0,0.4);">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
        <div class="p-5 border-b border-black/5 flex items-center justify-between">
            <h3 class="font-semibold text-sm text-[#1D1D1F]">Edit Kategori</h3>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-[#8E8E93] hover:text-[#1D1D1F]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form id="form-edit" method="POST" action="" class="p-5 space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Kategori</label>
                <input type="text" id="edit_nama" name="nama_kategori" required class="apple-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Ikon</label>
                <input type="text" id="edit_icon" name="icon" class="apple-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Deskripsi</label>
                <textarea id="edit_desc" name="deskripsi" rows="2" class="apple-input resize-none"></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="status" id="edit_status" value="1" class="w-4 h-4 rounded">
                <label for="edit_status" class="text-xs font-semibold text-[#3A3A3C]">Aktif</label>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="apple-btn apple-btn-dark flex-1 justify-center">Simpan Perubahan</button>
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="apple-btn apple-btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEdit(id, nama, desc, icon, status) {
    document.getElementById('form-edit').action = '/admin/kategori/' + id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_desc').value = desc;
    document.getElementById('edit_icon').value = icon;
    document.getElementById('edit_status').checked = status;
    document.getElementById('modal-edit').classList.remove('hidden');
}
</script>
@endpush
@endsection
