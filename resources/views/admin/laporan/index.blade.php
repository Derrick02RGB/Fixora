@extends('layouts.admin')

@section('title', 'Laporan & Rekap Transaksi - FIXORA Admin')
@section('header_title', 'Laporan & Rekapitulasi Transaksi')

@section('content')
<div class="space-y-6">
    
    <!-- Filter Card -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status Booking</label>
                <select name="status" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                    <option value="all">Semua Status</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>Dalam Pengerjaan</option>
                    <option value="assigned" {{ $status === 'assigned' ? 'selected' : '' }}>Ditugaskan</option>
                    <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="sm:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 py-2.5 bg-[#111B35] hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-colors">
                    Filter Laporan
                </button>
                <a href="{{ route('admin.laporan.print', request()->all()) }}" target="_blank" class="px-4 py-2.5 bg-[#4778D8] hover:bg-[#3560BC] text-white rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 shadow-md">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Omset Lunas</span>
            <div class="text-2xl font-black text-[#111B35]">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-emerald-600 font-semibold block mt-1">Periode terpilih</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Transaksi</span>
            <div class="text-2xl font-black text-[#111B35]">{{ $totalBookings }}</div>
            <span class="text-[11px] text-slate-400 block mt-1">Pesanan masuk</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Pesanan Tuntas</span>
            <div class="text-2xl font-black text-emerald-600">{{ $completedCount }}</div>
            <span class="text-[11px] text-emerald-700 block mt-1">Pekerjaan selesai</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Batal / Ditolak</span>
            <div class="text-2xl font-black text-rose-600">{{ $cancelledCount }}</div>
            <span class="text-[11px] text-rose-700 block mt-1">Tidak terealisasi</span>
        </div>
    </div>

    <!-- Report Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-[#111B35]">Rincian Transaksi Layanan</h3>
            <span class="text-xs text-slate-400">Menampilkan {{ $bookings->count() }} data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase font-semibold">
                        <th class="pb-3 px-3">No</th>
                        <th class="pb-3 px-3">Kode Booking</th>
                        <th class="pb-3 px-3">Tanggal</th>
                        <th class="pb-3 px-3">Pelanggan</th>
                        <th class="pb-3 px-3">Layanan</th>
                        <th class="pb-3 px-3">Teknisi</th>
                        <th class="pb-3 px-3">Metode Bayar</th>
                        <th class="pb-3 px-3 text-right">Nilai Total</th>
                        <th class="pb-3 px-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $idx => $b)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-3 text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3 px-3 font-mono font-bold text-[#4778D8]">
                                <a href="{{ route('admin.booking.show', $b->id) }}" class="hover:underline">
                                    {{ $b->kode_booking }}
                                </a>
                            </td>
                            <td class="py-3 px-3 text-slate-600">
                                {{ \Carbon\Carbon::parse($b->tanggal_booking)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3 px-3 font-bold text-slate-800">
                                {{ $b->nama_penerima }}
                            </td>
                            <td class="py-3 px-3 text-slate-600 max-w-[200px] truncate" title="{{ $b->details->pluck('nama_layanan')->join(', ') }}">
                                {{ $b->details->pluck('nama_layanan')->join(', ') }}
                            </td>
                            <td class="py-3 px-3">
                                {{ $b->penugasan?->petugas?->user?->name ?? '-' }}
                            </td>
                            <td class="py-3 px-3 uppercase text-[11px] font-semibold text-slate-600">
                                {{ $b->pembayaran?->metode_pembayaran ?? '-' }}
                            </td>
                            <td class="py-3 px-3 text-right font-black text-[#111B35] font-mono">
                                Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-center">
                                @if($b->status === 'completed')
                                    <span class="badge-status bg-emerald-50 text-emerald-700">Selesai</span>
                                @elseif($b->status === 'in_progress')
                                    <span class="badge-status bg-blue-50 text-blue-700">Pengerjaan</span>
                                @elseif($b->status === 'assigned')
                                    <span class="badge-status bg-teal-50 text-teal-700">Ditugaskan</span>
                                @elseif($b->status === 'waiting_quote_approval')
                                    <span class="badge-status bg-purple-50 text-purple-700">Estimasi</span>
                                @elseif($b->status === 'confirmed')
                                    <span class="badge-status bg-blue-50 text-blue-700">Dikonfirmasi</span>
                                @elseif($b->status === 'pending')
                                    <span class="badge-status bg-amber-50 text-amber-700">Pending</span>
                                @else
                                    <span class="badge-status bg-rose-50 text-rose-700">Batal</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-10 text-slate-400">Tidak ada data transaksi pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
