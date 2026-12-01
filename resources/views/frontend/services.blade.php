@extends('layouts.main')

@section('title', 'Katalog Layanan - FIXORA')

@section('content')
<div class="py-12 bg-[#F5F5F7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-10 text-center max-w-2xl mx-auto">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#0071E3]">Katalog FIXORA</span>
            <h1 class="text-3xl sm:text-4xl font-bold text-[#1D1D1F] tracking-tight mt-2">
                Semua Layanan Perawatan Rumah
            </h1>
            <p class="text-sm text-[#6E6E73] mt-2">Buka detail layanan kapan saja tanpa login untuk melihat ruang lingkup kerja, durasi, dan rincian biaya.</p>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="apple-card rounded-3xl p-5 sm:p-6 mb-8">
            <form action="{{ route('services.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                
                <div class="md:col-span-5 relative">
                    <i data-lucide="search" class="w-4 h-4 text-[#86868B] absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi layanan..."
                        class="w-full pl-10 pr-4 py-2.5 apple-input text-xs sm:text-sm">
                </div>

                <div class="md:col-span-4">
                    <select name="kategori" class="w-full py-2.5 px-3.5 apple-input text-xs sm:text-sm">
                        <option value="">Semua Kategori ({{ $categories->count() }})</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('kategori') === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }} ({{ $cat->layanan_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="tipe" class="w-full py-2.5 px-3.5 apple-input text-xs sm:text-sm">
                        <option value="">Semua Biaya</option>
                        <option value="fixed" {{ request('tipe') === 'fixed' ? 'selected' : '' }}>Harga Tetap</option>
                        <option value="estimasi" {{ request('tipe') === 'estimasi' ? 'selected' : '' }}>Estimasi</option>
                    </select>
                </div>

                <div class="md:col-span-1">
                    <button type="submit" class="w-full py-2.5 rounded-xl apple-btn-dark text-xs" title="Terapkan Filter">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>

            <!-- Quick Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pt-4 mt-4 border-t border-black/[0.06] no-scrollbar">
                <a href="{{ route('services.index') }}" class="px-4 py-1.5 rounded-full text-xs font-semibold shrink-0 transition-colors {{ !request('kategori') ? 'bg-[#1D1D1F] text-white' : 'bg-[#F5F5F7] text-[#6E6E73] hover:text-[#1D1D1F]' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('services.index', ['kategori' => $cat->slug]) }}" class="px-4 py-1.5 rounded-full text-xs font-semibold shrink-0 transition-colors {{ request('kategori') === $cat->slug ? 'bg-[#1D1D1F] text-white' : 'bg-[#F5F5F7] text-[#6E6E73] hover:text-[#1D1D1F]' }}">
                        {{ $cat->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Services Grid -->
        @if($services->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $item)
                    <div class="apple-card-hover rounded-3xl overflow-hidden flex flex-col justify-between">
                        <div>
                            <a href="{{ route('services.detail', $item->slug) }}" class="block aspect-[16/9] bg-[#F5F5F7] relative overflow-hidden border-b border-black/[0.05] group">
                                <img src="{{ $item->foto_url }}" alt="{{ $item->nama_layanan }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3 left-3 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-sm text-[#1D1D1F] border border-black/[0.06]">
                                    {{ $item->kategori?->nama_kategori ?? 'Umum' }}
                                </span>
                            </a>

                            <div class="p-6 pb-0">
                                <div class="flex items-center justify-between mb-2">
                                    @if($item->tipe_harga === 'estimasi')
                                        <span class="badge-status bg-[#FFF4E5] text-[#B26800]">Estimasi</span>
                                    @else
                                        <span class="badge-status bg-[#E8F8EC] text-[#1D8A34]">Harga Tetap</span>
                                    @endif
                                    <span class="text-[#86868B] text-xs flex items-center gap-1">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        ~{{ $item->estimasi_durasi ?? 60 }} Menit
                                    </span>
                                </div>

                                <h3 class="text-base font-bold text-[#1D1D1F] mb-2 leading-snug">
                                    <a href="{{ route('services.detail', $item->slug) }}" class="hover:text-[#0071E3] transition-colors">
                                        {{ $item->nama_layanan }}
                                    </a>
                                </h3>

                                <p class="text-xs text-[#6E6E73] leading-relaxed mb-4 line-clamp-3">
                                    {{ $item->deskripsi }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 pt-3">
                            <div class="flex items-baseline justify-between mb-4 pt-3 border-t border-black/[0.06] text-xs">
                                <span class="text-[#86868B]">Biaya Layanan:</span>
                                <div class="text-right">
                                    @if($item->tipe_harga === 'estimasi')
                                        <span class="text-[10px] text-[#86868B]">Mulai dari </span>
                                    @endif
                                    <span class="text-base font-bold text-[#1D1D1F]">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <a href="{{ route('services.detail', $item->slug) }}" class="py-2.5 px-3 rounded-full apple-btn-secondary text-xs">
                                    Lihat Detail
                                </a>
                                <a href="{{ route('customer.booking.create', ['layanan_id' => $item->id]) }}" class="py-2.5 px-3 rounded-full apple-btn-primary text-xs">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Pesan</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $services->links() }}
            </div>
        @else
            <div class="apple-card rounded-3xl p-12 text-center max-w-md mx-auto">
                <div class="w-14 h-14 rounded-2xl bg-[#F5F5F7] text-[#86868B] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="search-x" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-bold text-[#1D1D1F] mb-1">Layanan Tidak Ditemukan</h3>
                <p class="text-xs text-[#6E6E73] mb-6">Coba ganti kata kunci atau pilih kategori layanan lain.</p>
                <a href="{{ route('services.index') }}" class="px-5 py-2.5 rounded-full apple-btn-dark text-xs">
                    Reset Filter
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
