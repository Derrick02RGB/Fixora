@extends('layouts.admin')

@section('title', 'Kategori Layanan - FIXORA Admin')
@section('header_title', 'Kelola Kategori Layanan')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base text-[#111B35]">Daftar 7 Kategori FIXORA</h3>
            <p class="text-xs text-slate-400">Setiap kategori mengelompokkan spesialisasi jasa perawatan rumah.</p>
        </div>
        <button type="button" onclick="openAddModal()" class="px-5 py-2.5 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shadow-md transition-colors flex items-center gap-1.5">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>

    <!-- Categories Grid / Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $cat)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#4778D8] flex items-center justify-center font-bold">
                            <i data-lucide="{{ $cat->icon ?? 'layers' }}" class="w-6 h-6"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $cat->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                            {{ $cat->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <h4 class="font-bold text-base text-[#111B35] mb-1">{{ $cat->nama_kategori }}</h4>
                    <span class="text-[11px] font-mono text-slate-400 block mb-2">Slug: {{ $cat->slug }}</span>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ $cat->deskripsi }}</p>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-bold text-[#4778D8]">{{ $cat->layanan_count }} Jasa Terdaftar</span>
                    
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="openEditModal({{ json_encode($cat) }})" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-600 transition-colors" title="Edit Kategori">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.kategori.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-colors" title="Hapus Kategori">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<!-- Modal Add / Edit Kategori -->
<div id="modalKategori" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h3 class="font-bold text-base text-[#111B35]" id="modalTitle">Tambah Kategori Baru</h3>
            <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="formKategori" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="namaKategori" required placeholder="Misal: Servis AC"
                    class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Icon (Lucide Icon Name)</label>
                <input type="text" name="icon" id="iconKategori" placeholder="wrench, sparkles, air-vent, zap, droplets, home, trees"
                    class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Singkat</label>
                <textarea name="deskripsi" id="deskripsiKategori" rows="3" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="statusCat" name="status" value="1" checked class="rounded border-slate-300 text-[#4778D8]">
                <label for="statusCat" class="text-xs font-bold text-slate-700">Aktifkan Kategori</label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#4778D8] text-white text-xs font-bold shadow-md">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Kategori Baru';
        document.getElementById('formKategori').action = "{{ route('admin.kategori.store') }}";
        document.getElementById('methodField').value = 'POST';
        document.getElementById('namaKategori').value = '';
        document.getElementById('iconKategori').value = 'wrench';
        document.getElementById('deskripsiKategori').value = '';
        document.getElementById('statusCat').checked = true;
        document.getElementById('modalKategori').classList.remove('hidden');
    }

    function openEditModal(cat) {
        document.getElementById('modalTitle').textContent = 'Edit Kategori: ' + cat.nama_kategori;
        document.getElementById('formKategori').action = "/admin/kategori/" + cat.id;
        document.getElementById('methodField').value = 'PUT';
        document.getElementById('namaKategori').value = cat.nama_kategori;
        document.getElementById('iconKategori').value = cat.icon || 'wrench';
        document.getElementById('deskripsiKategori').value = cat.deskripsi || '';
        document.getElementById('statusCat').checked = cat.status ? true : false;
        document.getElementById('modalKategori').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalKategori').classList.add('hidden');
    }
</script>
@endpush
