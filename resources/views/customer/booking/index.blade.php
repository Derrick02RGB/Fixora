@extends('layouts.main')

@section('title', 'Riwayat Pesanan - FIXORA')

@section('content')
<div class="bg-[#F5F5F7] min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-5">

        <div class="flex items-center justify-between">
            <h1 class="font-black text-xl text-[#1D1D1F]">Pesanan Saya</h1>
            <a href="{{ route('customer.booking.create') }}" style="background:#1D1D1F;color:#fff;padding:10px 20px;border-radius:999px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:7px;">
                <i data-lucide="plus" style="width:15px;height:15px;"></i> Pesan Baru
            </a>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('customer.booking.index') }}" class="bg-white rounded-2xl p-4 border border-black/7 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#AEAEB2;"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode, layanan, nama teknisi..." style="width:100%;border:1px solid rgba(0,0,0,0.12);border-radius:10px;padding:9px 13px 9px 38px;font-size:13.5px;outline:none;background:#fff;color:#1D1D1F;">
            </div>
            <select name="status" style="border:1px solid rgba(0,0,0,0.12);border-radius:10px;padding:9px 13px;font-size:13.5px;min-width:160px;outline:none;background:#fff;color:#1D1D1F;" onchange="this.form.submit()">
                <option value="all" {{ $statusFilter==='all'?'selected':'' }}>Semua Status</option>
                <option value="pending" {{ $statusFilter==='pending'?'selected':'' }}>Menunggu</option>
                <option value="waiting_quote_approval" {{ $statusFilter==='waiting_quote_approval'?'selected':'' }}>Estimasi Harga</option>
                <option value="confirmed" {{ $statusFilter==='confirmed'?'selected':'' }}>Dikonfirmasi</option>
                <option value="assigned" {{ $statusFilter==='assigned'?'selected':'' }}>Ditugaskan</option>
                <option value="in_progress" {{ $statusFilter==='in_progress'?'selected':'' }}>Dikerjakan</option>
                <option value="completed" {{ $statusFilter==='completed'?'selected':'' }}>Selesai</option>
                <option value="cancelled" {{ $statusFilter==='cancelled'?'selected':'' }}>Dibatalkan</option>
            </select>
            <button type="submit" style="background:#1D1D1F;color:#fff;padding:10px 18px;border-radius:999px;font-weight:600;font-size:13px;display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                <i data-lucide="filter" style="width:15px;height:15px;"></i> Filter
            </button>
            @if($search || $statusFilter !== 'all')
                <a href="{{ route('customer.booking.index') }}" style="background:#F5F5F7;color:#1D1D1F;padding:10px 16px;border-radius:999px;font-weight:600;font-size:13px;border:1px solid rgba(0,0,0,0.1);white-space:nowrap;">Reset</a>
            @endif
        </form>

        {{-- Tabs --}}
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
            @php $curTab = $statusFilter !== 'all' ? '' : $tab; @endphp
            @foreach([['tab'=>'all','label'=>'Semua'],['tab'=>'active','label'=>'Aktif'],['tab'=>'completed','label'=>'Selesai'],['tab'=>'cancelled','label'=>'Dibatal']] as $t)
            <a href="{{ route('customer.booking.index', ['tab'=>$t['tab']]) }}"
               style="padding:7px 16px;border-radius:999px;font-size:12px;font-weight:600;{{ ($curTab===$t['tab'] && !request('status') || (!$curTab && $t['tab']==='all' && $statusFilter==='all')) ? 'background:#1D1D1F;color:#fff;' : 'background:#F5F5F7;color:#1D1D1F;border:1px solid rgba(0,0,0,0.1);' }}">
                {{ $t['label'] }}
            </a>
            @endforeach
        </div>

        {{-- List --}}
        @if($bookings->count() > 0)
        <div class="space-y-3">
            @foreach($bookings as $b)
            @php
                $badges = ['completed'=>['#ECFDF5','#15803D','Selesai'],'pending'=>['#FFFBEB','#B45309','Menunggu'],'in_progress'=>['#EFF6FF','#1D4ED8','Dikerjakan'],'assigned'=>['#F0FDFA','#0F766E','Ditugaskan'],'cancelled'=>['#FEF2F2','#B91C1C','Dibatal'],'rejected'=>['#FEF2F2','#B91C1C','Ditolak'],'confirmed'=>['#EFF6FF','#1D4ED8','Konfirmasi'],'waiting_quote_approval'=>['#F5F3FF','#6D28D9','Estimasi']];
                [$bg,$col,$lbl] = $badges[$b->status] ?? ['#F5F5F7','#3A3A3C','Lainnya'];
            @endphp
            <div class="bg-white rounded-2xl border border-black/7 p-5">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <div>
                        <span class="font-mono font-bold text-xs" style="color:#0071E3;">{{ $b->kode_booking }}</span>
                        <div class="font-semibold text-sm text-[#1D1D1F] mt-0.5">{{ $b->details->pluck('nama_layanan')->join(', ') }}</div>
                        <div class="text-xs text-[#8E8E93] mt-0.5">
                            {{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}, {{ substr($b->jam_booking,0,5) }} WIB
                            @if($b->penugasan?->petugas?->user)
                                · Teknisi: <strong class="text-[#1D1D1F]">{{ $b->penugasan->petugas->user->name }}</strong>
                            @endif
                        </div>
                    </div>
                    <span style="background:{{ $bg }};color:{{ $col }};padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;white-space:nowrap;flex-shrink:0;">{{ $lbl }}</span>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-black/5">
                    <span class="font-black text-sm text-[#1D1D1F]">Rp {{ number_format($b->total_harga,0,',','.') }}</span>
                    <div class="flex gap-2">
                        @if($b->status === 'completed' && !$b->ulasan)
                        <a href="{{ route('customer.booking.show', $b->id) }}#review" style="background:#0071E3;color:#fff;padding:7px 14px;border-radius:999px;font-size:12px;font-weight:600;">Beri Ulasan</a>
                        @endif
                        <a href="{{ route('customer.booking.show', $b->id) }}" style="background:#F5F5F7;color:#1D1D1F;padding:7px 14px;border-radius:999px;font-size:12px;font-weight:600;border:1px solid rgba(0,0,0,0.1);">Detail →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div>{{ $bookings->links() }}</div>
        @else
        <div class="bg-white rounded-2xl border border-black/7 p-16 text-center">
            <p class="text-sm text-[#8E8E93] mb-4">Tidak ada pesanan ditemukan.</p>
            <a href="{{ route('customer.booking.create') }}" style="background:#1D1D1F;color:#fff;padding:12px 24px;border-radius:999px;font-weight:700;font-size:14px;display:inline-block;">Pesan Layanan Sekarang</a>
        </div>
        @endif

    </div>
</div>
@endsection
