@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - FIXORA')
@section('header_title', 'Manajemen Pesanan')

@section('content')
<div class="space-y-5">

    {{-- Filters --}}
    <div class="apple-card p-5">
        <form method="GET" action="{{ route('admin.booking.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#AEAEB2]"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama pelanggan, teknisi..." class="apple-input pl-9">
            </div>
            <select name="status" class="apple-input w-full sm:w-48">
                <option value="all" {{ request('status','all')==='all'?'selected':'' }}>Semua Status</option>
                <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
                <option value="waiting_quote_approval" {{ request('status')==='waiting_quote_approval'?'selected':'' }}>Estimasi</option>
                <option value="confirmed" {{ request('status')==='confirmed'?'selected':'' }}>Dikonfirmasi</option>
                <option value="assigned" {{ request('status')==='assigned'?'selected':'' }}>Ditugaskan</option>
                <option value="in_progress" {{ request('status')==='in_progress'?'selected':'' }}>Dikerjakan</option>
                <option value="completed" {{ request('status')==='completed'?'selected':'' }}>Selesai</option>
                <option value="cancelled" {{ request('status')==='cancelled'?'selected':'' }}>Dibatalkan</option>
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="apple-input w-full sm:w-40">
            <button type="submit" class="apple-btn apple-btn-dark whitespace-nowrap">
                <i data-lucide="filter" class="w-4 h-4"></i> Filter
            </button>
            @if(request()->hasAny(['q','status','date']))
                <a href="{{ route('admin.booking.index') }}" class="apple-btn apple-btn-secondary whitespace-nowrap">Reset</a>
            @endif
        </form>
    </div>

    {{-- Status Tabs --}}
    <div class="flex gap-2 flex-wrap">
        @php
            $tabs = [
                'all' => ['label'=>'Semua','color'=>''],
                'pending' => ['label'=>'Pending','color'=>'amber'],
                'confirmed' => ['label'=>'Konfirmasi','color'=>'blue'],
                'assigned' => ['label'=>'Ditugaskan','color'=>'teal'],
                'in_progress' => ['label'=>'Dikerjakan','color'=>'indigo'],
                'completed' => ['label'=>'Selesai','color'=>'green'],
                'cancelled' => ['label'=>'Dibatal','color'=>'red'],
            ];
            $curStatus = request('status','all');
        @endphp
        @foreach($tabs as $key => $tab)
            <a href="{{ route('admin.booking.index', array_merge(request()->except(['status','page']), ['status'=>$key])) }}"
               class="apple-btn text-xs py-1.5 px-4 {{ $curStatus===$key ? 'apple-btn-dark' : 'apple-btn-secondary' }}">
                {{ $tab['label'] }}
                <span class="ml-1 {{ $curStatus===$key ? 'text-white/60' : 'text-[#8E8E93]' }}">{{ $statusCounts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="apple-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full apple-table">
                <thead>
                    <tr>
                        <th class="text-left">Kode</th>
                        <th class="text-left">Pelanggan</th>
                        <th class="text-left">Layanan</th>
                        <th class="text-left">Teknisi</th>
                        <th class="text-left">Tanggal</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Total</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td>
                            <a href="{{ route('admin.booking.show', $b->id) }}" class="font-mono font-bold text-[#0071E3] text-xs hover:underline">{{ $b->kode_booking }}</a>
                        </td>
                        <td>
                            <div class="font-medium text-[#1D1D1F] text-xs">{{ $b->nama_penerima }}</div>
                            <div class="text-[#8E8E93] text-[11px]">{{ $b->user?->email }}</div>
                        </td>
                        <td>
                            <span class="text-xs text-[#3A3A3C] max-w-[160px] block truncate">{{ $b->details->pluck('nama_layanan')->join(', ') }}</span>
                        </td>
                        <td>
                            @if($b->penugasan?->petugas?->user)
                                <div class="flex items-center gap-1.5">
                                    <div class="w-5 h-5 rounded-full bg-[#1D1D1F] text-white text-[9px] font-bold flex items-center justify-center">{{ substr($b->penugasan->petugas->user->name,0,1) }}</div>
                                    <span class="text-xs text-[#1D1D1F] font-medium">{{ $b->penugasan->petugas->user->name }}</span>
                                </div>
                            @else
                                <span class="text-xs text-[#AEAEB2]">— Belum ditugaskan</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="text-xs text-[#1D1D1F]">{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}</div>
                            <div class="text-[11px] text-[#8E8E93]">{{ substr($b->jam_booking,0,5) }} WIB</div>
                        </td>
                        <td class="text-center">
                            @php
                                $badges = ['completed'=>['badge-green','Selesai'],'pending'=>['badge-amber','Pending'],'in_progress'=>['badge-blue','Dikerjakan'],'assigned'=>['badge-teal','Ditugaskan'],'cancelled'=>['badge-red','Batal'],'rejected'=>['badge-red','Ditolak'],'confirmed'=>['badge-blue','Konfirmasi'],'waiting_quote_approval'=>['badge-purple','Estimasi']];
                                [$bc,$bl] = $badges[$b->status] ?? ['badge-gray','Lainnya'];
                            @endphp
                            <span class="badge {{ $bc }}">{{ $bl }}</span>
                        </td>
                        <td class="text-right font-semibold text-xs text-[#1D1D1F] whitespace-nowrap">
                            Rp {{ number_format($b->total_harga,0,',','.') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.booking.show', $b->id) }}" class="apple-btn apple-btn-secondary text-xs py-1 px-3">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-16 text-[#8E8E93] text-sm">
                            <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-3 text-[#D1D1D6]"></i>
                            <div>Tidak ada pesanan ditemukan.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
        <div class="p-4 border-t border-black/5">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
