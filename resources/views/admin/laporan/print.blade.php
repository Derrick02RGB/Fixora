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
        body {
            font-family: 'Inter', sans-serif;
            background-color: white;
            color: #1e293b;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="p-8 max-w-5xl mx-auto">

    <!-- Action Toolbar (Hidden in Print) -->
    <div class="mb-6 flex items-center justify-between no-print">
        <a href="{{ route('admin.laporan.index') }}" class="text-xs font-bold text-slate-500 hover:text-blue-600">
            &larr; Kembali ke Filter Laporan
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#111B35] text-white font-bold text-xs shadow-md">
            Cetak Laporan (Print / PDF)
        </button>
    </div>

    <!-- Letterhead (Kop Surat) -->
    <div class="text-center pb-6 border-b-2 border-slate-900 mb-6">
        <div class="flex items-center justify-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl bg-[#111B35] text-white flex items-center justify-center font-bold text-lg">
                F
            </div>
            <h1 class="text-2xl font-black tracking-tight text-[#111B35]">FIXORA &mdash; YOUR HOME, OUR CARE</h1>
        </div>
        <p class="text-xs text-slate-600 font-semibold uppercase tracking-wider">
            LAPORAN REKAPITULASI PEMESANAN & PENDAPATAN JASA RUMAH TANGGA
        </p>
        <p class="text-[11px] text-slate-500 mt-1">
            Periode Laporan: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }} &bull; Batam, Kepulauan Riau
        </p>
    </div>

    <!-- Summary Box -->
    <div class="grid grid-cols-4 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 mb-6 text-xs text-center">
        <div>
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Total Transaksi</span>
            <span class="text-lg font-black text-[#111B35]">{{ $bookings->count() }} Pesanan</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Pesanan Selesai</span>
            <span class="text-lg font-black text-emerald-600">{{ $bookings->where('status', 'completed')->count() }} Tuntas</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Batal / Ditolak</span>
            <span class="text-lg font-black text-rose-600">{{ $bookings->whereIn('status', ['rejected', 'cancelled'])->count() }} Pesanan</span>
        </div>
        <div>
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Total Omset Lunas</span>
            <span class="text-lg font-black text-[#111B35]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Table of Transactions -->
    <div class="mb-10">
        <table class="w-full text-left text-xs border border-slate-300 border-collapse">
            <thead>
                <tr class="bg-slate-100 text-slate-700 uppercase font-bold text-[10px] border-b border-slate-300">
                    <th class="p-2 border border-slate-300 text-center">No</th>
                    <th class="p-2 border border-slate-300">Kode Booking</th>
                    <th class="p-2 border border-slate-300">Tanggal</th>
                    <th class="p-2 border border-slate-300">Nama Pelanggan</th>
                    <th class="p-2 border border-slate-300">Layanan</th>
                    <th class="p-2 border border-slate-300">Teknisi</th>
                    <th class="p-2 border border-slate-300 text-right">Nilai Transaksi</th>
                    <th class="p-2 border border-slate-300 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $idx => $item)
                    <tr class="border-b border-slate-200">
                        <td class="p-2 border border-slate-300 text-center">{{ $idx + 1 }}</td>
                        <td class="p-2 border border-slate-300 font-mono font-bold">{{ $item->kode_booking }}</td>
                        <td class="p-2 border border-slate-300">{{ \Carbon\Carbon::parse($item->tanggal_booking)->format('d/m/Y') }}</td>
                        <td class="p-2 border border-slate-300">{{ $item->nama_penerima }}</td>
                        <td class="p-2 border border-slate-300 max-w-[200px] truncate">{{ $item->details->pluck('nama_layanan')->join(', ') }}</td>
                        <td class="p-2 border border-slate-300">{{ $item->penugasan?->petugas?->user?->name ?? '-' }}</td>
                        <td class="p-2 border border-slate-300 text-right font-mono font-bold">
                            Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="p-2 border border-slate-300 text-center uppercase text-[10px] font-bold">
                            {{ $item->status }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 font-bold border-t-2 border-slate-400">
                    <td colspan="6" class="p-2 text-right border border-slate-300">Total Nilai Keseluruhan:</td>
                    <td class="p-2 text-right border border-slate-300 font-mono font-black text-sm">
                        Rp {{ number_format($bookings->sum('total_harga'), 0, ',', '.') }}
                    </td>
                    <td class="border border-slate-300"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Signatures -->
    <div class="grid grid-cols-2 gap-8 text-center text-xs text-slate-700 pt-8">
        <div>
            <p>Mengetahui / Mengesahkan,</p>
            <p class="font-bold mb-16">Dosen Penguji / Pembimbing</p>
            <p class="border-t border-slate-400 pt-1 inline-block px-12">
                ( .................................................... )
            </p>
        </div>
        <div>
            <p>Batam, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="font-bold mb-16">Administrator FIXORA</p>
            <p class="border-t border-slate-400 pt-1 inline-block px-12 font-bold text-slate-900">
                {{ auth()->user()->name }}
            </p>
        </div>
    </div>

</body>
</html>
