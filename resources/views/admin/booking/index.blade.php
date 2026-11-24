@extends('layouts.admin')

@section('title', 'Kelola Pesanan - FIXORA Admin')
@section('header_title', 'Kelola Pesanan & Booking')

@section('content')
<div class="space-y-6">
    
    <!-- Status Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar">
        @php
            $tabList = [
                'all' => ['label' => 'Semua', 'count' => $statusCounts['all']],
                'pending' => ['label' => 'Pending', 'count' => $statusCounts['pending']],
                'waiting_quote_approval' => ['label' => 'Estimasi Biaya', 'count' => $statusCounts['waiting_quote_approval']],
                'confirmed' => ['label' => 'Dikonfirmasi', 'count' => $statusCounts['confirmed']],
                'assigned' => ['label' => 'Ditugaskan', 'count' => $statusCounts['assigned']],
                'in_progress' => ['label' => 'Pengerjaan', 'count' => $statusCounts['in_progress']],
                'completed' => ['label' => 'Selesai', 'count' => $statusCounts['completed']],
                'cancelled' => ['label' => 'Dibatalkan', 'count' => $statusCounts['cancelled']],
            ];
        @endphp

        @foreach($tabList as $key => $t)
            <a href="{{ route('admin.booking.index', array_merge(request()->except('page'), ['status' => $key])) }}" 
                class="px-4 py-2 rounded-2xl text-xs font-bold shrink-0 transition-all flex items-center gap-2 {{ $status === $key ? 'bg-[#111B35] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80' }}">
                <span>{{ $t['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $status === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ $t['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.booking.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="md:col-span-6 relative">
                <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode booking, nama pemesan, telepon..."
                    class="w-full pl-11 pr-4 py-2.5 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
            </div>

            <div class="md:col-span-4">
                <input type="date" name="date" value="{{ request('date') }}"
                    class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2.5 bg-[#4778D8] hover:bg-[#3560BC] text-white rounded-xl text-xs font-bold transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.booking.index') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition-colors" title="Reset">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase font-semibold">
                        <th class="pb-3 px-3">Kode</th>
                        <th class="pb-3 px-3">Pelanggan</th>
                        <th class="pb-3 px-3">Jadwal Servis</th>
                        <th class="pb-3 px-3">Layanan</th>
                        <th class="pb-3 px-3">Teknisi</th>
                        <th class="pb-3 px-3">Total Biaya</th>
                        <th class="pb-3 px-3">Status</th>
                        <th class="pb-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-3 font-mono font-bold text-[#4778D8]">
                                <a href="{{ route('admin.booking.show', $item->id) }}" class="hover:underline">
                                    {{ $item->kode_booking }}
                                </a>
                            </td>
                            <td class="py-4 px-3">
                                <div class="font-bold text-slate-800">{{ $item->nama_penerima }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $item->telepon }}</div>
                            </td>
                            <td class="py-4 px-3 text-slate-600">
                                {{ \Carbon\Carbon::parse($item->tanggal_booking)->translatedFormat('d M Y') }}
                                <span class="block text-[11px] text-slate-400">{{ substr($item->jam_booking, 0, 5) }} WIB</span>
                            </td>
                            <td class="py-4 px-3">
                                <div class="max-w-[200px] truncate font-medium text-slate-700" title="{{ $item->details->pluck('nama_layanan')->join(', ') }}">
                                    {{ $item->details->pluck('nama_layanan')->join(', ') }}
                                </div>
                                <span class="text-[10px] text-slate-400">Total {{ $item->details->count() }} layanan</span>
                            </td>
                            <td class="py-4 px-3">
                                @if($item->penugasan && $item->penugasan->petugas)
                                    <span class="font-bold text-slate-800">{{ $item->penugasan->petugas->user->name }}</span>
                                    <span class="block text-[10px] text-teal-600 font-semibold">{{ strtoupper($item->penugasan->status_tugas) }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-4 px-3">
                                <div class="font-black text-[#111B35]">
                                    Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </div>
                                @if($item->pembayaran)
                                    <span class="text-[10px] font-semibold {{ $item->pembayaran->status_pembayaran === 'lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                                        {{ strtoupper(str_replace('_', ' ', $item->pembayaran->status_pembayaran)) }}
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400">Belum bayar</span>
                                @endif
                            </td>
                            <td class="py-4 px-3">
                                @if($item->status === 'completed')
                                    <span class="badge-status bg-emerald-50 text-emerald-700">Selesai</span>
                                @elseif($item->status === 'in_progress')
                                    <span class="badge-status bg-blue-50 text-blue-700 animate-pulse">Pengerjaan</span>
                                @elseif($item->status === 'assigned')
                                    <span class="badge-status bg-teal-50 text-teal-700">Ditugaskan</span>
                                @elseif($item->status === 'waiting_quote_approval')
                                    <span class="badge-status bg-purple-50 text-purple-700">Estimasi</span>
                                @elseif($item->status === 'confirmed')
                                    <span class="badge-status bg-blue-50 text-blue-700">Dikonfirmasi</span>
                                @elseif($item->status === 'pending')
                                    <span class="badge-status bg-amber-50 text-amber-700">Pending</span>
                                @else
                                    <span class="badge-status bg-rose-50 text-rose-700">Batal</span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.booking.show', $item->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-[#4778D8] hover:text-white text-slate-700 font-semibold transition-colors" title="Kelola & Detail">
                                        Proses
                                    </a>
                                    <a href="{{ route('admin.booking.invoice', $item->id) }}" target="_blank" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors" title="Cetak Invoice">
                                        <i data-lucide="printer" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-10 text-slate-400">Tidak ada pesanan pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-6">
            {{ $bookings->links() }}
        </div>
    </div>

</div>
@endsection
