@extends('layouts.main')

@section('title', 'Detail Booking ' . $booking->kode_booking . ' - FIXORA')

@section('content')
<div class="py-10 bg-[#F3F6FC]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Top Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                <a href="{{ route('customer.dashboard') }}" class="hover:text-[#4778D8]">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <a href="{{ route('customer.booking.index') }}" class="hover:text-[#4778D8]">Riwayat Booking</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <span class="text-[#111B35] font-mono">{{ $booking->kode_booking }}</span>
            </div>

            @if(in_array($booking->status, ['pending', 'waiting_quote_approval']))
                <form action="{{ route('customer.booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1.5 py-1.5 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 transition-colors">
                        <i data-lucide="x" class="w-4 h-4"></i>
                        <span>Batalkan Pesanan</span>
                    </button>
                </form>
            @endif
        </div>

        <!-- Order Header Card -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 border-b border-slate-100 gap-4 mb-6">
                <div>
                    <span class="text-xs text-slate-400 block mb-0.5">Kode Pemesanan</span>
                    <h1 class="text-2xl font-black font-mono text-[#111B35]">{{ $booking->kode_booking }}</h1>
                    <p class="text-xs text-slate-400 mt-1">Dibuat pada: {{ $booking->created_at->format('d M Y, H:i') }} WIB</p>
                </div>

                <div class="flex items-center gap-3">
                    @if($booking->status === 'completed')
                        <span class="badge-status bg-emerald-50 text-emerald-700 text-sm px-4 py-1.5 border border-emerald-200">
                            <i data-lucide="check-circle" class="w-4 h-4"></i> Selesai
                        </span>
                    @elseif($booking->status === 'in_progress')
                        <span class="badge-status bg-blue-50 text-blue-700 text-sm px-4 py-1.5 border border-blue-200 animate-pulse">
                            <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Dalam Pengerjaan
                        </span>
                    @elseif($booking->status === 'assigned')
                        <span class="badge-status bg-teal-50 text-teal-700 text-sm px-4 py-1.5 border border-teal-200">
                            <i data-lucide="user-check" class="w-4 h-4"></i> Teknisi Ditugaskan
                        </span>
                    @elseif($booking->status === 'waiting_quote_approval')
                        <span class="badge-status bg-purple-50 text-purple-700 text-sm px-4 py-1.5 border border-purple-200 animate-pulse">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i> Menunggu Persetujuan Harga
                        </span>
                    @elseif($booking->status === 'confirmed')
                        <span class="badge-status bg-blue-50 text-blue-700 text-sm px-4 py-1.5 border border-blue-200">
                            <i data-lucide="check" class="w-4 h-4"></i> Dikonfirmasi
                        </span>
                    @elseif($booking->status === 'pending')
                        <span class="badge-status bg-amber-50 text-amber-700 text-sm px-4 py-1.5 border border-amber-200">
                            <i data-lucide="clock" class="w-4 h-4"></i> Menunggu Konfirmasi
                        </span>
                    @elseif(in_array($booking->status, ['rejected', 'cancelled']))
                        <span class="badge-status bg-rose-50 text-rose-700 text-sm px-4 py-1.5 border border-rose-200">
                            <i data-lucide="x-circle" class="w-4 h-4"></i> Dibatalkan
                        </span>
                    @endif
                </div>
            </div>

            <!-- Progress Tracker -->
            @php
                $steps = [
                    'pending' => ['label' => 'Diajukan', 'icon' => 'file-text'],
                    'waiting_quote_approval' => ['label' => 'Estimasi Biaya', 'icon' => 'calculator'],
                    'confirmed' => ['label' => 'Dikonfirmasi', 'icon' => 'check-circle'],
                    'assigned' => ['label' => 'Teknisi Ditugaskan', 'icon' => 'user-check'],
                    'in_progress' => ['label' => 'Pengerjaan', 'icon' => 'wrench'],
                    'completed' => ['label' => 'Selesai', 'icon' => 'award'],
                ];

                $stepOrder = ['pending', 'waiting_quote_approval', 'confirmed', 'assigned', 'in_progress', 'completed'];
                $currentIdx = array_search($booking->status, $stepOrder);
                if ($currentIdx === false && in_array($booking->status, ['cancelled', 'rejected'])) {
                    $currentIdx = -1;
                }
            @endphp

            @if($currentIdx !== -1)
                <div class="py-4">
                    <div class="grid grid-cols-2 sm:grid-cols-6 gap-2">
                        @foreach($stepOrder as $idx => $stepKey)
                            @php
                                $step = $steps[$stepKey];
                                $isPassed = $idx <= $currentIdx;
                                $isCurrent = $idx === $currentIdx;
                            @endphp
                            <div class="flex flex-col items-center text-center p-2 rounded-xl {{ $isCurrent ? 'bg-blue-50/80 border border-blue-200' : '' }}">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-1.5 transition-all {{ $isPassed ? 'bg-[#4778D8] text-white shadow-sm' : 'bg-slate-100 text-slate-400' }}">
                                    <i data-lucide="{{ $step['icon'] }}" class="w-4 h-4"></i>
                                </div>
                                <span class="text-[11px] font-bold {{ $isCurrent ? 'text-[#4778D8]' : ($isPassed ? 'text-slate-800' : 'text-slate-400') }}">
                                    {{ $step['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs text-center font-medium">
                    Pesanan ini telah dibatalkan atau ditolak.
                </div>
            @endif
        </div>

        <!-- NOTIFICATION ACTIONS -->
        <!-- 1. QUOTE APPROVAL ALERT (If waiting_quote_approval) -->
        @if($booking->status === 'waiting_quote_approval')
            <div class="glass-card rounded-3xl p-6 sm:p-8 border-2 border-purple-200 bg-purple-50/50 mb-8 shadow-lg shadow-purple-500/5">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="calculator" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-lg text-purple-950">Penawaran Biaya Estimasi dari Admin</h3>
                        <p class="text-xs text-purple-800 mt-1 leading-relaxed">
                            Admin telah menganalisis kebutuhan layanan estimasi Anda dan menetapkan penawaran total biaya pengerjaan sebesar:
                        </p>
                        <div class="text-3xl font-black text-[#111B35] my-2">
                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </div>
                        <p class="text-[11px] text-purple-700">Silakan konfirmasi persetujuan Anda sebelum pekerjaan dijadwalkan.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-purple-200">
                    <form action="{{ route('customer.booking.approve_quote', $booking->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-[#4778D8] hover:opacity-95 text-white font-bold text-xs shadow-md flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Setujui Penawaran Biaya</span>
                        </button>
                    </form>

                    <form action="{{ route('customer.booking.reject_quote', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak penawaran ini? Pesanan akan dibatalkan.');">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-white text-rose-600 hover:bg-rose-50 border border-rose-200 font-bold text-xs transition-colors">
                            Tolak & Batalkan
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left 7 cols: Detail Layanan & Log Status -->
            <div class="lg:col-span-7 space-y-8">
                
                <!-- Services Breakdown Card -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                    <h3 class="font-bold text-base text-[#111B35] mb-4">Rincian Layanan yang Dipesan</h3>

                    <div class="divide-y divide-slate-100">
                        @foreach($booking->details as $item)
                            <div class="py-4 first:pt-0 last:pb-0 flex items-start justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <h4 class="font-bold text-sm text-[#111B35]">{{ $item->nama_layanan }}</h4>
                                        @if($item->tipe_harga === 'estimasi')
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700">Estimasi</span>
                                        @else
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">Harga Tetap</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Jumlah: {{ $item->jumlah }} unit &bull; Biaya satuan: Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                    </div>
                                    @if($item->catatan)
                                        <p class="text-[11px] text-slate-400 italic mt-1">Catatan: "{{ $item->catatan }}"</p>
                                    @endif
                                </div>

                                <div class="text-right shrink-0">
                                    <span class="text-[10px] text-slate-400 block">Subtotal</span>
                                    <span class="font-black text-sm text-[#111B35]">
                                        @if($item->tipe_harga === 'estimasi' && !$item->harga_penawaran)
                                            <span class="text-amber-600 font-semibold text-xs">Menunggu Estimasi</span>
                                        @else
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-6 mt-4 border-t border-slate-200/80 flex items-baseline justify-between">
                        <span class="text-sm font-bold text-slate-600">Total Biaya Pengerjaan:</span>
                        <span class="text-2xl font-black text-[#111B35]">
                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Teknisi Information Card (If Assigned) -->
                @if($booking->penugasan && $booking->penugasan->petugas)
                    @php $tek = $booking->penugasan->petugas; @endphp
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-base text-[#111B35]">Informasi Mitra Teknisi</h3>
                            <span class="badge-status bg-teal-50 text-teal-700 text-xs">
                                {{ strtoupper(str_replace('_', ' ', $booking->penugasan->status_tugas)) }}
                            </span>
                        </div>

                        <div class="flex items-center gap-4 bg-[#F3F6FC] p-4 rounded-2xl border border-slate-200/60 mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-[#4778D8] text-white flex items-center justify-center font-bold text-lg">
                                {{ substr($tek->user->name, 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-sm text-[#111B35]">{{ $tek->user->name }}</h4>
                                <div class="text-xs text-slate-500">{{ $tek->keahlian ?? 'Spesialis Perbaikan Rumah' }}</div>
                                <div class="text-xs font-semibold text-[#4778D8] mt-1 flex items-center gap-1">
                                    <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                    {{ $tek->user->phone ?? '0812-xxxx-xxxx' }}
                                </div>
                            </div>
                        </div>

                        @if($booking->penugasan->catatan_petugas)
                            <div class="p-3 bg-white rounded-xl border border-slate-200 text-xs text-slate-600">
                                <span class="font-bold text-slate-700 block mb-1">Catatan Teknisi:</span>
                                {{ $booking->penugasan->catatan_petugas }}
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Review Section (If Completed) -->
                @if($booking->status === 'completed')
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center gap-2 mb-4">
                            <i data-lucide="star" class="w-5 h-5 text-amber-500 fill-amber-400"></i>
                            <h3 class="font-bold text-base text-[#111B35]">Ulasan & Penilaian Pelanggan</h3>
                        </div>

                        @if($booking->ulasan)
                            <!-- Review already submitted -->
                            <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200">
                                <div class="flex items-center gap-1 text-amber-400 mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="w-4 h-4 {{ $i <= $booking->ulasan->rating ? 'fill-amber-400' : 'text-slate-300' }}"></i>
                                    @endfor
                                    <span class="text-xs font-bold text-slate-700 ml-2">Rating {{ $booking->ulasan->rating }} / 5</span>
                                </div>
                                <p class="text-xs text-slate-700 italic">"{{ $booking->ulasan->komentar }}"</p>
                                @if($booking->ulasan->balasan_admin)
                                    <div class="mt-3 p-3 rounded-xl bg-white border border-slate-200 text-xs">
                                        <span class="font-bold text-[#4778D8] block">Balasan Fixora:</span>
                                        {{ $booking->ulasan->balasan_admin }}
                                    </div>
                                @endif
                            </div>
                        @else
                            <!-- Submit review form -->
                            <form action="{{ route('customer.booking.review', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-2">Beri Bintang Kepuasan (1-5)</label>
                                    <div class="flex items-center gap-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="rating" value="{{ $i }}" {{ $i === 5 ? 'checked' : '' }} class="sr-only peer">
                                                <div class="w-10 h-10 rounded-xl bg-slate-100 peer-checked:bg-amber-400 peer-checked:text-white flex items-center justify-center text-slate-400 font-black text-sm transition-all">
                                                    {{ $i }} ★
                                                </div>
                                            </label>
                                        @endfor
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Komentar & Pengalaman Anda</label>
                                    <textarea name="komentar" rows="3" required class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs" placeholder="Ceritakan bagaimana hasil pengerjaan teknisi kami..."></textarea>
                                </div>

                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#20B8A6] hover:bg-[#169989] text-white font-bold text-xs shadow-md transition-all">
                                    Kirim Ulasan
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

                <!-- Timeline Logs Card -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                    <h3 class="font-bold text-base text-[#111B35] mb-4">Riwayat Perjalanan Pesanan</h3>
                    <div class="space-y-4 relative before:absolute before:inset-0 before:left-3.5 before:w-0.5 before:bg-slate-200">
                        @foreach($booking->statusLogs as $log)
                            <div class="relative flex items-start gap-3 pl-1">
                                <div class="w-6 h-6 rounded-full bg-[#4778D8] text-white flex items-center justify-center text-[10px] font-bold shrink-0 shadow-sm z-10">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </div>
                                <div class="flex-1 bg-white p-3 rounded-2xl border border-slate-100 shadow-sm text-xs">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-[#111B35] uppercase tracking-wider text-[10px]">{{ $log->status_terbaru }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $log->created_at->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                    <p class="text-slate-600">{{ $log->keterangan }}</p>
                                    @if($log->user)
                                        <span class="text-[10px] text-slate-400 block mt-1">Oleh: {{ $log->user->name }} ({{ $log->user->role }})</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- Right 5 cols: Jadwal, Alamat, dan Pembayaran -->
            <div class="lg:col-span-5 space-y-8 sticky top-28">
                
                <!-- Jadwal & Lokasi Servis -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                    <h3 class="font-bold text-base text-[#111B35] pb-3 border-b border-slate-100 mb-4">
                        Jadwal & Lokasi Pelaksanaan
                    </h3>

                    <div class="space-y-4 text-xs">
                        <div>
                            <span class="text-slate-400 block mb-0.5">Jadwal Kedatangan:</span>
                            <span class="font-bold text-sm text-[#111B35] flex items-center gap-1.5">
                                <i data-lucide="calendar" class="w-4 h-4 text-[#4778D8]"></i>
                                {{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('l, d F Y') }}
                            </span>
                            <span class="text-slate-600 font-semibold block mt-0.5">Pukul: {{ substr($booking->jam_booking, 0, 5) }} WIB</span>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <span class="text-slate-400 block mb-0.5">Kontak Penerima:</span>
                            <span class="font-bold text-slate-800">{{ $booking->nama_penerima }}</span>
                            <span class="block text-slate-500 font-mono">{{ $booking->telepon }}</span>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <span class="text-slate-400 block mb-0.5">Alamat Lengkap:</span>
                            <p class="text-slate-700 leading-relaxed font-medium">
                                {{ $booking->alamat }}, {{ $booking->kota }}, {{ $booking->provinsi }} {{ $booking->kode_pos }}
                            </p>
                        </div>

                        @if($booking->catatan)
                            <div class="pt-3 border-t border-slate-100 bg-amber-50/50 p-3 rounded-xl border border-amber-200">
                                <span class="font-bold text-amber-800 block mb-0.5">Catatan Tambahan:</span>
                                <p class="text-slate-600">{{ $booking->catatan }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Pembayaran Card -->
                <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <h3 class="font-bold text-base text-[#111B35]">Status Pembayaran</h3>
                        @if($booking->pembayaran && $booking->pembayaran->status_pembayaran === 'lunas')
                            <span class="badge-status bg-emerald-50 text-emerald-700 text-xs font-bold">LUNAS</span>
                        @elseif($booking->pembayaran && $booking->pembayaran->status_pembayaran === 'menunggu_verifikasi')
                            <span class="badge-status bg-amber-50 text-amber-700 text-xs font-bold">Verifikasi Admin</span>
                        @else
                            <span class="badge-status bg-slate-100 text-slate-700 text-xs">Belum Dibayar</span>
                        @endif
                    </div>

                    @if($booking->pembayaran && $booking->pembayaran->status_pembayaran === 'lunas')
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 space-y-1">
                            <div class="font-bold flex items-center gap-1.5 text-sm">
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                                Pembayaran Lunas
                            </div>
                            <p>Metode: {{ $booking->pembayaran->metode_pembayaran === 'transfer_bank' ? 'Transfer Bank' : 'Tunai / Cash on Service' }}</p>
                            <p>Jumlah: Rp {{ number_format($booking->pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                            @if($booking->pembayaran->waktu_verifikasi)
                                <p class="text-[10px] text-emerald-700">Diverifikasi pada: {{ $booking->pembayaran->waktu_verifikasi->format('d M Y, H:i') }} WIB</p>
                            @endif
                        </div>
                    @elseif(!in_array($booking->status, ['rejected', 'cancelled', 'waiting_quote_approval']))
                        <!-- Form Pembayaran Transfer atau Tunai -->
                        <form action="{{ route('customer.booking.pay', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Cara Pembayaran:</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="p-3 rounded-xl border border-slate-200 has-[:checked]:border-[#4778D8] has-[:checked]:bg-blue-50/50 cursor-pointer text-xs font-semibold">
                                        <input type="radio" name="metode_pembayaran" value="transfer_bank" checked onchange="togglePayMethod('transfer')" class="text-[#4778D8]">
                                        <span class="block mt-1 font-bold text-[#111B35]">Transfer Bank</span>
                                        <span class="text-[10px] text-slate-400">BCA, Mandiri, BRI</span>
                                    </label>
                                    <label class="p-3 rounded-xl border border-slate-200 has-[:checked]:border-[#4778D8] has-[:checked]:bg-blue-50/50 cursor-pointer text-xs font-semibold">
                                        <input type="radio" name="metode_pembayaran" value="tunai" onchange="togglePayMethod('cash')" class="text-[#4778D8]">
                                        <span class="block mt-1 font-bold text-[#111B35]">Bayar Tunai</span>
                                        <span class="text-[10px] text-slate-400">Bayar langsung saat teknisi tiba</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Panel Info Rekening Bank -->
                            <div id="transferInfoPanel" class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200 text-xs space-y-3">
                                <span class="font-bold text-[#111B35] block">Rekening Resmi FIXORA:</span>
                                <div class="bg-white p-3 rounded-xl border border-blue-100 flex items-center justify-between">
                                    <div>
                                        <div class="text-[10px] text-slate-400">Bank Central Asia (BCA)</div>
                                        <div class="font-mono font-black text-sm text-[#111B35]">8210-9844-21</div>
                                        <div class="text-[10px] text-slate-500">a.n. PT FIXORA SOLUSI RUMAH</div>
                                    </div>
                                    <span class="text-[10px] font-bold text-[#4778D8] bg-blue-50 px-2 py-1 rounded">BCA</span>
                                </div>

                                <div class="space-y-2 pt-2">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Bank Pengirim</label>
                                        <input type="text" name="nama_bank" placeholder="Misal: BCA, Mandiri, BRI" class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Nomor Rekening Pengirim</label>
                                        <input type="text" name="nomor_rekening_pengirim" placeholder="Nomor rekening Anda" class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Nama Pemilik Rekening</label>
                                        <input type="text" name="nama_pengirim" placeholder="Nama sesuai buku tabungan" class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Upload Bukti Transfer (Foto / Screenshot)</label>
                                        <input type="file" name="bukti_transfer" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#4778D8] file:text-white">
                                    </div>
                                </div>
                            </div>

                            <!-- Panel Cash Notice -->
                            <div id="cashInfoPanel" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                                <i data-lucide="info" class="w-4 h-4 inline-block mr-1 text-amber-600"></i>
                                Anda memilih <strong>Bayar Tunai</strong>. Pembayaran dilakukan secara langsung kepada teknisi setelah seluruh pekerjaan servis selesai dikerjakan.
                            </div>

                            <button type="submit" class="w-full py-3 rounded-2xl bg-[#111B35] hover:bg-[#4778D8] text-white font-bold text-xs shadow-md transition-colors flex items-center justify-center gap-2">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Kirim Informasi Pembayaran</span>
                            </button>
                        </form>
                    @endif
                </div>

            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePayMethod(method) {
        const transferPanel = document.getElementById('transferInfoPanel');
        const cashPanel = document.getElementById('cashInfoPanel');
        if (method === 'transfer') {
            transferPanel.classList.remove('hidden');
            cashPanel.classList.add('hidden');
        } else {
            transferPanel.classList.add('hidden');
            cashPanel.classList.remove('hidden');
        }
    }
</script>
@endpush
