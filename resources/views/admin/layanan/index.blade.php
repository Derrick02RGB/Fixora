@extends('layouts.admin')

@section('title', 'Manajemen Layanan - FIXORA')
@section('header_title', 'Manajemen Layanan')

@section('content')
<div class="space-y-5">

    {{-- Filter --}}
    <div class="apple-card p-5 flex flex-col sm:flex-row gap-3">
        <form method="GET" action="{{ route('admin.layanan.index') }}" class="flex gap-3 flex-1 flex-wrap">
            <div class="relative flex-1 min-w-[180px]">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#AEAEB2]"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama layanan..." class="apple-input pl-9">
            </div>
            <select name="kategori_id" class="apple-input w-full sm:w-48">
                <option value="">Semua Kategori</option>
                @foreach($categories as $k)
                    <option value="{{ $k->id }}" {{ request('kategori_id')==$k->id?'selected':'' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            <button type="submit" class="apple-btn apple-btn-secondary whitespace-nowrap">
                <i data-lucide="filter" class="w-4 h-4"></i> Filter
            </button>
        </form>
        <a href="{{ route('admin.layanan.create') }}" class="apple-btn apple-btn-dark whitespace-nowrap">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Layanan
        </a>
    </div>

    {{-- Table --}}
    <div class="apple-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full apple-table">
                <thead>
                    <tr>
                        <th class="text-left">Layanan</th>
                        <th class="text-left">Kategori</th>
                        <th class="text-left">Tipe Harga</th>
                        <th class="text-right">Harga</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($layananList as $l)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $l->foto_url }}" alt="{{ $l->nama_layanan }}" class="w-10 h-10 rounded-xl object-cover border border-black/8 flex-shrink-0">
                                <div>
                                    <div class="font-semibold text-xs text-[#1D1D1F]">{{ $l->nama_layanan }}</div>
                                    <div class="text-[11px] text-[#8E8E93] truncate max-w-[200px]">{{ $l->deskripsi }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-blue">{{ $l->kategori?->nama_kategori ?? '—' }}</span>
                        </td>
                        <td>
                            @if($l->tipe_harga === 'tetap' || $l->tipe_harga === 'fixed')
                                <span class="badge badge-green">Harga Tetap</span>
                            @else
                                <span class="badge badge-amber">Estimasi</span>
                            @endif
                        </td>
                        <td class="text-right font-semibold text-xs text-[#1D1D1F] whitespace-nowrap">
                            Rp {{ number_format($l->harga,0,',','.') }}
                        </td>
                        <td class="text-center text-xs text-[#3A3A3C]">
                            {{ $l->estimasi_durasi ? $l->estimasi_durasi.' mnt' : '—' }}
                        </td>
                        <td class="text-center">
                            @if($l->status)
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <span class="badge badge-gray">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="flex items-center gap-1.5 justify-center">
                                <a href="{{ route('admin.layanan.edit', $l->id) }}" class="apple-btn apple-btn-secondary text-xs py-1 px-3">Edit</a>
                                <form method="POST" action="{{ route('admin.layanan.destroy', $l->id) }}" onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="apple-btn text-xs py-1 px-3 text-[#B91C1C] bg-[#FEF2F2] hover:bg-[#FEE2E2]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-16 text-[#8E8E93] text-sm">
                            <i data-lucide="wrench" class="w-10 h-10 mx-auto mb-3 text-[#D1D1D6]"></i>
                            Belum ada layanan terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($layananList->hasPages())
        <div class="p-4 border-t border-black/5">
            {{ $layananList->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
