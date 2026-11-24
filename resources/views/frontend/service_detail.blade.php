@extends('layouts.main')

@section('title', $service->nama_layanan . ' - FIXORA')

@section('content')
<div class="py-12 bg-[#F3F6FC]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-[#4778D8]">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('services.index') }}" class="hover:text-[#4778D8]">Layanan</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-[#111B35]">{{ $service->kategori->nama_kategori }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Service Overview -->
            <div class="lg:col-span-8 space-y-6">
                <div class="glass-card rounded-3xl p-8 border border-white">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#4778D8]">
                            {{ $service->kategori->nama_kategori }}
                        </span>
                        @if($service->tipe_harga === 'estimasi')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                Estimasi Biaya
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Harga Tetap
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#111B35] mb-4">
                        {{ $service->nama_layanan }}
                    </h1>

                    <p class="text-sm text-slate-600 leading-relaxed mb-8">
                        {{ $service->deskripsi }}
                    </p>

                    <h4 class="font-bold text-[#111B35] text-base mb-3">Deskripsi & Ruang Lingkup Pengerjaan</h4>
                    <div class="text-sm text-slate-600 leading-relaxed bg-[#F3F6FC] p-5 rounded-2xl border border-slate-200/60 mb-8">
                        {{ $service->deskripsi_lengkap ?? $service->deskripsi }}
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-slate-100">
                        <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-sm">
                            <span class="text-[11px] text-slate-400 block mb-1">Estimasi Durasi</span>
                            <span class="text-sm font-bold text-[#111B35] flex items-center gap-1.5">
                                <i data-lucide="clock" class="w-4 h-4 text-[#4778D8]"></i>
                                ~{{ $service->estimasi_durasi ?? 60 }} Menit
                            </span>
                        </div>
                        <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-sm">
                            <span class="text-[11px] text-slate-400 block mb-1">Kategori</span>
                            <span class="text-sm font-bold text-[#111B35] flex items-center gap-1.5">
                                <i data-lucide="tag" class="w-4 h-4 text-[#20B8A6]"></i>
                                {{ $service->kategori->nama_kategori }}
                            </span>
                        </div>
                        <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-sm">
                            <span class="text-[11px] text-slate-400 block mb-1">Garansi Layanan</span>
                            <span class="text-sm font-bold text-emerald-600 flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                                7 Hari Kerja
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Related Services -->
                @if($relatedServices->count() > 0)
                    <div>
                        <h3 class="font-bold text-[#111B35] text-lg mb-4">Layanan Terkait Lainnya</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($relatedServices as $rel)
                                <a href="{{ route('services.detail', $rel->slug) }}" class="glass-card p-4 rounded-2xl border border-white hover:border-[#4778D8]/30 transition-all flex items-center justify-between">
                                    <div>
                                        <div class="text-xs font-bold text-[#111B35] mb-1">{{ $rel->nama_layanan }}</div>
                                        <div class="text-[11px] text-slate-500">
                                            @if($rel->tipe_harga === 'estimasi')
                                                Mulai Rp {{ number_format($rel->harga, 0, ',', '.') }}
                                            @else
                                                Rp {{ number_format($rel->harga, 0, ',', '.') }}
                                            @endif
                                        </div>
                                    </div>
                                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right: Action Card -->
            <div class="lg:col-span-4 sticky top-28">
                <div class="glass-card rounded-3xl p-6 border border-white shadow-xl shadow-blue-900/5">
                    <span class="text-xs text-slate-400 block mb-1">Biaya Layanan</span>
                    
                    <div class="mb-6">
                        @if($service->tipe_harga === 'estimasi')
                            <span class="text-xs font-semibold text-slate-500 block">Estimasi mulai dari:</span>
                            <span class="text-3xl font-black text-[#111B35]">
                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                            </span>
                            <p class="text-[11px] text-amber-700 bg-amber-50 p-2.5 rounded-xl border border-amber-200 mt-2">
                                <strong>Catatan:</strong> Harga akhir akan diverifikasi oleh teknisi/admin berdasarkan luas atau tingkat kesulitan sebelum dikerjakan.
                            </p>
                        @else
                            <span class="text-3xl font-black text-[#111B35]">
                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                            </span>
                            <p class="text-[11px] text-emerald-700 bg-emerald-50 p-2.5 rounded-xl border border-emerald-200 mt-2">
                                Harga pasti tanpa biaya tersembunyi.
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('customer.booking.create', ['layanan_id' => $service->id]) }}" class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] hover:opacity-95 text-white font-bold text-sm shadow-lg shadow-teal-500/20 flex items-center justify-center gap-2 transition-all mb-4">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Pesan Layanan Ini</span>
                    </a>

                    <div class="space-y-3 pt-4 border-t border-slate-100 text-xs text-slate-500">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-4 h-4 text-[#20B8A6]"></i>
                            <span>Bisa digabung dengan jasa lain</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-4 h-4 text-[#20B8A6]"></i>
                            <span>Bebas pilih tanggal & jam kedatangan</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-4 h-4 text-[#20B8A6]"></i>
                            <span>Pembayaran via Transfer Bank atau Tunai</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
