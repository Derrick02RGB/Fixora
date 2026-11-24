@extends('layouts.admin')

@section('title', 'Kelola Pesanan ' . $booking->kode_booking . ' - FIXORA Admin')
@section('header_title', 'Detail & Proses Pesanan ' . $booking->kode_booking)

@section('content')
<div class="space-y-8">
    
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('admin.booking.index') }}" class="text-xs font-bold text-slate-500 hover:text-[#4778D8] flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Pesanan</span>
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.booking.invoice', $booking->id) }}" target="_blank" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs flex items-center gap-1.5 shadow-sm">
                <i data-lucide="printer" class="w-4 h-4 text-[#4778D8]"></i>
                <span>Cetak Invoice</span>
            </a>
        </div>
    </div>

    <!-- Booking Overview Banner -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <h1 class="text-2xl font-black font-mono text-[#111B35]">{{ $booking->kode_booking }}</h1>
                <span class="text-xs text-slate-400">ID: #{{ $booking->id }}</span>
            </div>
            <p class="text-xs text-slate-500">
                Dipesan oleh <strong class="text-slate-800">{{ $booking->user->name }}</strong> ({{ $booking->user->email }}) &bull; {{ $booking->created_at->format('d M Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex items-center gap-4">
            <div class="text-right">
                <span class="text-[11px] text-slate-400 block">Total Nilai Pesanan:</span>
                <span class="text-2xl font-black text-[#111B35]">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
            </div>
            <div>
                @if($booking->status === 'completed')
                    <span class="badge-status bg-emerald-50 text-emerald-700 text-sm px-4 py-1.5 border border-emerald-200">Selesai</span>
                @elseif($booking->status === 'in_progress')
                    <span class="badge-status bg-blue-50 text-blue-700 text-sm px-4 py-1.5 border border-blue-200 animate-pulse">Pengerjaan</span>
                @elseif($booking->status === 'assigned')
                    <span class="badge-status bg-teal-50 text-teal-700 text-sm px-4 py-1.5 border border-teal-200">Ditugaskan</span>
                @elseif($booking->status === 'waiting_quote_approval')
                    <span class="badge-status bg-purple-50 text-purple-700 text-sm px-4 py-1.5 border border-purple-200">Estimasi</span>
                @elseif($booking->status === 'confirmed')
                    <span class="badge-status bg-blue-50 text-blue-700 text-sm px-4 py-1.5 border border-blue-200">Dikonfirmasi</span>
                @elseif($booking->status === 'pending')
                    <span class="badge-status bg-amber-50 text-amber-700 text-sm px-4 py-1.5 border border-amber-200">Pending</span>
                @else
                    <span class="badge-status bg-rose-50 text-rose-700 text-sm px-4 py-1.5 border border-rose-200">Batal</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left 8 cols: Detail Layanan, Estimasi Form, Pembayaran & Log -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Rincian Item Layanan -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-base text-[#111B35] mb-4">Layanan yang Dipesan</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 uppercase font-semibold">
                                <th class="pb-3">Nama Layanan</th>
                                <th class="pb-3 text-center">Tipe</th>
                                <th class="pb-3 text-center">Qty</th>
                                <th class="pb-3 text-right">Harga Satuan</th>
                                <th class="pb-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($booking->details as $d)
                                <tr>
                                    <td class="py-3 pr-2">
                                        <div class="font-bold text-slate-800">{{ $d->nama_layanan }}</div>
                                        @if($d->catatan)
                                            <div class="text-[11px] text-slate-400 italic">"{{ $d->catatan }}"</div>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center">
                                        @if($d->tipe_harga === 'estimasi')
                                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold">Estimasi</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-blue-50 text-[#4778D8] text-[10px] font-bold">Tetap</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center font-bold">{{ $d->jumlah }}</td>
                                    <td class="py-3 text-right text-slate-600 font-mono">
                                        Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-right font-black text-[#111B35]">
                                        @if($d->tipe_harga === 'estimasi' && !$d->harga_penawaran)
                                            <span class="text-amber-600 font-semibold italic">Belum Ditetapkan</span>
                                        @else
                                            Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-slate-200 font-bold text-sm">
                                <td colspan="4" class="pt-4 text-right text-slate-600">Total Harga Pesanan:</td>
                                <td class="pt-4 text-right text-base font-black text-[#111B35]">
                                    Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Form Penetapan Harga Estimasi (Jika Ada Item Estimasi) -->
            @php
                $hasEstimasiItems = $booking->details->where('tipe_harga', 'estimasi')->count() > 0;
            @endphp
            @if($hasEstimasiItems)
                <div class="bg-purple-50/70 border border-purple-200 rounded-3xl p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold">
                            <i data-lucide="calculator" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-base text-purple-950">Penetapan Penawaran Harga Estimasi</h3>
                            <p class="text-xs text-purple-800">Tentukan harga penawaran resmi untuk item estimasi, yang harus disetujui pelanggan.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.booking.quote', $booking->id) }}" method="POST" class="space-y-4">
                        @csrf

                        @foreach($booking->details->where('tipe_harga', 'estimasi') as $estItem)
                            <div class="bg-white p-4 rounded-2xl border border-purple-100 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                                <div class="sm:col-span-5">
                                    <span class="font-bold text-xs text-slate-800 block">{{ $estItem->nama_layanan }}</span>
                                    <span class="text-[11px] text-slate-400">Dasar estimasi: Rp {{ number_format($estItem->harga_satuan, 0, ',', '.') }}</span>
                                </div>
                                <input type="hidden" name="quotes[{{ $estItem->id }}][detail_id]" value="{{ $estItem->id }}">
                                <div class="sm:col-span-4">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Tawaran Harga (Rp):</label>
                                    <input type="number" step="1000" name="quotes[{{ $estItem->id }}][harga_penawaran]" value="{{ $estItem->harga_penawaran ?? $estItem->harga_satuan }}" required
                                        class="w-full py-2 px-3 text-xs bg-[#F3F6FC] border border-slate-200 rounded-xl font-bold text-[#111B35]">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Catatan Penawaran:</label>
                                    <input type="text" name="quotes[{{ $estItem->id }}][catatan]" value="{{ $estItem->catatan }}" placeholder="Alasan biaya"
                                        class="w-full py-2 px-3 text-xs bg-[#F3F6FC] border border-slate-200 rounded-xl">
                                </div>
                            </div>
                        @endforeach

                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs text-purple-800">Status akan berubah ke <strong>waiting_quote_approval</strong>.</span>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs shadow-md transition-colors">
                                Simpan & Kirim Penawaran ke Pelanggan
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Verifikasi Pembayaran -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-base text-[#111B35]">Verifikasi Pembayaran</h3>
                    @if($booking->pembayaran)
                        <span class="badge-status text-xs font-bold {{ $booking->pembayaran->status_pembayaran === 'lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ strtoupper(str_replace('_', ' ', $booking->pembayaran->status_pembayaran)) }}
                        </span>
                    @else
                        <span class="badge-status bg-slate-100 text-slate-500 text-xs">Belum Ada Pembayaran</span>
                    @endif
                </div>

                @if($booking->pembayaran)
                    <div class="bg-[#F3F6FC] p-5 rounded-2xl border border-slate-200/60 mb-6 text-xs space-y-2">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Kode Pembayaran:</span>
                                <span class="font-mono font-bold text-[#111B35]">{{ $booking->pembayaran->kode_pembayaran }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Metode:</span>
                                <span class="font-bold text-slate-800">{{ $booking->pembayaran->metode_pembayaran === 'transfer_bank' ? 'Transfer Bank' : 'Tunai' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Bank / Pengirim:</span>
                                <span class="font-bold text-slate-800">{{ $booking->pembayaran->nama_bank ?? '-' }} &bull; {{ $booking->pembayaran->nama_pengirim ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Jumlah Bayar:</span>
                                <span class="font-black text-sm text-[#111B35]">Rp {{ number_format($booking->pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Bukti Transfer Image -->
                        @if($booking->pembayaran->bukti_transfer)
                            <div class="pt-3 border-t border-slate-200">
                                <span class="text-slate-500 font-bold block mb-2">Lampiran Bukti Transfer:</span>
                                <a href="{{ asset('storage/' . $booking->pembayaran->bukti_transfer) }}" target="_blank" class="inline-block p-2 rounded-xl bg-white border border-slate-200 hover:border-[#4778D8] transition-colors">
                                    <img src="{{ asset('storage/' . $booking->pembayaran->bukti_transfer) }}" alt="Bukti Transfer" class="max-h-48 rounded-lg object-contain">
                                    <span class="block text-[10px] text-center text-[#4778D8] font-bold mt-1">Klik untuk memperbesar</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Aksi Verifikasi jika masih menunggu verifikasi -->
                    @if($booking->pembayaran->status_pembayaran === 'menunggu_verifikasi' || $booking->pembayaran->status_pembayaran === 'menunggu_pembayaran')
                        <form action="{{ route('admin.booking.verify_payment', $booking->id) }}" method="POST" class="flex flex-wrap items-center gap-3">
                            @csrf
                            <input type="text" name="catatan" placeholder="Catatan verifikasi (opsional)" class="flex-1 min-w-[200px] py-2 px-3 text-xs bg-[#F3F6FC] border border-slate-200 rounded-xl">
                            
                            <button type="submit" name="action" value="terima" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition-colors flex items-center gap-1.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                                <span>Verifikasi LUNAS</span>
                            </button>

                            <button type="submit" name="action" value="tolak" class="px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 font-bold text-xs transition-colors">
                                Tolak Pembayaran
                            </button>
                        </form>
                    @endif
                @else
                    <p class="text-xs text-slate-400">Pelanggan belum mengisi data pembayaran.</p>
                @endif
            </div>

            <!-- Audit Trail / Log Status -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-base text-[#111B35] mb-4">Riwayat Perubahan Status</h3>
                <div class="space-y-3">
                    @foreach($booking->statusLogs as $log)
                        <div class="p-3.5 rounded-2xl bg-[#F3F6FC] text-xs flex items-start justify-between gap-4">
                            <div>
                                <span class="font-bold text-[#111B35] uppercase text-[10px] tracking-wider">{{ $log->status_terbaru }}</span>
                                <p class="text-slate-600 mt-0.5">{{ $log->keterangan }}</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">Oleh: {{ $log->user->name ?? 'Sistem' }}</span>
                            </div>
                            <span class="text-[10px] text-slate-400 shrink-0 font-mono">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Right 4 cols: Penugasan Teknisi, Alamat, Status Override -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Penugasan Teknisi Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-base text-[#111B35] pb-3 border-b border-slate-100 mb-4">
                    Penugasan Teknisi
                </h3>

                @if($booking->penugasan && $booking->penugasan->petugas)
                    <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 mb-4 text-xs">
                        <span class="text-[10px] text-teal-700 uppercase font-bold block mb-1">Teknisi Saat Ini:</span>
                        <div class="font-bold text-sm text-[#111B35]">{{ $booking->penugasan->petugas->user->name }}</div>
                        <div class="text-slate-600 mt-0.5">{{ $booking->penugasan->petugas->keahlian }}</div>
                        <div class="text-teal-700 font-semibold mt-1">Status Tugas: {{ strtoupper($booking->penugasan->status_tugas) }}</div>
                    </div>
                @endif

                <form action="{{ route('admin.booking.assign', $booking->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Petugas / Teknisi:</label>
                        <select name="petugas_id" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                            <option value="">-- Pilih Teknisi Tersedia --</option>
                            @foreach($availablePetugas as $p)
                                <option value="{{ $p->id }}" {{ ($booking->penugasan?->petugas_id === $p->id) ? 'selected' : '' }}>
                                    {{ $p->user->name }} ({{ ucfirst($p->status_ketersediaan) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Instruksi untuk Teknisi:</label>
                        <textarea name="catatan_admin" rows="2" class="w-full py-2 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs" placeholder="Misal: Harap bawa peralatan las & tangga 3m">{{ $booking->penugasan?->catatan_admin }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shadow-md transition-colors flex items-center justify-center gap-1.5">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                        <span>Tugaskan Teknisi Ini</span>
                    </button>
                </form>
            </div>

            <!-- Informasi Lokasi & Kontak -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm text-xs space-y-3">
                <h3 class="font-bold text-base text-[#111B35] pb-3 border-b border-slate-100">
                    Jadwal & Lokasi Pelanggan
                </h3>

                <div>
                    <span class="text-slate-400 block text-[10px]">Waktu Servis:</span>
                    <span class="font-bold text-[#111B35] block">
                        {{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('l, d F Y') }}
                    </span>
                    <span class="text-slate-600 font-semibold">Pukul {{ substr($booking->jam_booking, 0, 5) }} WIB</span>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <span class="text-slate-400 block text-[10px]">Penerima & Telepon:</span>
                    <span class="font-bold text-slate-800">{{ $booking->nama_penerima }}</span>
                    <span class="font-mono text-slate-500 block">{{ $booking->telepon }}</span>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <span class="text-slate-400 block text-[10px]">Alamat:</span>
                    <p class="text-slate-700 leading-relaxed">
                        {{ $booking->alamat }}, {{ $booking->kota }}, {{ $booking->provinsi }} {{ $booking->kode_pos }}
                    </p>
                </div>

                @if($booking->catatan)
                    <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 mt-2">
                        <span class="font-bold block mb-0.5">Catatan Pelanggan:</span>
                        {{ $booking->catatan }}
                    </div>
                @endif
            </div>

            <!-- Manual Status Override -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm text-xs">
                <h3 class="font-bold text-base text-[#111B35] pb-3 border-b border-slate-100 mb-3">
                    Ubah Status Manual
                </h3>

                <form action="{{ route('admin.booking.update_status', $booking->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Status Baru:</label>
                        <select name="status" class="w-full py-2 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                            <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="waiting_quote_approval" {{ $booking->status === 'waiting_quote_approval' ? 'selected' : '' }}>Waiting Quote Approval</option>
                            <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="assigned" {{ $booking->status === 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="in_progress" {{ $booking->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="rejected" {{ $booking->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <input type="text" name="keterangan" placeholder="Keterangan perubahan" class="w-full py-2 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#111B35] text-white font-bold text-xs hover:bg-slate-800 transition-colors">
                        Simpan Status
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
