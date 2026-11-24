@extends('layouts.main')

@section('title', 'Katalog Layanan - FIXORA')

@section('content')
<div class="py-12 bg-[#F3F6FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-10 text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-[#4778D8]">Katalog FIXORA</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#111B35] tracking-tight mt-2">
                Daftar Lengkap Jasa Rumah Tangga
            </h1>
            <p class="text-sm text-slate-500 mt-2">Temukan teknisi ahli untuk setiap kebutuhan perbaikan dan perawatan rumah Anda.</p>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="glass-card rounded-3xl p-6 mb-8 border border-white">
            <form action="{{ route('services.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                
                <!-- Search Keyword -->
                <div class="md:col-span-5 relative">
                    <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama layanan..."
                        class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-[#4778D8] focus:border-transparent">
                </div>

                <!-- Category Select -->
                <div class="md:col-span-4">
                    <select name="kategori" class="w-full py-3 px-4 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-[#4778D8] focus:border-transparent">
                        <option value="">Semua Kategori ({{ $categories->count() }})</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('kategori') === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }} ({{ $cat->layanan_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Type Select -->
                <div class="md:col-span-2">
                    <select name="tipe" class="w-full py-3 px-4 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-[#4778D8] focus:border-transparent">
                        <option value="">Semua Biaya</option>
                        <option value="fixed" {{ request('tipe') === 'fixed' ? 'selected' : '' }}>Harga Tetap</option>
                        <option value="estimasi" {{ request('tipe') === 'estimasi' ? 'selected' : '' }}>Estimasi</option>
                    </select>
                </div>

                <!-- Submit Filter Button -->
                <div class="md:col-span-1">
                    <button type="submit" class="w-full py-3 rounded-2xl bg-[#111B35] hover:bg-[#4778D8] text-white flex items-center justify-center transition-colors shadow-sm" title="Terapkan Filter">
                        <i data-lucide="filter" class="w-5 h-5"></i>
                    </button>
                </div>
            </form>

            <!-- Quick Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pt-4 mt-4 border-t border-slate-100 no-scrollbar">
                <a href="{{ route('services.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold shrink-0 transition-all {{ !request('kategori') ? 'bg-[#4778D8] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('services.index', ['kategori' => $cat->slug]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold shrink-0 transition-all {{ request('kategori') === $cat->slug ? 'bg-[#4778D8] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100' }}">
                        {{ $cat->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Services Grid -->
        @if($services->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $item)
                    <div class="glass-card rounded-3xl p-6 flex flex-col justify-between border border-white hover:border-[#4778D8]/30 transition-all hover:shadow-xl">
                        <div>
                            <!-- Header info -->
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-blue-50 text-[#4778D8]">
                                    {{ $item->kategori->nama_kategori }}
                                </span>
                                @if($item->tipe_harga === 'estimasi')
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                        Estimasi
                                    </span>
                                @else
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Harga Tetap
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-lg font-bold text-[#111B35] mb-2 leading-snug">
                                <a href="{{ route('services.detail', $item->slug) }}" class="hover:text-[#4778D8] transition-colors">
                                    {{ $item->nama_layanan }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-500 leading-relaxed mb-6 line-clamp-3">
                                {{ $item->deskripsi }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-4 text-xs">
                                <span class="text-slate-400 flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                    ~{{ $item->estimasi_durasi ?? 60 }} Menit
                                </span>
                                <div class="text-right">
                                    @if($item->tipe_harga === 'estimasi')
                                        <span class="text-[10px] text-slate-400 block -mb-0.5">Mulai dari</span>
                                    @endif
                                    <span class="text-base font-black text-[#111B35]">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('services.detail', $item->slug) }}" class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs text-center transition-colors">
                                    Detail
                                </a>
                                <a href="{{ route('customer.booking.create', ['layanan_id' => $item->id]) }}" class="py-2.5 px-3 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs text-center transition-colors flex items-center justify-center gap-1 shadow-sm">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Pesan</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $services->links() }}
            </div>
        @else
            <div class="glass-card rounded-3xl p-12 text-center max-w-md mx-auto border border-white">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="search-x" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-[#111B35] mb-1">Layanan Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 mb-6">Coba ganti kata kunci atau pilih kategori layanan lain.</p>
                <a href="{{ route('services.index') }}" class="px-5 py-2.5 rounded-xl bg-[#111B35] text-white text-xs font-bold inline-block">
                    Reset Filter
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
