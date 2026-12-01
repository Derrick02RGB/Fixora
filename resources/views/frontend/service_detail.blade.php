@extends('layouts.main')

@section('title', $service->nama_layanan . ' - FIXORA')

@section('content')
<div class="py-10 bg-[#F5F5F7]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-medium text-[#6E6E73] mb-6 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-[#0071E3]">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#86868B]"></i>
            <a href="{{ route('services.index') }}" class="hover:text-[#0071E3]">Layanan</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#86868B]"></i>
            <a href="{{ route('services.index', ['kategori' => $service->kategori?->slug]) }}" class="hover:text-[#0071E3]">{{ $service->kategori?->nama_kategori ?? 'Umum' }}</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#86868B]"></i>
            <span class="text-[#1D1D1F] font-semibold">{{ $service->nama_layanan }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Service Overview (Bisa dilihat pelanggan tanpa login) -->
            <div class="lg:col-span-8 space-y-6">
                <div class="apple-card rounded-3xl overflow-hidden">
                    <!-- Service Photo / Banner -->
                    <div class="aspect-[16/8] bg-[#F5F5F7] border-b border-black/[0.06] relative overflow-hidden">
                        <img src="{{ $service->foto_url }}" alt="{{ $service->nama_layanan }}" class="w-full h-full object-cover">
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center flex-wrap gap-2 mb-4">
                            <span class="badge-status bg-[#E8F2FF] text-[#0071E3]">
                                {{ $service->kategori?->nama_kategori ?? 'Umum' }}
                            </span>
                            @if($service->tipe_harga === 'estimasi')
                                <span class="badge-status bg-[#FFF4E5] text-[#B26800]">
                                    Estimasi Biaya
                                </span>
                            @else
                                <span class="badge-status bg-[#E8F8EC] text-[#1D8A34]">
                                    Harga Tetap
                                </span>
                            @endif
                            @if($reviews->count() > 0)
                                <span class="badge-status bg-[#F5F5F7] text-[#1D1D1F]">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-[#FF9500] text-[#FF9500]"></i>
                                    {{ $avgRating }} ({{ $reviews->count() }} Ulasan)
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold text-[#1D1D1F] tracking-tight mb-3">
                            {{ $service->nama_layanan }}
                        </h1>

                        <p class="text-sm text-[#6E6E73] leading-relaxed mb-6">
                            {{ $service->deskripsi }}
                        </p>

                        <h4 class="font-bold text-[#1D1D1F] text-sm mb-2.5">Deskripsi & Ruang Lingkup Pengerjaan</h4>
                        <div class="text-sm text-[#1D1D1F] leading-relaxed bg-[#F5F5F7] p-5 rounded-2xl border border-black/[0.05] mb-6">
                            {{ $service->deskripsi_lengkap ?? $service->deskripsi }}
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-5 border-t border-black/[0.06]">
                            <div class="p-4 rounded-2xl bg-[#F5F5F7]">
                                <span class="text-[11px] text-[#86868B] block mb-1">Estimasi Durasi</span>
                                <span class="text-sm font-bold text-[#1D1D1F] flex items-center gap-1.5">
                                    <i data-lucide="clock" class="w-4 h-4 text-[#0071E3]"></i>
                                    ~{{ $service->estimasi_durasi ?? 60 }} Menit
                                </span>
                            </div>
                            <div class="p-4 rounded-2xl bg-[#F5F5F7]">
                                <span class="text-[11px] text-[#86868B] block mb-1">Kategori</span>
                                <span class="text-sm font-bold text-[#1D1D1F] flex items-center gap-1.5">
                                    <i data-lucide="tag" class="w-4 h-4 text-[#1D1D1F]"></i>
                                    {{ $service->kategori?->nama_kategori ?? 'Umum' }}
                                </span>
                            </div>
                            <div class="p-4 rounded-2xl bg-[#F5F5F7]">
                                <span class="text-[11px] text-[#86868B] block mb-1">Garansi Layanan</span>
                                <span class="text-sm font-bold text-[#1D8A34] flex items-center gap-1.5">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                    7 Hari Kerja
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ulasan Pelanggan untuk Layanan Ini (Publik / Tanpa Login) -->
                @if($reviews->count() > 0)
                    <div class="apple-card rounded-3xl p-6 sm:p-8">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-[#1D1D1F] text-base">Ulasan Pelanggan untuk Layanan Ini</h3>
                            <span class="text-xs font-semibold text-[#6E6E73]">{{ $avgRating }} / 5.0</span>
                        </div>
                        <div class="space-y-3">
                            @foreach($reviews as $rev)
                                <div class="p-4 rounded-2xl bg-[#F5F5F7] text-xs space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-[#1D1D1F]">{{ $rev->user?->name ?? 'Pelanggan' }}</span>
                                        <div class="flex items-center gap-0.5 text-[#FF9500]">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'fill-[#FF9500]' : 'text-[#D2D2D7]' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-[#6E6E73]">"{{ $rev->komentar }}"</p>
                                    @if($rev->petugas?->user)
                                        <span class="text-[10px] text-[#86868B] block">Teknisi: {{ $rev->petugas->user->name }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Related Services -->
                @if($relatedServices->count() > 0)
                    <div>
                        <h3 class="font-bold text-[#1D1D1F] text-base mb-4">Layanan Terkait Lainnya</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            @foreach($relatedServices as $rel)
                                <a href="{{ route('services.detail', $rel->slug) }}" class="apple-card-hover p-4 rounded-2xl flex items-center justify-between">
                                    <div>
                                        <div class="text-xs font-bold text-[#1D1D1F] mb-1">{{ $rel->nama_layanan }}</div>
                                        <div class="text-[11px] text-[#6E6E73]">
                                            @if($rel->tipe_harga === 'estimasi')
                                                Mulai Rp {{ number_format($rel->harga, 0, ',', '.') }}
                                            @else
                                                Rp {{ number_format($rel->harga, 0, ',', '.') }}
                                            @endif
                                        </div>
                                    </div>
                                    <i data-lucide="chevron-right" class="w-4 h-4 text-[#86868B]"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right: Action Card -->
            <div class="lg:col-span-4 sticky top-24">
                <div class="apple-card rounded-3xl p-6 shadow-apple-md">
                    <span class="text-xs text-[#86868B] block mb-1">Biaya Layanan</span>
                    
                    <div class="mb-6">
                        @if($service->tipe_harga === 'estimasi')
                            <span class="text-xs font-medium text-[#6E6E73] block">Estimasi mulai dari:</span>
                            <span class="text-3xl font-bold text-[#1D1D1F] tracking-tight">
                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                            </span>
                            <p class="text-[11px] text-[#B26800] bg-[#FFF4E5] p-3 rounded-2xl mt-3 leading-relaxed">
                                <strong>Catatan:</strong> Harga akhir akan diverifikasi admin sesuai kondisi lapangan sebelum dikerjakan.
                            </p>
                        @else
                            <span class="text-3xl font-bold text-[#1D1D1F] tracking-tight">
                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                            </span>
                            <p class="text-[11px] text-[#1D8A34] bg-[#E8F8EC] p-3 rounded-2xl mt-3">
                                Harga pasti tanpa biaya tersembunyi.
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('customer.booking.create', ['layanan_id' => $service->id]) }}" class="w-full py-3.5 px-4 rounded-full apple-btn-primary text-sm mb-3">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Pesan Layanan Ini</span>
                    </a>

                    @guest
                        <p class="text-[11px] text-center text-[#86868B] mb-4">
                            Anda dapat melihat seluruh detail terlebih dahulu. Saat menekan Pesan, Anda akan diarahkan untuk masuk akun.
                        </p>
                    @endguest

                    <div class="space-y-3 pt-4 border-t border-black/[0.06] text-xs text-[#6E6E73]">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-4 h-4 text-[#248A3D] shrink-0"></i>
                            <span>Bisa digabung dengan jasa lain</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-4 h-4 text-[#248A3D] shrink-0"></i>
                            <span>Bebas pilih tanggal & jam kedatangan</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-4 h-4 text-[#248A3D] shrink-0"></i>
                            <span>Pembayaran Transfer Bank atau Tunai</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
