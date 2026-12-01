<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi FIXORA - {{ $startDate }} s/d {{ $endDate }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        * { font-family: -apple-system, BlinkMacSystemFont, 'Inter', sans-serif; }
        body { background: #fff; color: #1D1D1F; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body class="p-8 max-w-5xl mx-auto">

    <!-- Action Toolbar (Hidden in Print) -->
    <div class="mb-6 flex items-center justify-between no-print">
        <a href="{{ route('admin.laporan.index', request()->query()) }}" class="text-xs font-semibold text-[#8E8E93] hover:text-[#1D1D1F]">
            &larr; Kembali ke Filter Laporan
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-full bg-[#1D1D1F] text-white font-semibold text-xs">
            Cetak Laporan (Print / PDF)
        </button>
    </div>

    <!-- Letterhead -->
    <div class="text-center pb-6 border-b-2 border-[#1D1D1F] mb-6">
        <div class="flex items-center justify-center gap-3 mb-2">
            <div class="w-9 h-9 rounded-xl bg-[#1D1D1F] text-white flex items-center justify-center font-black text-base">
                F
            </div>
            <h1 class="text-2xl font-black tracking-tight text-[#1D1D1F]">FIXORA &mdash; YOUR HOME, OUR CARE</h1>
        </div>
        <p class="text-xs text-[#3A3A3C] font-semibold uppercase tracking-wider">
            Laporan Rekapitulasi Pemesanan, Pembagian Komisi Teknisi &amp; Pendapatan
        </p>
        <p class="text-[11px] text-[#8E8E93] mt-1">
            Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
            @if(!empty($status) && $status !== 'all')
                &bull; Status: {{ $statusLabels[$status] ?? ucfirst($status) }}
            @endif
            @if(!empty($search))
                &bull; Filter Nama/Kode: "{{ $search }}"
            @endif
        </p>
    </div>

    <!-- Summary Box -->
    <div class="grid grid-cols-4 gap-4 p-4 rounded-2xl bg-[#F5F5F7] border border-black/8 mb-6 text-xs text-center">
        <div>
            <span class="text-[#8E8E93] block text-[10px] uppercase font-bold">Total Transaksi</span>
            <span class="text-lg font-black text-[#1D1D1F]">{{ $totalBookings }} Pesanan</span>
        </div>
        <div>
            <span class="text-[#8E8E93] block text-[10px] uppercase font-bold">Pesanan Selesai</span>
            <span class="text-lg font-black text-[#15803D]">{{ $completedCount }} Tuntas</span>
        </div>
        <div>
            <span class="text-[#8E8E93] block text-[10px] uppercase font-bold">Batal / Ditolak</span>
            <span class="text-lg font-black text-[#B91C1C]">{{ $cancelledCount }} Pesanan</span>
        </div>
        <div>
            <span class="text-[#8E8E93] block text-[10px] uppercase font-bold">Total Omset Lunas</span>
            <span class="text-lg font-black text-[#1D1D1F]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
    </div>

    @if($teknisiBreakdown->where('jumlah_tugas', '>', 0)->count() > 0)
    <!-- Pembagian Persenan Teknisi -->
    <div class="mb-8">
        <h2 class="text-xs font-bold uppercase tracking-wider text-[#1D1D1F] mb-2">Pembagian Persenan Tugas &amp; Komisi Teknisi</h2>
        <table class="w-full text-left text-xs border border-black/15 border-collapse">
            <thead>
                <tr class="bg-[#F5F5F7] text-[#3A3A3C] uppercase font-bold text-[10px]">
                    <th class="p-2 border border-black/15">Teknisi</th>
                    <th class="p-2 border border-black/15 text-center">Jml Tugas</th>
                    <th class="p-2 border border-black/15 text-center">% Porsi Tugas</th>
                    <th class="p-2 border border-black/15 text-center">Selesai</th>
                    <th class="p-2 border border-black/15 text-right">Nilai Order Selesai</th>
                    <th class="p-2 border border-black/15 text-center">% Komisi</th>
                    <th class="p-2 border border-black/15 text-right">Pendapatan Teknisi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teknisiBreakdown->where('jumlah_tugas', '>', 0) as $t)
                <tr>
                    <td class="p-2 border border-black/15 font-semibold">{{ $t->nama }}</td>
                    <td class="p-2 border border-black/15 text-center">{{ $t->jumlah_tugas }}</td>
                    <td class="p-2 border border-black/15 text-center font-bold">{{ $t->porsi_persen }}%</td>
                    <td class="p-2 border border-black/15 text-center">{{ $t->selesai_count }}</td>
                    <td class="p-2 border border-black/15 text-right font-mono">Rp {{ number_format($t->nilai_order, 0, ',', '.') }}</td>
                    <td class="p-2 border border-black/15 text-center">{{ $t->komisi_persen }}%</td>
                    <td class="p-2 border border-black/15 text-right font-mono font-bold">Rp {{ number_format($t->pendapatan_teknisi, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-[#F5F5F7] font-bold">
                    <td colspan="6" class="p-2 text-right border border-black/15">Total Pendapatan Teknisi:</td>
                    <td class="p-2 text-right border border-black/15 font-mono">Rp {{ number_format($teknisiBreakdown->sum('pendapatan_teknisi'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    @endif

    <!-- Table of Transactions -->
    <div class="mb-10">
        <h2 class="text-xs font-bold uppercase tracking-wider text-[#1D1D1F] mb-2">Rincian Transaksi</h2>
        <table class="w-full text-left text-xs border border-black/15 border-collapse">
            <thead>
                <tr class="bg-[#F5F5F7] text-[#3A3A3C] uppercase font-bold text-[10px]">
                    <th class="p-2 border border-black/15 text-center">No</th>
                    <th class="p-2 border border-black/15">Kode Booking</th>
                    <th class="p-2 border border-black/15">Tanggal</th>
                    <th class="p-2 border border-black/15">Nama Pelanggan</th>
                    <th class="p-2 border border-black/15">Layanan</th>
                    <th class="p-2 border border-black/15">Teknisi</th>
                    <th class="p-2 border border-black/15 text-right">Nilai Transaksi</th>
                    <th class="p-2 border border-black/15 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $idx => $item)
                    <tr>
                        <td class="p-2 border border-black/15 text-center">{{ $idx + 1 }}</td>
                        <td class="p-2 border border-black/15 font-mono font-bold">{{ $item->kode_booking }}</td>
                        <td class="p-2 border border-black/15">{{ \Carbon\Carbon::parse($item->tanggal_booking)->format('d/m/Y') }}</td>
                        <td class="p-2 border border-black/15">{{ $item->nama_penerima }}</td>
                        <td class="p-2 border border-black/15 max-w-[200px] truncate">{{ $item->details->pluck('nama_layanan')->join(', ') }}</td>
                        <td class="p-2 border border-black/15">{{ $item->penugasan?->petugas?->user?->name ?? '-' }}</td>
                        <td class="p-2 border border-black/15 text-right font-mono font-bold">
                            Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="p-2 border border-black/15 text-center uppercase text-[10px] font-bold">
                            {{ $statusLabels[$item->status] ?? $item->status }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-6 text-center text-[#8E8E93]">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-[#F5F5F7] font-bold">
                    <td colspan="6" class="p-2 text-right border border-black/15">Total Nilai Keseluruhan:</td>
                    <td class="p-2 text-right border border-black/15 font-mono font-black text-sm">
                        Rp {{ number_format($bookings->sum('total_harga'), 0, ',', '.') }}
                    </td>
                    <td class="border border-black/15"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Signatures -->
    <div class="flex justify-end mt-12 text-xs">
        <div class="text-center w-48">
            <p class="text-[#8E8E93] mb-14">Batam, {{ now()->translatedFormat('d F Y') }}<br>Administrator FIXORA</p>
            <div class="border-t border-black/30 pt-1 font-bold text-[#1D1D1F]">( ________________________ )</div>
        </div>
    </div>

</body>
</html>
