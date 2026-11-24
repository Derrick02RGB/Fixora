@extends('layouts.main')

@section('title', 'Dashboard Pelanggan - FIXORA')

@section('content')
<div class="py-10 bg-[#F3F6FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Banner -->
        <div class="glass-card rounded-3xl p-8 mb-8 border border-white flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[#111B35] to-[#4778D8] text-white flex items-center justify-center font-bold text-2xl shadow-md">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <span class="text-xs font-bold text-[#20B8A6] uppercase tracking-wider">Customer Portal</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#111B35]">
                        Halo, {{ $user->name }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola pesanan jasa rumah Anda dengan mudah di FIXORA.</p>
                </div>
            </div>

            <div class="flex items-center gap-3 w-full md:w-auto">
                <a href="{{ route('customer.booking.create') }}" class="w-full md:w-auto px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] hover:opacity-95 text-white font-bold text-sm shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Pesan Layanan Baru</span>
                </a>
            </div>
        </div>

        <!-- Quick Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <div class="glass-card rounded-3xl p-6 border border-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-400 uppercase">Pesanan Aktif</span>
                    <span class="w-8 h-8 rounded-xl bg-blue-50 text-[#4778D8] flex items-center justify-center">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#111B35]">{{ $activeBookings->count() }}</div>
                <span class="text-[11px] text-slate-400">Sedang diproses / dijadwalkan</span>
            </div>

            <div class="glass-card rounded-3xl p-6 border border-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-400 uppercase">Pesanan Selesai</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#111B35]">{{ $completedCount }}</div>
                <span class="text-[11px] text-slate-400">Pekerjaan tuntas</span>
            </div>

            <div class="glass-card rounded-3xl p-6 border border-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-400 uppercase">Alamat Tersimpan</span>
                    <span class="w-8 h-8 rounded-xl bg-teal-50 text-[#20B8A6] flex items-center justify-center">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#111B35]">{{ $savedAddresses->count() }}</div>
                <a href="{{ route('customer.address.index') }}" class="text-[11px] font-bold text-[#4778D8] hover:underline">Kelola Alamat &rarr;</a>
            </div>
        </div>

        <!-- Active Bookings Alert / Cards -->
        @if($activeBookings->count() > 0)
            <div class="mb-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg text-[#111B35] flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#4778D8] animate-pulse"></span>
                        Pesanan Sedang Berjalan
                    </h3>
                    <a href="{{ route('customer.booking.index', ['tab' => 'active']) }}" class="text-xs font-bold text-[#4778D8] hover:underline">
                        Lihat Semua Aktif
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($activeBookings as $active)
                        <div class="glass-card rounded-3xl p-6 border border-white shadow-md relative overflow-hidden">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <span class="font-mono text-xs font-bold text-[#4778D8]">{{ $active->kode_booking }}</span>
                                    <div class="text-xs text-slate-400 mt-0.5">
                                        Jadwal: {{ \Carbon\Carbon::parse($active->tanggal_booking)->translatedFormat('l, d F Y') }} &bull; {{ substr($active->jam_booking, 0, 5) }} WIB
                                    </div>
                                </div>
                                @if($active->status === 'pending')
                                    <span class="badge-status bg-amber-50 text-amber-700 border border-amber-200">Menunggu Konfirmasi</span>
                                @elseif($active->status === 'waiting_quote_approval')
                                    <span class="badge-status bg-purple-50 text-purple-700 border border-purple-200 animate-pulse">Konfirmasi Estimasi Harga</span>
                                @elseif($active->status === 'confirmed')
                                    <span class="badge-status bg-blue-50 text-blue-700 border border-blue-200">Dikonfirmasi</span>
                                @elseif($active->status === 'assigned')
                                    <span class="badge-status bg-teal-50 text-teal-700 border border-teal-200">Teknisi Ditugaskan</span>
                                @elseif($active->status === 'in_progress')
                                    <span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200 animate-pulse">Dalam Pengerjaan</span>
                                @endif
                            </div>

                            <!-- Services List in this booking -->
                            <div class="bg-white/80 rounded-2xl p-4 border border-slate-100 mb-4 space-y-2">
                                @foreach($active->details as $d)
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-medium text-slate-800">{{ $d->nama_layanan }} (x{{ $d->jumlah }})</span>
                                        <span class="font-bold text-[#111B35]">
                                            @if($d->tipe_harga === 'estimasi' && !$d->harga_penawaran)
                                                <span class="text-amber-600 font-semibold">Estimasi</span>
                                            @else
                                                Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between pt-2">
                                <div>
                                    <span class="text-[10px] text-slate-400 block">Total Biaya:</span>
                                    <span class="text-base font-black text-[#111B35]">Rp {{ number_format($active->total_harga, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('customer.booking.show', $active->id) }}" class="px-4 py-2 rounded-xl bg-[#111B35] hover:bg-[#4778D8] text-white text-xs font-bold transition-colors flex items-center gap-1.5">
                                    <span>Lihat Detail</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Recent Booking History Table -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-lg text-[#111B35]">Riwayat Pesanan Terbaru</h3>
                    <p class="text-xs text-slate-500">Semua aktivitas pemesanan jasa yang pernah Anda buat.</p>
                </div>
                <a href="{{ route('customer.booking.index') }}" class="text-xs font-bold text-[#4778D8] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if($recentHistory->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 uppercase font-semibold">
                                <th class="pb-3 px-3">Kode</th>
                                <th class="pb-3 px-3">Tanggal Servis</th>
                                <th class="pb-3 px-3">Layanan</th>
                                <th class="pb-3 px-3">Total Biaya</th>
                                <th class="pb-3 px-3">Status</th>
                                <th class="pb-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentHistory as $item)
                                <tr class="hover:bg-white/50 transition-colors">
                                    <td class="py-4 px-3 font-mono font-bold text-[#4778D8]">
                                        {{ $item->kode_booking }}
                                    </td>
                                    <td class="py-4 px-3 text-slate-600">
                                        {{ \Carbon\Carbon::parse($item->tanggal_booking)->translatedFormat('d M Y') }}
                                        <span class="block text-[11px] text-slate-400">{{ substr($item->jam_booking, 0, 5) }} WIB</span>
                                    </td>
                                    <td class="py-4 px-3 font-medium text-slate-800">
                                        {{ $item->details->pluck('nama_layanan')->join(', ') }}
                                    </td>
                                    <td class="py-4 px-3 font-black text-[#111B35]">
                                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-3">
                                        @if($item->status === 'completed')
                                            <span class="badge-status bg-emerald-50 text-emerald-700">Selesai</span>
                                        @elseif($item->status === 'in_progress')
                                            <span class="badge-status bg-blue-50 text-blue-700">Pengerjaan</span>
                                        @elseif($item->status === 'assigned')
                                            <span class="badge-status bg-teal-50 text-teal-700">Ditugaskan</span>
                                        @elseif($item->status === 'waiting_quote_approval')
                                            <span class="badge-status bg-purple-50 text-purple-700">Tawaran Harga</span>
                                        @elseif($item->status === 'pending')
                                            <span class="badge-status bg-amber-50 text-amber-700">Pending</span>
                                        @elseif(in_array($item->status, ['rejected', 'cancelled']))
                                            <span class="badge-status bg-rose-50 text-rose-700">Dibatalkan</span>
                                        @else
                                            <span class="badge-status bg-slate-100 text-slate-700">{{ $item->status }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 text-right">
                                        <a href="{{ route('customer.booking.show', $item->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-[#4778D8] hover:text-white text-slate-700 font-semibold transition-colors">
                                            <span>Detail</span>
                                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-xs text-slate-400 mb-4">Belum ada riwayat pesanan.</p>
                    <a href="{{ route('customer.booking.create') }}" class="px-5 py-2.5 rounded-xl bg-[#4778D8] text-white text-xs font-bold inline-block">
                        Mulai Pesan Layanan
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
