@extends('layouts.main')

@section('title', 'FIXORA - Your Home, Our Care | Pemesanan Jasa Perawatan Rumah')

@section('content')
<!-- Apple-style Editorial Hero Section -->
<section class="pt-14 pb-20 lg:pt-24 lg:pb-28 bg-white border-b border-black/[0.06]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Hero Copy -->
            <div class="lg:col-span-7 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F5F5F7] border border-black/[0.06] mb-6 text-xs font-semibold text-[#1D1D1F]">
                    <span class="w-2 h-2 rounded-full bg-[#248A3D]"></span>
                    <span>FIXORA &bull; Your Home, Our Care</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-[#1D1D1F] tracking-tight leading-[1.08] mb-6">
                    Perawatan rumah. <span class="text-[#0071E3]">Sederhana dan terpercaya.</span>
                </h1>

                <p class="text-base sm:text-lg text-[#6E6E73] mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Pesan teknisi servis AC, instalasi listrik, perbaikan pipa bocor, pengecatan dinding, hingga pembersihan rumah langsung ke alamat Anda. Lihat detail layanan kapan saja sebelum memesan.
                </p>

                <!-- Search Pill -->
                <form action="{{ route('services.index') }}" method="GET" class="p-1.5 rounded-full bg-[#F5F5F7] border border-black/[0.08] flex items-center gap-2 max-w-xl mx-auto lg:mx-0 focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0071E3]/20 focus-within:border-[#0071E3] transition-all">
                    <div class="relative w-full flex items-center pl-4">
                        <i data-lucide="search" class="w-4 h-4 text-[#86868B] shrink-0"></i>
                        <input type="text" name="q" placeholder="Cari jasa: Cuci AC, Keran Bocor, Cat Tembok..." class="w-full border-0 bg-transparent text-sm focus:ring-0 text-[#1D1D1F] placeholder-[#86868B] py-2.5 px-3">
                    </div>
                    <button type="submit" class="px-6 py-2.5 rounded-full apple-btn-primary text-xs sm:text-sm shrink-0">
                        <span>Cari Jasa</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <!-- Clean Metric Row -->
                <div class="grid grid-cols-3 gap-6 pt-10 border-t border-black/[0.06] mt-10 max-w-lg mx-auto lg:mx-0">
                    <div>
                        <div class="text-2xl sm:text-3xl font-bold text-[#1D1D1F] tracking-tight">{{ $categories->count() }}</div>
                        <div class="text-xs text-[#6E6E73] mt-0.5">Kategori Utama</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-bold text-[#0071E3] tracking-tight">{{ $totalServices }}+</div>
                        <div class="text-xs text-[#6E6E73] mt-0.5">Pilihan Layanan</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-bold text-[#1D1D1F] tracking-tight">7 Hari</div>
                        <div class="text-xs text-[#6E6E73] mt-0.5">Garansi Layanan</div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Card (Interactive Detail Preview Without Login) -->
            <div class="lg:col-span-5">
                <div class="p-6 sm:p-7 rounded-[26px] bg-[#F5F5F7] border border-black/[0.06]">
                    <div class="flex items-center justify-between pb-5 border-b border-black/[0.06] mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#1D1D1F] text-white flex items-center justify-center">
                                <i data-lucide="sparkles" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-[#1D1D1F]">Layanan Unggulan</h4>
                                <p class="text-[11px] text-[#6E6E73]">Klik untuk lihat detail tanpa login</p>
                            </div>
                        </div>
                        <span class="badge-status bg-[#E8F8EC] text-[#1D8A34]">Teknisi Siap</span>
                    </div>

                    <div class="space-y-2.5 mb-5">
                        @foreach($heroServices as $hs)
                            <a href="{{ route('services.detail', $hs->slug) }}" class="p-3.5 rounded-2xl bg-white border border-black/[0.05] flex items-center justify-between hover:border-[#0071E3]/40 hover:shadow-apple transition-all group">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-[#E8F2FF] text-[#0071E3] flex items-center justify-center shrink-0">
                                        <i data-lucide="wrench" class="w-4 h-4"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-semibold text-[#1D1D1F] group-hover:text-[#0071E3] truncate transition-colors">{{ $hs->nama_layanan }}</div>
                                        <div class="text-[11px] text-[#86868B]">Durasi: ~{{ $hs->estimasi_durasi ?? 60 }} mnt &bull; Lihat detail &rarr;</div>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#1D1D1F] shrink-0 ml-2">Rp {{ number_format($hs->harga, 0, ',', '.') }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('services.index') }}" class="py-3 px-4 rounded-full apple-btn-secondary text-xs">
                            Lihat Katalog
                        </a>
                        <a href="{{ route('customer.booking.create') }}" class="py-3 px-4 rounded-full apple-btn-primary text-xs">
                            <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
                            <span>Pesan Sekarang</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 7 Kategori Layanan -->
<section id="kategori" class="py-20 bg-[#F5F5F7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#0071E3]">Kategori Lengkap</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#1D1D1F] tracking-tight mt-2">
                Pilih kebutuhan rumah Anda.
            </h2>
            <p class="text-sm text-[#6E6E73] mt-3">
                Tujuh kategori utama dengan keahlian teknisi tersertifikasi.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($categories as $cat)
                <a href="{{ route('services.index', ['kategori' => $cat->slug]) }}" class="group p-6 rounded-3xl apple-card-hover flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-[#F5F5F7] text-[#1D1D1F] group-hover:bg-[#0071E3] group-hover:text-white flex items-center justify-center mb-5 transition-colors">
                            @if($cat->slug === 'cleaning-service')
                                <i data-lucide="sparkles" class="w-6 h-6"></i>
                            @elseif($cat->slug === 'servis-ac')
                                <i data-lucide="air-vent" class="w-6 h-6"></i>
                            @elseif($cat->slug === 'servis-listrik')
                                <i data-lucide="zap" class="w-6 h-6"></i>
                            @elseif($cat->slug === 'servis-pipa-air')
                                <i data-lucide="droplets" class="w-6 h-6"></i>
                            @elseif($cat->slug === 'perbaikan-rumah')
                                <i data-lucide="home" class="w-6 h-6"></i>
                            @elseif($cat->slug === 'perakitan-pemasangan')
                                <i data-lucide="wrench" class="w-6 h-6"></i>
                            @elseif($cat->slug === 'perawatan-taman')
                                <i data-lucide="trees" class="w-6 h-6"></i>
                            @else
                                <i data-lucide="{{ $cat->icon ?? 'hammer' }}" class="w-6 h-6"></i>
                            @endif
                        </div>
                        <h3 class="text-base font-bold text-[#1D1D1F] group-hover:text-[#0071E3] transition-colors mb-1.5">
                            {{ $cat->nama_kategori }}
                        </h3>
                        <p class="text-xs text-[#6E6E73] leading-relaxed mb-4 line-clamp-2">
                            {{ $cat->deskripsi }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between text-xs font-semibold text-[#0071E3] pt-3 border-t border-black/[0.06]">
                        <span>{{ $cat->layanan_count }} Layanan</span>
                        <i data-lucide="chevron-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
            @endforeach

            <!-- Semua Layanan Card -->
            <a href="{{ route('services.index') }}" class="group p-6 rounded-3xl bg-[#1D1D1F] text-white flex flex-col justify-between hover:bg-[#2C2C2E] transition-colors">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-white/10 text-white flex items-center justify-center mb-5">
                        <i data-lucide="grid" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-base font-bold text-white mb-1.5">Semua Layanan FIXORA</h3>
                    <p class="text-xs text-[#A1A1A6] leading-relaxed">
                        Jelajahi {{ $totalServices }}+ daftar jasa lengkap beserta estimasi durasi dan rincian biaya.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs font-semibold text-[#64D2FF] mt-6">
                    <span>Buka Katalog</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Layanan Populer Section -->
<section class="py-20 bg-white border-y border-black/[0.06]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#0071E3]">Pilihan Favorit</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#1D1D1F] tracking-tight mt-1">
                    Layanan Populer
                </h2>
                <p class="text-sm text-[#6E6E73] mt-2">Klik Detail untuk membaca rincian pengerjaan, harga, durasi, dan foto sebelum memesan.</p>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0071E3] hover:underline shrink-0">
                <span>Lihat Semua Layanan</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredServices as $service)
                <div class="rounded-3xl bg-[#F5F5F7] border border-black/[0.05] overflow-hidden flex flex-col justify-between hover:bg-white hover:shadow-apple-md transition-all">
                    <div>
                        <a href="{{ route('services.detail', $service->slug) }}" class="block aspect-[16/10] bg-[#E8E8ED] overflow-hidden relative group">
                            <img src="{{ $service->foto_url }}" alt="{{ $service->nama_layanan }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-semibold px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[#1D1D1F] border border-black/[0.06]">
                                {{ $service->kategori?->nama_kategori ?? 'Umum' }}
                            </span>
                        </a>

                        <div class="p-5 pb-0">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                @if($service->tipe_harga === 'estimasi')
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FFF4E5] text-[#B26800]">Estimasi</span>
                                @else
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#E8F8EC] text-[#1D8A34]">Harga Tetap</span>
                                @endif
                                <span class="text-[11px] text-[#86868B] flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i>
                                    ~{{ $service->estimasi_durasi ?? 60 }} mnt
                                </span>
                            </div>

                            <h4 class="text-sm font-bold text-[#1D1D1F] mb-1.5 leading-snug">
                                <a href="{{ route('services.detail', $service->slug) }}" class="hover:text-[#0071E3] transition-colors">
                                    {{ $service->nama_layanan }}
                                </a>
                            </h4>
                            <p class="text-xs text-[#6E6E73] line-clamp-2 mb-4">
                                {{ $service->deskripsi }}
                            </p>
                        </div>
                    </div>

                    <div class="p-5 pt-3">
                        <div class="pt-3 border-t border-black/[0.06] flex items-baseline justify-between mb-4">
                            <span class="text-[11px] text-[#86868B]">Biaya:</span>
                            <div class="text-right">
                                @if($service->tipe_harga === 'estimasi')
                                    <span class="text-[10px] text-[#86868B]">Mulai </span>
                                @endif
                                <span class="text-sm font-bold text-[#1D1D1F]">Rp {{ number_format($service->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('services.detail', $service->slug) }}" class="py-2 px-3 rounded-full apple-btn-secondary text-xs">
                                Lihat Detail
                            </a>
                            <a href="{{ route('customer.booking.create', ['layanan_id' => $service->id]) }}" class="py-2 px-3 rounded-full apple-btn-primary text-xs">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Keunggulan Bento Section -->
<section id="keunggulan" class="py-20 bg-[#F5F5F7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#0071E3]">Standar Layanan</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#1D1D1F] tracking-tight mt-2">
                Mengapa FIXORA.
            </h2>
            <p class="text-sm text-[#6E6E73] mt-3">
                Setiap detail dirancang untuk memberikan ketenangan dan hasil pengerjaan terbaik.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div class="p-6 rounded-3xl apple-card">
                <div class="w-11 h-11 rounded-2xl bg-[#E8F2FF] text-[#0071E3] flex items-center justify-center mb-5">
                    <i data-lucide="award" class="w-5 h-5"></i>
                </div>
                <h4 class="text-base font-bold text-[#1D1D1F] mb-2">Teknisi Terverifikasi</h4>
                <p class="text-xs text-[#6E6E73] leading-relaxed">
                    Setiap petugas diseleksi berdasarkan keahlian teknis dan rekam jejak kerja lapangan.
                </p>
            </div>

            <div class="p-6 rounded-3xl apple-card">
                <div class="w-11 h-11 rounded-2xl bg-[#E8F8EC] text-[#1D8A34] flex items-center justify-center mb-5">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
                <h4 class="text-base font-bold text-[#1D1D1F] mb-2">Multi-Layanan</h4>
                <p class="text-xs text-[#6E6E73] leading-relaxed">
                    Gabungkan cuci AC, perbaikan keran, dan potong rumput dalam satu nomor booking praktis.
                </p>
            </div>

            <div class="p-6 rounded-3xl apple-card">
                <div class="w-11 h-11 rounded-2xl bg-[#F5F5F7] text-[#1D1D1F] flex items-center justify-center mb-5">
                    <i data-lucide="badge-dollar-sign" class="w-5 h-5"></i>
                </div>
                <h4 class="text-base font-bold text-[#1D1D1F] mb-2">Harga Transparan</h4>
                <p class="text-xs text-[#6E6E73] leading-relaxed">
                    Pilihan biaya tetap atau estimasi resmi yang memerlukan persetujuan Anda terlebih dahulu.
                </p>
            </div>

            <div class="p-6 rounded-3xl apple-card">
                <div class="w-11 h-11 rounded-2xl bg-[#FFF4E5] text-[#B26800] flex items-center justify-center mb-5">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                </div>
                <h4 class="text-base font-bold text-[#1D1D1F] mb-2">Transfer & Tunai</h4>
                <p class="text-xs text-[#6E6E73] leading-relaxed">
                    Fleksibel memilih pembayaran via transfer bank terverifikasi atau tunai di tempat.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni Pelanggan -->
@if($testimonials->count() > 0)
<section id="testimoni" class="py-20 bg-white border-t border-black/[0.06]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#0071E3]">Ulasan Pelanggan</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-[#1D1D1F] tracking-tight mt-2">
                Dipercaya oleh pemilik rumah.
            </h2>
            <p class="text-sm text-[#6E6E73] mt-3">Testimoni asli dari pelanggan setelah layanan diselesaikan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($testimonials as $ulasan)
                <div class="rounded-3xl bg-[#F5F5F7] p-6 border border-black/[0.05] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-[#FF9500] mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-4 h-4 {{ $i <= $ulasan->rating ? 'fill-[#FF9500]' : 'text-[#D2D2D7]' }}"></i>
                            @endfor
                        </div>
                        <p class="text-sm text-[#1D1D1F] leading-relaxed mb-6">
                            "{{ $ulasan->komentar }}"
                        </p>
                    </div>

                    <div class="pt-4 border-t border-black/[0.06] flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#1D1D1F] text-white flex items-center justify-center font-semibold text-xs">
                            {{ substr($ulasan->user?->name ?? 'P', 0, 1) }}
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-[#1D1D1F]">{{ $ulasan->user?->name ?? 'Pelanggan' }}</div>
                            <div class="text-[11px] text-[#86868B]">Kode: {{ $ulasan->booking?->kode_booking ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Minimalist Apple CTA -->
<section class="py-16 bg-[#F5F5F7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-[28px] bg-[#1D1D1F] text-white p-8 sm:p-14 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="text-2xl sm:text-4xl font-bold text-white tracking-tight leading-tight mb-3">
                    Siap merawat rumah Anda hari ini?
                </h2>
                <p class="text-[#A1A1A6] text-sm leading-relaxed">
                    Jelajahi detail layanan kami tanpa perlu akun, lalu jadwalkan kunjungan teknisi kapan saja Anda siap.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-center gap-3 shrink-0">
                <a href="{{ route('services.index') }}" class="w-full sm:w-auto px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-sm text-center transition-colors">
                    Jelajahi Katalog
                </a>
                <a href="{{ route('customer.booking.create') }}" class="w-full sm:w-auto px-7 py-3 rounded-full apple-btn-primary text-xs sm:text-sm">
                    Pesan Layanan
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
