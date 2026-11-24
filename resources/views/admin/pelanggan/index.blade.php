@extends('layouts.admin')

@section('title', 'Data Pelanggan - FIXORA Admin')
@section('header_title', 'Manajemen Data Pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Top Action / Stats Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-base text-[#111B35]">Daftar Pelanggan Terdaftar</h3>
            <p class="text-xs text-slate-400">Kelola informasi kontak, riwayat pemesanan, dan alamat pelanggan FIXORA.</p>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.pelanggan.index') }}" method="GET" class="flex items-center gap-2">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, no HP..."
                    class="py-2 pl-9 pr-4 text-xs bg-white/80 backdrop-blur-md border border-slate-200/80 rounded-xl focus:ring-2 focus:ring-[#4778D8] focus:bg-white w-64 transition-all">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#111B35] text-white text-xs font-bold hover:bg-[#4778D8] transition-colors">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.pelanggan.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-500 hover:bg-slate-100">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Customers Glass Card Table -->
    <div class="glass-card rounded-3xl overflow-hidden border border-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-100/70 border-b border-slate-200/80 text-slate-400 uppercase font-bold text-[10px] tracking-wider">
                        <th class="py-3.5 px-4 text-center">No</th>
                        <th class="py-3.5 px-4">Nama Pelanggan</th>
                        <th class="py-3.5 px-4">Kontak (Email / Telepon)</th>
                        <th class="py-3.5 px-4">Alamat Tersimpan</th>
                        <th class="py-3.5 px-4 text-center">Total Pesanan</th>
                        <th class="py-3.5 px-4 text-center">Bergabung Sejak</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $idx => $c)
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="py-4 px-4 text-center text-slate-400 font-mono">
                                {{ $customers->firstItem() + $idx }}
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#111B35] to-[#4778D8] text-white flex items-center justify-center font-bold text-sm shadow-sm shrink-0">
                                        {{ substr($c->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm text-[#111B35]">{{ $c->name }}</div>
                                        <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-0.5">
                                            Customer Aktif
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                                        <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span>{{ $c->email }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-[#4778D8] font-mono text-[11px] font-bold">
                                        <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                        <span>{{ $c->phone ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-600 max-w-xs">
                                @if($c->addresses->count() > 0)
                                    <div class="font-bold text-slate-800 text-[11px] flex items-center gap-1">
                                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500 shrink-0"></i>
                                        <span>{{ $c->addresses->first()->label ?? 'Utama' }}</span>
                                    </div>
                                    <p class="truncate text-[11px] text-slate-500 mt-0.5">
                                        {{ $c->addresses->first()->address }}, {{ $c->addresses->first()->city }}
                                    </p>
                                    @if($c->addresses->count() > 1)
                                        <span class="text-[10px] text-slate-400">+{{ $c->addresses->count() - 1 }} alamat lain</span>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic">Belum menyimpan alamat</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <div class="font-black text-sm text-[#111B35]">
                                    {{ $c->total_bookings }} kali
                                </div>
                                <span class="text-[10px] text-emerald-600 font-bold block">
                                    {{ $c->completed_bookings }} selesai
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center text-slate-500 font-medium">
                                {{ $c->created_at->format('d M Y') }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <a href="{{ route('admin.pelanggan.show', $c->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-[#4778D8] hover:text-white text-slate-600 font-bold text-xs transition-colors">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-2 text-slate-300">
                                    <i data-lucide="users" class="w-6 h-6"></i>
                                </div>
                                <p class="font-bold text-sm text-slate-600">Tidak ada data pelanggan ditemukan</p>
                                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-4 border-t border-slate-100 bg-white/50">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
