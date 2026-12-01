@extends('layouts.main')

@section('title', 'Dashboard - FIXORA')

@section('content')
<div class="bg-[#F5F5F7] min-h-screen py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

        {{-- Welcome --}}
        <div class="bg-white rounded-2xl p-6 border border-black/7 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#1D1D1F] text-white font-black text-xl flex items-center justify-center flex-shrink-0">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#8E8E93] mb-0.5">Selamat datang kembali</div>
                    <h1 class="text-xl font-black text-[#1D1D1F]">{{ $user->name }}</h1>
                    <p class="text-xs text-[#8E8E93]">{{ $user->email }}</p>
                </div>
            </div>
            <a href="{{ route('customer.booking.create') }}" style="background:#1D1D1F;color:#fff;padding:12px 24px;border-radius:999px;font-weight:700;font-size:14px;display:inline-flex;align-items:center;gap:8px;white-space:nowrap;">
                <i data-lucide="plus" style="width:16px;height:16px;"></i>
                Pesan Layanan
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5 text-center border border-black/7">
                <div class="text-2xl font-black text-[#1D1D1F]">{{ $activeBookings->count() }}</div>
                <div class="text-xs text-[#8E8E93] mt-1">Pesanan Aktif</div>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center border border-black/7">
                <div class="text-2xl font-black text-[#15803D]">{{ $completedCount }}</div>
                <div class="text-xs text-[#8E8E93] mt-1">Selesai</div>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center border border-black/7">
                <div class="text-2xl font-black text-[#1D1D1F]">{{ $savedAddresses->count() }}</div>
                <div class="text-xs text-[#8E8E93] mt-1">Alamat Tersimpan</div>
            </div>
        </div>

        {{-- Active Bookings --}}
        @if($activeBookings->count() > 0)
        <div>
            <h2 class="font-semibold text-sm text-[#1D1D1F] mb-3">Pesanan Aktif</h2>
            <div class="space-y-3">
                @foreach($activeBookings as $b)
                @php
                    $badges = ['completed'=>['#ECFDF5','#15803D','Selesai'],'pending'=>['#FFFBEB','#B45309','Menunggu'],'in_progress'=>['#EFF6FF','#1D4ED8','Dikerjakan'],'assigned'=>['#F0FDFA','#0F766E','Ditugaskan'],'cancelled'=>['#FEF2F2','#B91C1C','Dibatal'],'rejected'=>['#FEF2F2','#B91C1C','Ditolak'],'confirmed'=>['#EFF6FF','#1D4ED8','Konfirmasi'],'waiting_quote_approval'=>['#F5F3FF','#6D28D9','Estimasi']];
                    [$bg,$col,$lbl] = $badges[$b->status] ?? ['#F5F5F7','#3A3A3C','Lainnya'];
                @endphp
                <div class="bg-white rounded-2xl p-5 border border-black/7">
                    <div class="flex items-center justify-between flex-wrap gap-3 mb-3">
                        <div>
                            <span class="font-mono font-bold text-xs" style="color:#0071E3;">{{ $b->kode_booking }}</span>
                            <div class="font-semibold text-sm text-[#1D1D1F] mt-0.5">{{ $b->details->pluck('nama_layanan')->join(', ') }}</div>
                        </div>
                        <span style="background:{{ $bg }};color:{{ $col }};padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;">{{ $lbl }}</span>
                    </div>
                    <div class="text-xs text-[#8E8E93] flex gap-4 flex-wrap mb-3">
                        <span>📅 {{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}, {{ substr($b->jam_booking,0,5) }} WIB</span>
                        @if($b->penugasan?->petugas?->user)
                            <span>👤 Teknisi: <strong class="text-[#1D1D1F]">{{ $b->penugasan->petugas->user->name }}</strong></span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-black/5">
                        <span class="font-black text-sm text-[#1D1D1F]">Rp {{ number_format($b->total_harga,0,',','.') }}</span>
                        <a href="{{ route('customer.booking.show', $b->id) }}" style="background:#F5F5F7;color:#1D1D1F;padding:6px 16px;border-radius:999px;font-size:12px;font-weight:600;border:1px solid rgba(0,0,0,0.1);">Detail →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Recent History --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold text-sm text-[#1D1D1F]">Riwayat Pesanan</h2>
                <a href="{{ route('customer.booking.index') }}" style="font-size:12px;font-weight:600;color:#0071E3;">Lihat semua →</a>
            </div>
            @if($recentHistory->count() > 0)
            <div class="bg-white rounded-2xl border border-black/7 overflow-hidden">
                @foreach($recentHistory as $b)
                @php
                    $badges = ['completed'=>['#ECFDF5','#15803D','Selesai'],'pending'=>['#FFFBEB','#B45309','Menunggu'],'in_progress'=>['#EFF6FF','#1D4ED8','Dikerjakan'],'assigned'=>['#F0FDFA','#0F766E','Ditugaskan'],'cancelled'=>['#FEF2F2','#B91C1C','Dibatal'],'rejected'=>['#FEF2F2','#B91C1C','Ditolak'],'confirmed'=>['#EFF6FF','#1D4ED8','Konfirmasi'],'waiting_quote_approval'=>['#F5F3FF','#6D28D9','Estimasi']];
                    [$bg,$col,$lbl] = $badges[$b->status] ?? ['#F5F5F7','#3A3A3C','Lainnya'];
                @endphp
                <a href="{{ route('customer.booking.show', $b->id) }}" class="flex items-center justify-between p-4 border-b border-black/5 last:border-0 hover:bg-[#FAFAFA] transition group">
                    <div>
                        <div class="font-mono text-xs font-bold" style="color:#0071E3;">{{ $b->kode_booking }}</div>
                        <div class="font-medium text-xs text-[#1D1D1F] mt-0.5">{{ $b->details->pluck('nama_layanan')->join(', ') }}</div>
                        <div class="text-[11px] text-[#8E8E93]">{{ \Carbon\Carbon::parse($b->created_at)->format('d M Y') }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span style="background:{{ $bg }};color:{{ $col }};padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;">{{ $lbl }}</span>
                        <i data-lucide="chevron-right" style="width:14px;height:14px;color:#AEAEB2;"></i>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <div class="bg-white rounded-2xl border border-black/7 p-10 text-center">
                <p class="text-sm text-[#8E8E93]">Belum ada pesanan. <a href="{{ route('customer.booking.create') }}" style="color:#0071E3;font-weight:600;">Pesan sekarang →</a></p>
            </div>
            @endif
        </div>

        {{-- Quick Links --}}
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('customer.booking.index') }}" class="bg-white rounded-2xl p-5 border border-black/7 flex items-center gap-3 hover:shadow-sm transition">
                <div class="w-10 h-10 rounded-xl bg-[#F5F5F7] flex items-center justify-center">
                    <i data-lucide="clipboard-list" style="width:20px;height:20px;color:#3A3A3C;"></i>
                </div>
                <div>
                    <div class="font-semibold text-sm text-[#1D1D1F]">Semua Pesanan</div>
                    <div class="text-xs text-[#8E8E93]">Lihat riwayat lengkap</div>
                </div>
            </a>
            <a href="{{ route('customer.address.index') }}" class="bg-white rounded-2xl p-5 border border-black/7 flex items-center gap-3 hover:shadow-sm transition">
                <div class="w-10 h-10 rounded-xl bg-[#F5F5F7] flex items-center justify-center">
                    <i data-lucide="map-pin" style="width:20px;height:20px;color:#3A3A3C;"></i>
                </div>
                <div>
                    <div class="font-semibold text-sm text-[#1D1D1F]">Alamat Tersimpan</div>
                    <div class="text-xs text-[#8E8E93]">Kelola alamat kamu</div>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
