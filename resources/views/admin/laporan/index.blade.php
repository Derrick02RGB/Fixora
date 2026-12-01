@extends('layouts.admin')

@section('title', 'Laporan & Rekap - FIXORA Admin')
@section('header_title', 'Laporan & Rekapitulasi Transaksi')

@section('content')
<div class="space-y-5">

    {{-- Filter --}}
    <div class="apple-card p-5">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="space-y-4">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Mode Periode</label>
                    <select name="periode_mode" id="periode_mode" class="apple-input" onchange="togglePeriode(this.value)">
                        <option value="bulanan" {{ $periodeMode==='bulanan'?'selected':'' }}>Bulanan</option>
                        <option value="rentang" {{ $periodeMode==='rentang'?'selected':'' }}>Rentang Tanggal</option>
                        <option value="semua" {{ $periodeMode==='semua'?'selected':'' }}>Semua Periode</option>
                    </select>
                </div>

                <div id="col_bulan" class="col-span-2 md:col-span-1 {{ $periodeMode!=='bulanan'?'hidden':'' }}">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Bulan</label>
                    <input type="month" name="bulan" value="{{ $bulan }}" class="apple-input">
                </div>

                <div id="col_range" class="col-span-2 md:col-span-2 {{ $periodeMode!=='rentang'?'hidden':'' }} flex gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Dari</label>
                        <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="apple-input">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Sampai</label>
                        <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="apple-input">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Status</label>
                    <select name="status" class="apple-input">
                        <option value="all" {{ $status==='all'?'selected':'' }}>Semua Status</option>
                        <option value="completed" {{ $status==='completed'?'selected':'' }}>Selesai</option>
                        <option value="in_progress" {{ $status==='in_progress'?'selected':'' }}>Dikerjakan</option>
                        <option value="pending" {{ $status==='pending'?'selected':'' }}>Pending</option>
                        <option value="confirmed" {{ $status==='confirmed'?'selected':'' }}>Dikonfirmasi</option>
                        <option value="cancelled" {{ $status==='cancelled'?'selected':'' }}>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Cari Nama / Kode</label>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Nama atau kode..." class="apple-input">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="apple-btn apple-btn-dark">
                    <i data-lucide="filter" class="w-4 h-4"></i> Terapkan Filter
                </button>
                <a href="{{ route('admin.laporan.print', request()->query()) }}" target="_blank" class="apple-btn apple-btn-secondary">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak Laporan
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="apple-btn apple-btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-card">
            <div class="text-xs font-semibold text-[#8E8E93] uppercase mb-2">Total Pesanan</div>
            <div class="text-2xl font-black text-[#1D1D1F]">{{ $totalBookings }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">{{ $periodeMode==='semua' ? 'Semua waktu' : ($periodeMode==='bulanan' ? \Carbon\Carbon::createFromFormat('Y-m',$bulan)->translatedFormat('F Y') : $startDate.' s/d '.$endDate) }}</div>
        </div>
        <div class="stat-card">
            <div class="text-xs font-semibold text-[#8E8E93] uppercase mb-2">Selesai</div>
            <div class="text-2xl font-black text-[#15803D]">{{ $completedCount }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">{{ $totalBookings > 0 ? round($completedCount/$totalBookings*100,1) : 0 }}% dari total</div>
        </div>
        <div class="stat-card">
            <div class="text-xs font-semibold text-[#8E8E93] uppercase mb-2">Dibatalkan</div>
            <div class="text-2xl font-black text-[#B91C1C]">{{ $cancelledCount }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Reject + Cancel</div>
        </div>
        <div class="stat-card">
            <div class="text-xs font-semibold text-[#8E8E93] uppercase mb-2">Pendapatan Lunas</div>
            <div class="text-xl font-black text-[#1D1D1F]">Rp {{ number_format($totalRevenue,0,',','.') }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Nilai order: Rp {{ number_format($totalNilaiOrder,0,',','.') }}</div>
        </div>
    </div>

    {{-- Teknisi Breakdown --}}
    @if($teknisiBreakdown->where('jumlah_tugas','>',0)->count() > 0)
    <div class="apple-card overflow-hidden">
        <div class="p-5 border-b border-black/5">
            <h2 class="font-semibold text-sm text-[#1D1D1F]">Pembagian Persenan Teknisi</h2>
            <p class="text-xs text-[#8E8E93] mt-0.5">Berdasarkan tugas pada periode & filter yang dipilih</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full apple-table">
                <thead>
                    <tr>
                        <th class="text-left">Teknisi</th>
                        <th class="text-center">Jml Tugas</th>
                        <th class="text-center">% Porsi</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-right">Nilai Order</th>
                        <th class="text-center">% Komisi</th>
                        <th class="text-right">Pendapatan Teknisi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teknisiBreakdown->where('jumlah_tugas','>',0) as $t)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-[#1D1D1F] text-white text-[10px] font-bold flex items-center justify-center">
                                    {{ substr($t->nama,0,1) }}
                                </div>
                                <span class="font-medium text-xs text-[#1D1D1F]">{{ $t->nama }}</span>
                            </div>
                        </td>
                        <td class="text-center font-semibold text-xs">{{ $t->jumlah_tugas }}</td>
                        <td class="text-center">
                            <div class="flex items-center gap-2 justify-center">
                                <div class="w-16 h-1.5 bg-[#F5F5F7] rounded-full overflow-hidden">
                                    <div class="h-full rounded-full bg-[#1D1D1F]" style="width:{{ min($t->porsi_persen,100) }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-[#1D1D1F]">{{ $t->porsi_persen }}%</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-green">{{ $t->selesai_count }}</span>
                        </td>
                        <td class="text-right text-xs font-semibold text-[#1D1D1F]">
                            Rp {{ number_format($t->nilai_order,0,',','.') }}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-blue">{{ $t->komisi_persen }}%</span>
                        </td>
                        <td class="text-right font-black text-sm text-[#15803D]">
                            Rp {{ number_format($t->pendapatan_teknisi,0,',','.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right font-bold text-xs text-[#8E8E93] py-3 px-4">Total Pendapatan Teknisi:</td>
                        <td class="text-right font-black text-sm text-[#1D1D1F] py-3 px-4">
                            Rp {{ number_format($teknisiBreakdown->sum('pendapatan_teknisi'),0,',','.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @endif

    {{-- Transaction List --}}
    <div class="apple-card overflow-hidden">
        <div class="p-5 border-b border-black/5 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-sm text-[#1D1D1F]">Rincian Transaksi</h2>
                <p class="text-xs text-[#8E8E93] mt-0.5">{{ $totalBookings }} transaksi ditemukan</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full apple-table">
                <thead>
                    <tr>
                        <th class="text-left">#</th>
                        <th class="text-left">Kode</th>
                        <th class="text-left">Tanggal</th>
                        <th class="text-left">Pelanggan</th>
                        <th class="text-left">Layanan</th>
                        <th class="text-left">Teknisi</th>
                        <th class="text-left">Bayar</th>
                        <th class="text-right">Total</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $idx => $b)
                    <tr>
                        <td class="text-[#8E8E93] text-xs">{{ $idx+1 }}</td>
                        <td>
                            <a href="{{ route('admin.booking.show', $b->id) }}" class="font-mono font-bold text-[#0071E3] text-xs hover:underline">{{ $b->kode_booking }}</a>
                        </td>
                        <td class="text-xs text-[#1D1D1F] whitespace-nowrap">{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}</td>
                        <td class="font-medium text-xs text-[#1D1D1F]">{{ $b->nama_penerima }}</td>
                        <td class="max-w-[160px]">
                            <span class="text-xs text-[#3A3A3C] truncate block">{{ $b->details->pluck('nama_layanan')->join(', ') }}</span>
                        </td>
                        <td class="text-xs text-[#1D1D1F]">{{ $b->penugasan?->petugas?->user?->name ?? '—' }}</td>
                        <td class="text-xs uppercase text-[#8E8E93] font-semibold">{{ $b->pembayaran?->metode_pembayaran ?? '—' }}</td>
                        <td class="text-right font-semibold text-xs text-[#1D1D1F] whitespace-nowrap">Rp {{ number_format($b->total_harga,0,',','.') }}</td>
                        <td class="text-center">
                            @php
                                $badges = ['completed'=>['badge-green','Selesai'],'pending'=>['badge-amber','Pending'],'in_progress'=>['badge-blue','Dikerjakan'],'assigned'=>['badge-teal','Ditugaskan'],'cancelled'=>['badge-red','Batal'],'rejected'=>['badge-red','Ditolak'],'confirmed'=>['badge-blue','Konfirmasi'],'waiting_quote_approval'=>['badge-purple','Estimasi']];
                                [$bc,$bl] = $badges[$b->status] ?? ['badge-gray','Lainnya'];
                            @endphp
                            <span class="badge {{ $bc }}">{{ $bl }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-16 text-[#8E8E93] text-sm">
                            <i data-lucide="file-x" class="w-10 h-10 mx-auto mb-3 text-[#D1D1D6]"></i>
                            Tidak ada data transaksi pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePeriode(val) {
    document.getElementById('col_bulan').classList.toggle('hidden', val !== 'bulanan');
    document.getElementById('col_range').classList.toggle('hidden', val !== 'rentang');
}
</script>
@endpush
@endsection
