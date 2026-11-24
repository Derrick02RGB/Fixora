@extends('layouts.teknisi')

@section('title', 'Lembar Kerja Tugas #' . $penugasan->booking->kode_booking . ' - FIXORA')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Top Back Link -->
    <div>
        <a href="{{ route('teknisi.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-[#4778D8] flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Tugas</span>
        </a>
    </div>

    @php $bk = $penugasan->booking; @endphp

    <!-- Header Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-mono font-bold text-[#4778D8] block mb-0.5">Tugas #{{ $penugasan->id }} &bull; {{ $bk->kode_booking }}</span>
            <h1 class="text-2xl font-black text-[#111B35]">Lembar Kerja Lapangan</h1>
            <p class="text-xs text-slate-500 mt-1">Ditugaskan pada {{ $penugasan->tanggal_penugasan->format('d M Y, H:i') }} WIB</p>
        </div>

        <div>
            @if($penugasan->status_tugas === 'selesai')
                <span class="badge-status bg-emerald-50 text-emerald-700 text-sm px-4 py-1.5 border border-emerald-200">
                    <i data-lucide="check-circle" class="w-4 h-4"></i> Pekerjaan Selesai
                </span>
            @elseif($penugasan->status_tugas === 'sedang_dikerjakan')
                <span class="badge-status bg-blue-50 text-blue-700 text-sm px-4 py-1.5 border border-blue-200 animate-pulse">
                    <i data-lucide="wrench" class="w-4 h-4"></i> Sedang Dikerjakan
                </span>
            @elseif($penugasan->status_tugas === 'menuju_lokasi')
                <span class="badge-status bg-indigo-50 text-indigo-700 text-sm px-4 py-1.5 border border-indigo-200">
                    <i data-lucide="navigation" class="w-4 h-4"></i> Menuju Lokasi
                </span>
            @elseif($penugasan->status_tugas === 'diterima')
                <span class="badge-status bg-teal-50 text-teal-700 text-sm px-4 py-1.5 border border-teal-200">
                    <i data-lucide="check" class="w-4 h-4"></i> Tugas Diterima
                </span>
            @else
                <span class="badge-status bg-amber-50 text-amber-700 text-sm px-4 py-1.5 border border-amber-200">
                    <i data-lucide="clock" class="w-4 h-4"></i> Baru Ditugaskan
                </span>
            @endif
        </div>
    </div>

    <!-- Status Updater Card (Work Progress) -->
    <div class="bg-gradient-to-br from-[#111B35] to-[#1A2E5A] text-white rounded-3xl p-6 sm:p-8 shadow-xl">
        <h3 class="font-bold text-base text-white mb-2">Perbarui Progres Pekerjaan Anda</h3>
        <p class="text-xs text-slate-300 mb-6">
            Klik tombol status sesuai tahapan kerja Anda di lapangan agar pelanggan dan admin dapat memantau secara real-time.
        </p>

        <form action="{{ route('teknisi.task.update_status', $penugasan->id) }}" method="POST" class="space-y-4">
            @csrf

            <!-- Radio or Buttons for Status -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <label class="p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/10 cursor-pointer text-center text-xs font-bold transition-all {{ $penugasan->status_tugas === 'diterima' ? 'bg-[#20B8A6] text-white border-transparent shadow-md' : '' }}">
                    <input type="radio" name="status_tugas" value="diterima" {{ $penugasan->status_tugas === 'diterima' ? 'checked' : '' }} class="sr-only">
                    <i data-lucide="check" class="w-5 h-5 mx-auto mb-1 text-[#20B8A6]"></i>
                    <span>1. Terima Tugas</span>
                </label>

                <label class="p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/10 cursor-pointer text-center text-xs font-bold transition-all {{ $penugasan->status_tugas === 'menuju_lokasi' ? 'bg-[#20B8A6] text-white border-transparent shadow-md' : '' }}">
                    <input type="radio" name="status_tugas" value="menuju_lokasi" {{ $penugasan->status_tugas === 'menuju_lokasi' ? 'checked' : '' }} class="sr-only">
                    <i data-lucide="navigation" class="w-5 h-5 mx-auto mb-1 text-blue-400"></i>
                    <span>2. Menuju Lokasi</span>
                </label>

                <label class="p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/10 cursor-pointer text-center text-xs font-bold transition-all {{ $penugasan->status_tugas === 'sedang_dikerjakan' ? 'bg-[#20B8A6] text-white border-transparent shadow-md' : '' }}">
                    <input type="radio" name="status_tugas" value="sedang_dikerjakan" {{ $penugasan->status_tugas === 'sedang_dikerjakan' ? 'checked' : '' }} class="sr-only">
                    <i data-lucide="wrench" class="w-5 h-5 mx-auto mb-1 text-amber-400"></i>
                    <span>3. Mulai Pengerjaan</span>
                </label>

                <label class="p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/10 cursor-pointer text-center text-xs font-bold transition-all {{ $penugasan->status_tugas === 'selesai' ? 'bg-emerald-600 text-white border-transparent shadow-md' : '' }}">
                    <input type="radio" name="status_tugas" value="selesai" {{ $penugasan->status_tugas === 'selesai' ? 'checked' : '' }} class="sr-only">
                    <i data-lucide="award" class="w-5 h-5 mx-auto mb-1 text-emerald-400"></i>
                    <span>4. Pekerjaan Selesai</span>
                </label>
            </div>

            <!-- Catatan Teknisi -->
            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1">Catatan Pelaksanaan Teknisi:</label>
                <textarea name="catatan_petugas" rows="2" class="w-full py-2 px-3 bg-white/10 border border-white/20 rounded-xl text-xs text-white placeholder-slate-400 focus:bg-white/20" placeholder="Misal: AC sudah dicuci bersih, tekanan freon normal 140 PSI, pipa pembuangan lancar.">{{ $penugasan->catatan_petugas }}</textarea>
            </div>

            <!-- Jika Pembayaran Tunai & Memilih Selesai: Konfirmasi Penerimaan Kas -->
            @if($bk->pembayaran?->metode_pembayaran === 'tunai' && $bk->pembayaran?->status_pembayaran !== 'lunas')
                <div class="p-4 rounded-2xl bg-emerald-950/60 border border-emerald-500/40 text-xs text-emerald-200 flex items-start gap-3">
                    <input type="checkbox" name="cash_collected" value="1" id="cash_collected" checked class="mt-0.5 rounded border-emerald-400 text-emerald-600">
                    <label for="cash_collected" class="cursor-pointer">
                        <strong class="text-white block">Konfirmasi Penerimaan Uang Tunai:</strong>
                        Saya mengonfirmasi telah menerima uang tunai sebesar <strong>Rp {{ number_format($bk->total_harga, 0, ',', '.') }}</strong> dari pelanggan di tempat.
                    </label>
                </div>
            @endif

            <button type="submit" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] hover:opacity-95 text-white font-bold text-xs shadow-lg transition-all flex items-center justify-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan Perubahan Status</span>
            </button>
        </form>
    </div>

    <!-- 2 Kolom: Detail Pelanggan & Rincian Layanan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        
        <!-- Pelanggan & Lokasi -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm text-xs space-y-4">
            <h3 class="font-bold text-base text-[#111B35] pb-3 border-b border-slate-100">
                Informasi Pelanggan & Lokasi
            </h3>

            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Nama Pemesan:</span>
                <span class="text-sm font-extrabold text-[#111B35] block">{{ $bk->nama_penerima }}</span>
            </div>

            <div class="flex items-center gap-3">
                <a href="tel:{{ $bk->telepon }}" class="flex-1 py-2.5 px-3 rounded-xl bg-blue-50 text-[#4778D8] font-bold flex items-center justify-center gap-2 hover:bg-blue-100 transition-colors">
                    <i data-lucide="phone" class="w-4 h-4"></i>
                    <span>Telepon ({{ $bk->telepon }})</span>
                </a>
                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $bk->telepon)) }}" target="_blank" class="py-2.5 px-3 rounded-xl bg-emerald-50 text-emerald-700 font-bold flex items-center justify-center gap-2 hover:bg-emerald-100 transition-colors">
                    <i data-lucide="message-square" class="w-4 h-4"></i>
                    <span>WhatsApp</span>
                </a>
            </div>

            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Alamat Lengkap:</span>
                <p class="text-slate-700 font-medium leading-relaxed mt-0.5">
                    {{ $bk->alamat }}, {{ $bk->kota }}, {{ $bk->provinsi }} {{ $bk->kode_pos }}
                </p>
            </div>

            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Jadwal Pelaksanaan:</span>
                <span class="font-bold text-slate-800 block">
                    {{ \Carbon\Carbon::parse($bk->tanggal_booking)->translatedFormat('l, d F Y') }}
                </span>
                <span class="text-slate-500 font-semibold">Pukul {{ substr($bk->jam_booking, 0, 5) }} WIB</span>
            </div>

            @if($penugasan->catatan_admin)
                <div class="p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-900">
                    <span class="font-bold block mb-0.5">Instruksi Admin:</span>
                    <p>{{ $penugasan->catatan_admin }}</p>
                </div>
            @endif

            @if($bk->catatan)
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                    <span class="font-bold block mb-0.5">Catatan Khusus Pelanggan:</span>
                    <p>{{ $bk->catatan }}</p>
                </div>
            @endif
        </div>

        <!-- Rincian Layanan & Pembayaran -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm text-xs space-y-4">
            <h3 class="font-bold text-base text-[#111B35] pb-3 border-b border-slate-100">
                Layanan & Informasi Tagihan
            </h3>

            <div class="space-y-3">
                @foreach($bk->details as $item)
                    <div class="p-3 rounded-2xl bg-[#F3F6FC] border border-slate-200/60 flex items-start justify-between">
                        <div>
                            <span class="font-bold text-slate-800 block">{{ $item->nama_layanan }}</span>
                            <span class="text-[11px] text-slate-500">Jumlah: {{ $item->jumlah }} unit</span>
                            @if($item->catatan)
                                <span class="text-[10px] text-slate-400 block italic">Catatan: {{ $item->catatan }}</span>
                            @endif
                        </div>
                        <span class="font-black text-[#111B35]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-sm">
                <span class="font-bold text-slate-600">Total Tagihan:</span>
                <span class="font-black text-lg text-[#111B35]">Rp {{ number_format($bk->total_harga, 0, ',', '.') }}</span>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                <span class="text-slate-400 block text-[10px] uppercase font-bold mb-1">Metode Pembayaran:</span>
                @if($bk->pembayaran?->metode_pembayaran === 'tunai')
                    <div class="font-bold text-amber-700 flex items-center gap-1.5">
                        <i data-lucide="banknote" class="w-4 h-4"></i>
                        <span>BAYAR TUNAI DI TEMPAT</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Harap terima uang tunai dari pelanggan sebesar total tagihan sebelum menyelesaikan tugas.</p>
                @else
                    <div class="font-bold text-[#4778D8] flex items-center gap-1.5">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        <span>TRANSFER BANK ({{ $bk->pembayaran?->status_pembayaran === 'lunas' ? 'LUNAS' : 'MENUNGGU VERIFIKASI' }})</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Pelanggan membayar secara transfer resmi ke rekening FIXORA.</p>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
