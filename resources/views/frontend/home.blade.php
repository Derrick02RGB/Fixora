@extends('layouts.main')

@section('title', 'FIXORA - Your Home, Our Care | Pemesanan Jasa Perawatan Rumah Online')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32 bg-gradient-to-b from-white via-[#F3F6FC] to-[#F3F6FC]">
    <!-- Decorative Ambient Glows -->
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-gradient-to-tr from-[#4778D8]/15 to-[#20B8A6]/20 blur-3xl pointer-events-none -z-10 rounded-full"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-slate-200/80 mb-6 text-xs font-bold text-[#111B35]">
                    <span class="w-2 h-2 rounded-full bg-[#20B8A6] animate-pulse"></span>
                    <span>FIXORA &bull; Your Home, Our Care</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-[#111B35] tracking-tight leading-[1.15] mb-6">
                    Solusi Perawatan & Perbaikan Rumah <span class="bg-clip-text text-transparent bg-gradient-to-r from-[#4778D8] to-[#20B8A6]">Tanpa Ribet.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Pesan tukang servis AC, instalasi listrik, perbaikan pipa bocor, pengecatan dinding, hingga pembersihan rumah profesional langsung ke alamat Anda.
                </p>

                <!-- Quick Search Bar -->
                <form action="{{ route('services.index') }}" method="GET" class="p-2 sm:p-2.5 rounded-2xl sm:rounded-3xl bg-white shadow-xl shadow-slate-900/5 border border-slate-200/80 flex flex-col sm:flex-row items-center gap-2 max-w-xl mx-auto lg:mx-0">
                    <div class="relative w-full flex items-center pl-3">
                        <i data-lucide="search" class="w-5 h-5 text-slate-400 shrink-0"></i>
                        <input type="text" name="q" placeholder="Cari jasa: Cuci AC, Keran Bocor, Cat Tembok..." class="w-full border-0 bg-transparent text-sm focus:ring-0 text-slate-800 placeholder-slate-400 py-2.5 px-3">
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl sm:rounded-2xl bg-gradient-to-r from-[#111B35] to-[#4778D8] text-white font-bold text-sm shadow-md hover:opacity-95 transition-all shrink-0 flex items-center justify-center gap-2">
                        <span>Cari Jasa</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <!-- Quick Stats Badge -->
                <div class="grid grid-cols-3 gap-6 pt-10 border-t border-slate-200/60 mt-10 max-w-lg mx-auto lg:mx-0">
                    <div>
                        <div class="text-2xl sm:text-3xl font-black text-[#111B35]">7</div>
                        <div class="text-xs font-medium text-slate-500">Kategori Layanan</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-black text-[#4778D8]">30+</div>
                        <div class="text-xs font-medium text-slate-500">Pilihan Servis</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-black text-[#20B8A6]">100%</div>
                        <div class="text-xs font-medium text-slate-500">Bergaransi & Rapi</div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Card Visual (Modern Glassmorphism Card) -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <!-- Main Feature Showcase Card -->
                    <div class="p-6 sm:p-8 rounded-3xl glass-card shadow-2xl shadow-blue-900/10 border border-white/80 relative z-10 overflow-hidden">
                        <div class="flex items-center justify-between pb-6 border-b border-slate-100 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-[#20B8A6] flex items-center justify-center font-bold">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#111B35]">Layanan Terpopuler</h4>
                                    <p class="text-xs text-slate-400">Siap datang hari ini</p>
                                </div>
                            </div>
                            <span class="badge-status bg-emerald-50 text-emerald-700">Teknisi Siaga</span>
                        </div>

                        <!-- Mini Service List preview -->
                        <div class="space-y-3 mb-6">
                            <div class="p-3.5 rounded-2xl bg-[#F3F6FC] flex items-center justify-between hover:bg-slate-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-blue-100 text-[#4778D8] flex items-center justify-center">
                                        <i data-lucide="air-vent" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-[#111B35]">Cuci AC Standar</div>
                                        <div class="text-[11px] text-slate-500">Durasi: ~45 menit</div>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#4778D8]">Rp 75.000</span>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-[#F3F6FC] flex items-center justify-between hover:bg-slate-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-teal-100 text-[#20B8A6] flex items-center justify-center">
                                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-[#111B35]">General Cleaning</div>
                                        <div class="text-[11px] text-slate-500">Pembersihan rumah tuntas</div>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#20B8A6]">Rp 120.000</span>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-[#F3F6FC] flex items-center justify-between hover:bg-slate-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                        <i data-lucide="droplets" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-[#111B35]">Perbaikan Keran Bocor</div>
                                        <div class="text-[11px] text-slate-500">Pipa, shower, wastafel</div>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-indigo-600">Rp 65.000</span>
                            </div>
                        </div>

                        <!-- CTA in Card -->
                        <a href="{{ route('customer.booking.create') }}" class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] hover:opacity-95 text-white font-bold text-sm shadow-lg shadow-teal-500/20 flex items-center justify-center gap-2 transition-all">
                            <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                            <span>Pesan Sekarang (Bisa Multi-Servis)</span>
                        </a>
                    </div>

                    <!-- Floating Badge Review -->
                    <div class="absolute -bottom-6 -left-6 p-4 rounded-2xl glass-card shadow-xl border border-white/80 hidden sm:flex items-center gap-3 z-20">
                        <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center font-bold">
                            <i data-lucide="star" class="w-5 h-5 fill-amber-400 text-amber-400"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-[#111B35]">Rating 4.9 / 5.0</div>
                            <div class="text-[10px] text-slate-500">Dari ratusan rumah tangga</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 7 Kategori Layanan Section -->
<section id="kategori" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold uppercase tracking-wider text-[#4778D8]">Kategori Terlengkap</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#111B35] tracking-tight mt-2">
                Pilih Kategori Kebutuhan Rumah Anda
            </h2>
            <p class="text-sm text-slate-500 mt-3">
                Kami menyediakan 7 kategori utama layanan rumah dengan lebih dari 25 keahlian teknisi handal.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($categories as $cat)
                <a href="{{ route('services.index', ['kategori' => $cat->slug]) }}" class="group p-6 rounded-3xl glass-card border border-white/80 hover:border-[#4778D8]/40 hover:shadow-xl hover:shadow-blue-500/10 transition-all">
                    <div class="w-14 h-14 rounded-2xl bg-white text-[#4778D8] group-hover:bg-[#4778D8] group-hover:text-white flex items-center justify-center shadow-sm mb-5 transition-all">
                        @if($cat->slug === 'cleaning-service')
                            <i data-lucide="sparkles" class="w-7 h-7"></i>
                        @elseif($cat->slug === 'servis-ac')
                            <i data-lucide="air-vent" class="w-7 h-7"></i>
                        @elseif($cat->slug === 'servis-listrik')
                            <i data-lucide="zap" class="w-7 h-7"></i>
                        @elseif($cat->slug === 'servis-pipa-air')
                            <i data-lucide="droplets" class="w-7 h-7"></i>
                        @elseif($cat->slug === 'perbaikan-rumah')
                            <i data-lucide="home" class="w-7 h-7"></i>
                        @elseif($cat->slug === 'perakitan-pemasangan')
                            <i data-lucide="wrench" class="w-7 h-7"></i>
                        @elseif($cat->slug === 'perawatan-taman')
                            <i data-lucide="trees" class="w-7 h-7"></i>
                        @else
                            <i data-lucide="hammer" class="w-7 h-7"></i>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold text-[#111B35] group-hover:text-[#4778D8] transition-colors mb-2">
                        {{ $cat->nama_kategori }}
                    </h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">
                        {{ $cat->deskripsi }}
                    </p>
                    <div class="flex items-center justify-between text-xs font-semibold text-[#20B8A6] pt-3 border-t border-slate-200/60">
                        <span>{{ $cat->layanan_count }} Pilihan Layanan</span>
                        <i data-lucide="chevron-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
            @endforeach

            <!-- Card Lihat Semua -->
            <a href="{{ route('services.index') }}" class="group p-6 rounded-3xl bg-gradient-to-br from-[#111B35] to-[#1A2E5A] text-white flex flex-col justify-between hover:shadow-xl transition-all">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-white/10 text-[#20B8A6] flex items-center justify-center mb-5">
                        <i data-lucide="grid" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Semua Layanan FIXORA</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Lihat daftar 30+ seluruh jasa kami dan tentukan jadwal yang Anda inginkan.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs font-bold text-[#20B8A6] mt-6">
                    <span>Jelajahi Katalog Lengkap</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Layanan Populer Section -->
<section class="py-20 bg-[#F3F6FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#4778D8]">Pilihan Favorit</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#111B35] tracking-tight mt-1">
                    Layanan Populer Minggu Ini
                </h2>
                <p class="text-sm text-slate-500 mt-2">Daftar jasa yang paling banyak dipesan pelanggan dengan rating kepuasan tinggi.</p>
            </div>
            <a href="{{ route('services.index') }}" class="mt-4 md:mt-0 inline-flex items-center gap-2 text-sm font-bold text-[#4778D8] hover:text-[#3560BC] transition-colors">
                <span>Lihat Semua Layanan</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredServices as $service)
                <div class="glass-card rounded-3xl p-6 flex flex-col justify-between border border-white hover:border-[#4778D8]/30 transition-all hover:-translate-y-1 hover:shadow-xl">
                    <div>
                        <!-- Badge Category & Price Type -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-blue-50 text-[#4778D8]">
                                {{ $service->kategori->nama_kategori }}
                            </span>
                            @if($service->tipe_harga === 'estimasi')
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Estimasi
                                </span>
                            @else
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Harga Tetap
                                </span>
                            @endif
                        </div>

                        <h4 class="text-base font-bold text-[#111B35] mb-2 leading-snug">
                            <a href="{{ route('services.detail', $service->slug) }}" class="hover:text-[#4778D8] transition-colors">
                                {{ $service->nama_layanan }}
                            </a>
                        </h4>
                        <p class="text-xs text-slate-500 line-clamp-3 mb-6">
                            {{ $service->deskripsi }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex items-baseline justify-between mb-4">
                            <span class="text-[11px] text-slate-400">Biaya Layanan:</span>
                            <div class="text-right">
                                @if($service->tipe_harga === 'estimasi')
                                    <span class="text-xs font-semibold text-slate-400">Mulai dari</span>
                                    <span class="block text-base font-black text-[#111B35]">Rp {{ number_format($service->harga, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-base font-black text-[#111B35]">Rp {{ number_format($service->harga, 0, ',', '.') }}</span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('customer.booking.create', ['layanan_id' => $service->id]) }}" class="w-full py-2.5 px-4 rounded-xl bg-[#111B35] hover:bg-[#4778D8] text-white font-bold text-xs flex items-center justify-center gap-1.5 transition-colors">
                            <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                            <span>Pesan Jasa Ini</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section id="keunggulan" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold uppercase tracking-wider text-[#20B8A6]">Mengapa Memilih Kami</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#111B35] tracking-tight mt-2">
                Standar Pelayanan Terbaik untuk Rumah Anda
            </h2>
            <p class="text-sm text-slate-500 mt-3">
                Kami memastikan setiap kunjungan teknisi memberikan rasa aman, pengerjaan rapi, dan kepuasan maksimal.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="p-6 rounded-3xl bg-[#F3F6FC] text-center sm:text-left">
                <div class="w-12 h-12 rounded-2xl bg-[#4778D8] text-white flex items-center justify-center mb-6 shadow-md shadow-blue-500/20 mx-auto sm:mx-0">
                    <i data-lucide="award" class="w-6 h-6"></i>
                </div>
                <h4 class="text-lg font-bold text-[#111B35] mb-2">Teknisi Terverifikasi</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Setiap petugas diseleksi ketat berdasarkan keahlian teknis dan integritas kerja.
                </p>
            </div>

            <div class="p-6 rounded-3xl bg-[#F3F6FC] text-center sm:text-left">
                <div class="w-12 h-12 rounded-2xl bg-[#20B8A6] text-white flex items-center justify-center mb-6 shadow-md shadow-teal-500/20 mx-auto sm:mx-0">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <h4 class="text-lg font-bold text-[#111B35] mb-2">Multi-Layanan Sekaligus</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pesan cuci AC, perbaikan keran, dan potong rumput dalam 1 nomor booking yang praktis.
                </p>
            </div>

            <div class="p-6 rounded-3xl bg-[#F3F6FC] text-center sm:text-left">
                <div class="w-12 h-12 rounded-2xl bg-[#111B35] text-white flex items-center justify-center mb-6 shadow-md shadow-slate-900/20 mx-auto sm:mx-0">
                    <i data-lucide="badge-dollar-sign" class="w-6 h-6"></i>
                </div>
                <h4 class="text-lg font-bold text-[#111B35] mb-2">Biaya Transparan</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pilihan harga tetap atau estimasi resmi dengan persetujuan pelanggan sebelum dikerjakan.
                </p>
            </div>

            <div class="p-6 rounded-3xl bg-[#F3F6FC] text-center sm:text-left">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-6 shadow-md shadow-indigo-600/20 mx-auto sm:mx-0">
                    <i data-lucide="credit-card" class="w-6 h-6"></i>
                </div>
                <h4 class="text-lg font-bold text-[#111B35] mb-2">Transfer Bank & Tunai</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Bebas memilih bayar via transfer bank aman atau bayar tunai langsung saat pekerjaan tuntas.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni Pelanggan -->
@if($testimonials->count() > 0)
<section id="testimoni" class="py-20 bg-[#F3F6FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold uppercase tracking-wider text-[#4778D8]">Ulasan Nyata</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#111B35] tracking-tight mt-2">
                Apa Kata Pelanggan FIXORA?
            </h2>
            <p class="text-sm text-slate-500 mt-3">Kesan dan testimoni asli dari pemilik rumah yang mempercayakan perawatannya pada kami.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($testimonials as $ulasan)
                <div class="glass-card rounded-3xl p-6 border border-white flex flex-col justify-between">
                    <div>
                        <!-- Stars -->
                        <div class="flex items-center gap-1 text-amber-400 mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-4 h-4 {{ $i <= $ulasan->rating ? 'fill-amber-400' : 'text-slate-300' }}"></i>
                            @endfor
                        </div>
                        <p class="text-sm text-slate-600 italic leading-relaxed mb-6">
                            "{{ $ulasan->komentar }}"
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#4778D8] text-white flex items-center justify-center font-bold text-sm">
                            {{ substr($ulasan->user->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="text-xs font-bold text-[#111B35]">{{ $ulasan->user->name }}</div>
                            <div class="text-[11px] text-slate-400">Kode: {{ $ulasan->booking->kode_booking ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Call to Action Banner -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl hero-gradient text-white p-8 sm:p-14 relative overflow-hidden shadow-2xl">
            <div class="absolute -right-20 -bottom-20 w-96 h-96 rounded-full bg-[#20B8A6] opacity-20 blur-3xl pointer-events-none"></div>

            <div class="max-w-2xl relative z-10">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#20B8A6]/20 text-[#20B8A6] text-xs font-bold mb-4">
                    <i data-lucide="home" class="w-3.5 h-3.5"></i> Perawatan Rumah Masa Kini
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight mb-4">
                    Butuh Bantuan Perbaikan Rumah Sekarang?
                </h2>
                <p class="text-slate-300 text-sm leading-relaxed mb-8">
                    Jadwalkan kunjungan teknisi berpengalaman FIXORA dalam hitungan menit. Tentukan tanggal, pilih servis, dan nikmati hunian yang nyaman.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <a href="{{ route('customer.booking.create') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] hover:opacity-95 text-white font-bold text-sm shadow-lg shadow-teal-500/20 text-center transition-all">
                        Pesan Layanan Sekarang
                    </a>
                    <a href="{{ route('services.index') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm text-center transition-all border border-white/15">
                        Lihat Katalog Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
