@extends('layouts.admin')

@section('title', 'Dashboard Administrator - FIXORA')
@section('header_title', 'Ringkasan Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- Statistic Cards (5 Metrik Utama) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Pendapatan Lunas -->
        <div class="glass-card p-6 rounded-3xl border border-white shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Pendapatan</span>
                <div class="text-2xl font-black text-[#111B35]">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <span class="text-[11px] text-emerald-600 font-semibold flex items-center gap-1 mt-1">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i> Pembayaran Terverifikasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Total Booking -->
        <div class="glass-card p-6 rounded-3xl border border-white shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Pesanan</span>
                <div class="text-2xl font-black text-[#111B35]">{{ $totalBookings }}</div>
                <span class="text-[11px] text-slate-500 font-medium mt-1 block">
                    {{ $completedBookings }} selesai &bull; {{ $activeBookings }} aktif
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#4778D8] flex items-center justify-center shrink-0">
                <i data-lucide="calendar-check-2" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Perlu Tindakan Admin (Pending & Penawaran) -->
        <div class="glass-card p-6 rounded-3xl border border-white shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Perlu Diproses</span>
                <div class="text-2xl font-black text-amber-600">{{ $pendingBookings }}</div>
                <a href="{{ route('admin.booking.index', ['status' => 'pending']) }}" class="text-[11px] text-[#4778D8] font-bold hover:underline block mt-1">
                    Lihat antrean pending &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Teknisi Siaga -->
        <div class="glass-card p-6 rounded-3xl border border-white shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Teknisi Aktif</span>
                <div class="text-2xl font-black text-[#111B35]">{{ $totalTeknisi }}</div>
                <span class="text-[11px] text-teal-600 font-semibold block mt-1">
                    {{ $availableTeknisi->count() }} teknisi status siap tugas
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-[#20B8A6] flex items-center justify-center shrink-0">
                <i data-lucide="hard-hat" class="w-6 h-6"></i>
            </div>
        </div>

    </div>

    <!-- 2 Kolom: Recent Bookings & Mitra Teknisi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left 8 cols: Tabel Pesanan Terbaru -->
        <div class="lg:col-span-8 glass-card rounded-3xl p-6 sm:p-8 border border-white shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-base text-[#111B35]">Pesanan Masuk Terbaru</h3>
                    <p class="text-xs text-slate-400">Aktivitas booking pelanggan yang membutuhkan tindakan.</p>
                </div>
                <a href="{{ route('admin.booking.index') }}" class="text-xs font-bold text-[#4778D8] hover:underline">
                    Kelola Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase font-semibold">
                            <th class="pb-3 px-3">Kode Booking</th>
                            <th class="pb-3 px-3">Pelanggan</th>
                            <th class="pb-3 px-3">Tanggal Servis</th>
                            <th class="pb-3 px-3">Total Biaya</th>
                            <th class="pb-3 px-3">Status</th>
                            <th class="pb-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentBookings as $bk)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-4 px-3 font-mono font-bold text-[#4778D8]">
                                    <a href="{{ route('admin.booking.show', $bk->id) }}" class="hover:underline">
                                        {{ $bk->kode_booking }}
                                    </a>
                                </td>
                                <td class="py-4 px-3">
                                    <div class="font-bold text-slate-800">{{ $bk->nama_penerima }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $bk->telepon }}</div>
                                </td>
                                <td class="py-4 px-3 text-slate-600">
                                    {{ \Carbon\Carbon::parse($bk->tanggal_booking)->translatedFormat('d M Y') }}
                                    <span class="block text-[11px] text-slate-400">{{ substr($bk->jam_booking, 0, 5) }} WIB</span>
                                </td>
                                <td class="py-4 px-3 font-black text-[#111B35]">
                                    Rp {{ number_format($bk->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-3">
                                    @if($bk->status === 'completed')
                                        <span class="badge-status bg-emerald-50 text-emerald-700">Selesai</span>
                                    @elseif($bk->status === 'in_progress')
                                        <span class="badge-status bg-blue-50 text-blue-700">Pengerjaan</span>
                                    @elseif($bk->status === 'assigned')
                                        <span class="badge-status bg-teal-50 text-teal-700">Ditugaskan</span>
                                    @elseif($bk->status === 'waiting_quote_approval')
                                        <span class="badge-status bg-purple-50 text-purple-700">Estimasi</span>
                                    @elseif($bk->status === 'pending')
                                        <span class="badge-status bg-amber-50 text-amber-700">Pending</span>
                                    @else
                                        <span class="badge-status bg-slate-100 text-slate-700">{{ $bk->status }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-3 text-right">
                                    <a href="{{ route('admin.booking.show', $bk->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-[#4778D8] hover:text-white text-slate-700 font-semibold transition-colors">
                                        <span>Proses</span>
                                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-slate-400">Belum ada data pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right 4 cols: Status Mitra Teknisi & Shortcut -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Card Ketersediaan Teknisi -->
            <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-base text-[#111B35]">Status Mitra Teknisi</h3>
                    <a href="{{ route('admin.teknisi.index') }}" class="text-xs font-bold text-[#4778D8] hover:underline">Semua</a>
                </div>

                <div class="space-y-3">
                    @foreach($availableTeknisi as $ptg)
                        <div class="p-3.5 rounded-2xl bg-[#F3F6FC] flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-teal-100 text-[#20B8A6] flex items-center justify-center font-bold text-xs">
                                    {{ substr($ptg->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-[#111B35]">{{ $ptg->user->name }}</h4>
                                    <p class="text-[10px] text-slate-400 line-clamp-1">{{ $ptg->keahlian }}</p>
                                </div>
                            </div>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500" title="Tersedia"></span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Action Shortcut Card -->
            <div class="bg-gradient-to-br from-[#111B35] to-[#1A2E5A] text-white rounded-3xl p-6 shadow-md">
                <h4 class="font-bold text-base mb-2">Akses Cepat Pengelolaan</h4>
                <p class="text-xs text-slate-300 mb-4 leading-relaxed">
                    Tambah jasa baru atau cetak rekapitulasi laporan transaksi untuk penilaian UAS.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                    <a href="{{ route('admin.layanan.create') }}" class="p-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-center transition-colors">
                        + Layanan Baru
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="p-2.5 rounded-xl bg-[#20B8A6] hover:bg-[#169989] text-center text-white transition-colors">
                        Rekap Laporan
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
