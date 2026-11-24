@extends('layouts.admin')

@section('title', 'Katalog Layanan - FIXORA Admin')
@section('header_title', 'Katalog & Daftar Jasa Layanan')

@section('content')
<div class="space-y-6">
    
    <!-- Top Filter & Add Button -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.layanan.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px]">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama jasa..."
                    class="w-full pl-10 pr-3 py-2 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
            </div>

            <div class="w-48">
                <select name="kategori_id" onchange="this.form.submit()" class="w-full py-2 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('kategori_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-[#111B35] text-white rounded-xl text-xs font-bold">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.layanan.create') }}" class="px-5 py-2.5 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shadow-md transition-colors flex items-center gap-1.5 shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Layanan Baru</span>
        </a>
    </div>

    <!-- Layanan Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase font-semibold">
                        <th class="pb-3 px-3">Nama Layanan</th>
                        <th class="pb-3 px-3">Kategori</th>
                        <th class="pb-3 px-3 text-center">Tipe Biaya</th>
                        <th class="pb-3 px-3 text-right">Harga</th>
                        <th class="pb-3 px-3 text-center">Durasi</th>
                        <th class="pb-3 px-3 text-center">Status</th>
                        <th class="pb-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($layananList as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-3">
                                <div class="font-bold text-slate-800 text-sm">{{ $item->nama_layanan }}</div>
                                <div class="text-[11px] text-slate-400 line-clamp-1 max-w-sm">{{ $item->deskripsi }}</div>
                            </td>
                            <td class="py-4 px-3 font-semibold text-slate-600">
                                {{ $item->kategori->nama_kategori }}
                            </td>
                            <td class="py-4 px-3 text-center">
                                @if($item->tipe_harga === 'estimasi')
                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-200">
                                        Estimasi
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-[#4778D8] text-[10px] font-bold border border-blue-200">
                                        Harga Tetap
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-right font-black text-[#111B35] font-mono">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-3 text-center text-slate-500">
                                ~{{ $item->estimasi_durasi ?? 60 }} mnt
                            </td>
                            <td class="py-4 px-3 text-center">
                                @if($item->status)
                                    <span class="badge-status bg-emerald-50 text-emerald-700">Aktif</span>
                                @else
                                    <span class="badge-status bg-slate-100 text-slate-400">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.layanan.edit', $item->id) }}" class="p-1.5 rounded-lg bg-slate-100 hover:bg-[#4778D8] hover:text-white text-slate-600 transition-colors" title="Edit Layanan">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-600 hover:text-white text-slate-600 transition-colors" title="Hapus Layanan">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-slate-400">Belum ada layanan yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-6">
            {{ $layananList->links() }}
        </div>
    </div>

</div>
@endsection
