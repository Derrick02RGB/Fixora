@extends('layouts.admin')

@section('title', 'Data Pelanggan - FIXORA')
@section('header_title', 'Data Pelanggan')

@section('content')
<div class="space-y-5">

    <div class="apple-card p-5">
        <form method="GET" action="{{ route('admin.pelanggan.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#AEAEB2]"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, nomor HP..." class="apple-input pl-9">
            </div>
            <button type="submit" class="apple-btn apple-btn-dark">Cari</button>
            @if(request('q'))<a href="{{ route('admin.pelanggan.index') }}" class="apple-btn apple-btn-secondary">Reset</a>@endif
        </form>
    </div>

    <div class="apple-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full apple-table">
                <thead>
                    <tr>
                        <th class="text-left">Pelanggan</th>
                        <th class="text-left">Kontak</th>
                        <th class="text-center">Total Pesanan</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-left">Bergabung</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-full bg-[#1D1D1F] text-white font-bold text-sm flex items-center justify-center flex-shrink-0">
                                    {{ substr($c->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-xs text-[#1D1D1F]">{{ $c->name }}</div>
                                    <div class="text-[11px] text-[#8E8E93]">ID #{{ $c->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-xs text-[#1D1D1F]">{{ $c->email }}</div>
                            <div class="text-[11px] text-[#8E8E93]">{{ $c->phone ?? '—' }}</div>
                        </td>
                        <td class="text-center font-semibold text-sm text-[#1D1D1F]">{{ $c->total_bookings }}</td>
                        <td class="text-center">
                            <span class="badge badge-green">{{ $c->completed_bookings }}</span>
                        </td>
                        <td class="text-xs text-[#8E8E93]">{{ $c->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.pelanggan.show', $c->id) }}" class="apple-btn apple-btn-secondary text-xs py-1 px-3">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-16 text-[#8E8E93] text-sm">
                            <i data-lucide="users" class="w-10 h-10 mx-auto mb-3 text-[#D1D1D6]"></i>
                            Tidak ada pelanggan ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
        <div class="p-4 border-t border-black/5">{{ $customers->links() }}</div>
        @endif
    </div>
</div>
@endsection
