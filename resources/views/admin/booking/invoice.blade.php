<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INVOICE #{{ $booking->kode_booking }} - FIXORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        @media print {
            body {
                background-color: white !important;
                color: black !important;
            }
            .no-print {
                display: none !important;
            }
            .print-border {
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="p-4 sm:p-8">

    <!-- Action Bar (Hidden on Print) -->
    <div class="max-w-4xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('admin.booking.show', $booking->id) }}" class="text-xs font-bold text-slate-500 hover:text-blue-600 flex items-center gap-1">
            &larr; Kembali ke Detail Pesanan
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#111B35] hover:bg-slate-800 text-white font-bold text-xs shadow-md transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Main Invoice Paper Container -->
    <div class="max-w-4xl mx-auto bg-white rounded-3xl p-8 sm:p-12 shadow-xl border border-slate-200 print-border">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-8 border-b-2 border-slate-200 gap-6">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-[#111B35] text-white flex items-center justify-center font-bold text-lg">
                        F
                    </div>
                    <span class="text-2xl font-black tracking-tight text-[#111B35]">FIX<span class="text-[#20B8A6]">ORA</span></span>
                </div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Your Home, Our Care</p>
                <p class="text-xs text-slate-500 mt-1 max-w-sm">
                    PT FIXORA SOLUSI RUMAH INDONESIA<br>
                    Jl. Jenderal Sudirman Blok B-12, Kota Batam<br>
                    Email: care@fixora.com | Telp: (0778) 456-7890
                </p>
            </div>

            <div class="text-left sm:text-right">
                <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-xs uppercase tracking-wider mb-2">
                    OFFICIAL INVOICE
                </span>
                <h2 class="text-xl font-mono font-black text-[#111B35]">{{ $booking->kode_booking }}</h2>
                <div class="text-xs text-slate-500 mt-1 space-y-0.5">
                    <div>Tanggal Booking: <strong>{{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d F Y') }}</strong></div>
                    <div>Diterbitkan: <strong>{{ now()->translatedFormat('d F Y') }}</strong></div>
                    <div>Status: <strong class="uppercase text-[#4778D8]">{{ $booking->status }}</strong></div>
                </div>
            </div>
        </div>

        <!-- Bill To / Customer Information -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 py-8 border-b border-slate-200 text-xs">
            <div>
                <span class="text-slate-400 font-bold uppercase tracking-wider block mb-1">Tagihan Ditujukan Kepada:</span>
                <h3 class="font-extrabold text-sm text-[#111B35]">{{ $booking->nama_penerima }}</h3>
                <div class="text-slate-600 font-mono mt-0.5">{{ $booking->telepon }}</div>
                <div class="text-slate-500 mt-1 leading-relaxed">
                    {{ $booking->alamat }}<br>
                    {{ $booking->kota }}, {{ $booking->provinsi }} {{ $booking->kode_pos }}
                </div>
            </div>

            <div>
                <span class="text-slate-400 font-bold uppercase tracking-wider block mb-1">Informasi Pelaksanaan Servis:</span>
                <div class="space-y-1 text-slate-600">
                    <div>Waktu Kunjungan: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('l, d F Y') }} pukul {{ substr($booking->jam_booking, 0, 5) }} WIB</strong></div>
                    <div>Teknisi Bertugas: <strong class="text-slate-800">{{ $booking->penugasan?->petugas?->user?->name ?? 'Teknisi Ditugaskan Tim Fixora' }}</strong></div>
                    <div>Metode Pembayaran: <strong class="text-slate-800">{{ $booking->pembayaran?->metode_pembayaran === 'tunai' ? 'Tunai / Cash on Service' : 'Transfer Bank (BCA)' }}</strong></div>
                    <div>Status Pembayaran: <strong class="text-emerald-700 uppercase">{{ $booking->pembayaran?->status_pembayaran ?? 'Menunggu Pembayaran' }}</strong></div>
                </div>
            </div>
        </div>

        <!-- Itemized Table -->
        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b-2 border-slate-200 text-slate-400 uppercase font-bold text-[11px]">
                        <th class="py-3 px-2">No</th>
                        <th class="py-3 px-2">Deskripsi Layanan</th>
                        <th class="py-3 px-2 text-center">Tipe Biaya</th>
                        <th class="py-3 px-2 text-center">Qty</th>
                        <th class="py-3 px-2 text-right">Harga Satuan</th>
                        <th class="py-3 px-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($booking->details as $index => $item)
                        <tr>
                            <td class="py-3.5 px-2 text-slate-400 font-mono">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-2">
                                <span class="font-bold text-slate-900 block">{{ $item->nama_layanan }}</span>
                                @if($item->catatan)
                                    <span class="text-[10px] text-slate-500 italic">{{ $item->catatan }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-2 text-center text-slate-600">
                                {{ $item->tipe_harga === 'estimasi' ? 'Estimasi' : 'Harga Tetap' }}
                            </td>
                            <td class="py-3.5 px-2 text-center font-bold text-slate-800">{{ $item->jumlah }}</td>
                            <td class="py-3.5 px-2 text-right text-slate-700 font-mono">
                                Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-2 text-right font-black text-slate-900 font-mono">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Calculation & Notes -->
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-8 pt-4 border-t-2 border-slate-200">
            <div class="sm:col-span-7 text-xs text-slate-500 space-y-2">
                <span class="font-bold text-slate-700 block uppercase tracking-wider text-[11px]">Catatan & Syarat Layanan:</span>
                <ul class="list-disc pl-4 space-y-1 text-[11px] leading-relaxed">
                    <li>Semua pekerjaan servis dilindungi garansi resmi selama 7 hari kalender.</li>
                    <li>Invoice ini merupakan bukti resmi pemesanan dan pembayaran jasa FIXORA.</li>
                    <li>Untuk keluhan atau klaim garansi, hubungi care@fixora.com dengan menyertakan kode booking.</li>
                </ul>
            </div>

            <div class="sm:col-span-5 space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal Jasa:</span>
                    <span class="font-bold font-mono">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Panggilan Teknisi:</span>
                    <span class="font-bold text-emerald-600">GRATIS</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Pajak (PPN):</span>
                    <span class="font-bold text-slate-400">Termasuk</span>
                </div>
                <div class="pt-3 border-t-2 border-slate-900 flex justify-between items-baseline">
                    <span class="text-sm font-extrabold text-[#111B35]">TOTAL DIBAYAR:</span>
                    <span class="text-xl font-black text-[#111B35] font-mono">
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Signatures Area -->
        <div class="grid grid-cols-2 gap-8 pt-16 text-center text-xs text-slate-600">
            <div>
                <p class="mb-16">Penerima Layanan / Pelanggan,</p>
                <p class="font-bold text-slate-900 border-t border-slate-300 pt-2 inline-block px-8">
                    {{ $booking->nama_penerima }}
                </p>
            </div>
            <div>
                <p class="mb-16">Hormat Kami, Management FIXORA,</p>
                <p class="font-bold text-slate-900 border-t border-slate-300 pt-2 inline-block px-8">
                    Tim Verifikasi & Operasional
                </p>
            </div>
        </div>

    </div>

</body>
</html>
