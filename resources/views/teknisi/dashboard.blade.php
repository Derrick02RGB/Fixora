@extends('layouts.teknisi')

@section('title', 'Dashboard Teknisi - FIXORA')

@section('content')
<div class="space-y-5">

    {{-- Profile Header --}}
    <div class="apple-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#1D1D1F] text-white flex items-center justify-center font-black text-xl flex-shrink-0">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div>
                <div class="text-xs font-semibold text-[#8E8E93] uppercase tracking-wide mb-0.5">Teknisi FIXORA</div>
                <h1 class="text-lg font-black text-[#1D1D1F]">{{ auth()->user()->name }}</h1>
                <p class="text-xs text-[#8E8E93]">{{ $petugas->keahlian }}</p>
            </div>
        </div>

        {{-- Availability Toggle --}}
        <form action="{{ route('teknisi.availability.update') }}" method="POST" class="flex items-center gap-2 bg-[#F5F5F7] p-1.5 rounded-2xl">
            @csrf
            <button type="submit" name="status_ketersediaan" value="tersedia"
                class="px-4 py-2 rounded-xl text-xs font-semibold transition-all {{ $petugas->status_ketersediaan === 'tersedia' ? 'bg-white text-[#15803D] shadow-sm border border-black/8' : 'text-[#8E8E93] hover:text-[#1D1D1F]' }}">
                ● Siap Tugas
            </button>
            <button type="submit" name="status_ketersediaan" value="sibuk"
                class="px-4 py-2 rounded-xl text-xs font-semibold transition-all {{ $petugas->status_ketersediaan === 'sibuk' ? 'bg-white text-[#B45309] shadow-sm border border-black/8' : 'text-[#8E8E93] hover:text-[#1D1D1F]' }}">
                ● Sedang Sibuk
            </button>
        </form>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="apple-card p-4 text-center overflow-hidden">
            <div class="text-2xl font-black text-[#1D1D1F]">{{ $counts['active'] }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Tugas Aktif</div>
        </div>
        <div class="apple-card p-4 text-center">
            <div class="text-2xl font-black text-[#B45309]">{{ $counts['today'] }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Hari Ini</div>
        </div>
        <div class="apple-card p-4 text-center">
            <div class="text-2xl font-black text-[#15803D]">{{ $counts['completed'] }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Selesai</div>
        </div>
        <div class="apple-card p-4 text-center">
            <div class="text-sm font-black text-[#1D1D1F]">{{ $porsiTugasPersen }}%</div>
            <div class="text-xs text-[#8E8E93] mt-1">Porsi Tugas</div>
        </div>
    </div>

    {{-- Earnings Widget --}}
    <div class="apple-card p-5">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <div class="text-xs font-semibold text-[#8E8E93] uppercase tracking-wide mb-1">Estimasi Penghasilan Kamu</div>
                <div class="text-3xl font-black text-[#1D1D1F]">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</div>
                <div class="text-xs text-[#8E8E93] mt-1">Dari {{ $counts['completed'] }} tugas selesai · Komisi {{ $komisiPersen }}% dari nilai order</div>
            </div>
            <div class="text-right">
                <div class="text-xs text-[#8E8E93]">Porsi dari total semua tugas</div>
                <div class="flex items-center gap-2 mt-1 justify-end">
                    <div class="w-24 h-2 bg-[#F5F5F7] rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-[#1D1D1F]" style="width: {{ min($porsiTugasPersen, 100) }}%"></div>
                    </div>
                    <span class="text-sm font-black text-[#1D1D1F]">{{ $porsiTugasPersen }}%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('teknisi.dashboard') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#AEAEB2]"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama pelanggan, layanan..." class="apple-input pl-9">
        </div>
        <select name="status" class="apple-input w-full sm:w-48" onchange="this.form.submit()">
            <option value="all" {{ request('status','all')==='all'?'selected':'' }}>Semua Status</option>
            <option value="ditugaskan" {{ request('status')==='ditugaskan'?'selected':'' }}>Ditugaskan</option>
            <option value="diterima" {{ request('status')==='diterima'?'selected':'' }}>Diterima</option>
            <option value="menuju_lokasi" {{ request('status')==='menuju_lokasi'?'selected':'' }}>Menuju Lokasi</option>
            <option value="sedang_dikerjakan" {{ request('status')==='sedang_dikerjakan'?'selected':'' }}>Dikerjakan</option>
            <option value="selesai" {{ request('status')==='selesai'?'selected':'' }}>Selesai</option>
        </select>
        @php $curTab = request('tab','active'); @endphp
        <div class="flex gap-1 bg-[#F5F5F7] p-1 rounded-2xl">
            <a href="{{ route('teknisi.dashboard', ['tab'=>'active']) }}" class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all {{ $curTab==='active'?'bg-white text-[#1D1D1F] shadow-sm':'text-[#8E8E93]' }}">Aktif ({{ $counts['active'] }})</a>
            <a href="{{ route('teknisi.dashboard', ['tab'=>'completed']) }}" class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all {{ $curTab==='completed'?'bg-white text-[#1D1D1F] shadow-sm':'text-[#8E8E93]' }}">Selesai ({{ $counts['completed'] }})</a>
        </div>
        <button type="submit" class="apple-btn apple-btn-dark"><i data-lucide="filter" class="w-4 h-4"></i></button>
    </form>

    {{-- Tasks --}}
    @if($tasks->count() > 0)
        <div class="space-y-3">
            @foreach($tasks as $t)
                @php $bk = $t->booking; @endphp
                <div class="apple-card p-5 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <span class="font-mono text-xs font-bold text-[#0071E3]">{{ $bk->kode_booking }}</span>
                            <h3 class="font-bold text-sm text-[#1D1D1F] mt-0.5">{{ $bk->nama_penerima }}</h3>
                            <p class="text-xs text-[#8E8E93]">{{ $bk->details->pluck('nama_layanan')->join(', ') }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            @if($t->status_tugas === 'selesai') <span class="badge badge-green">Selesai</span>
                            @elseif($t->status_tugas === 'sedang_dikerjakan') <span class="badge badge-blue">● Dikerjakan</span>
                            @elseif($t->status_tugas === 'menuju_lokasi') <span class="badge badge-indigo">Menuju Lokasi</span>
                            @elseif($t->status_tugas === 'diterima') <span class="badge badge-teal">Diterima</span>
                            @else <span class="badge badge-amber">Baru Ditugaskan</span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs mb-4">
                        <div class="flex items-center gap-1.5 text-[#8E8E93]">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                            <span class="text-[#3A3A3C]">{{ $bk->kota }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[#8E8E93]">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                            <span class="text-[#3A3A3C]">{{ \Carbon\Carbon::parse($bk->tanggal_booking)->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[#8E8E93]">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                            <span class="text-[#3A3A3C] font-semibold">{{ substr($bk->jam_booking, 0, 5) }} WIB</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-black/5">
                        <div>
                            <div class="font-black text-sm text-[#1D1D1F]">Rp {{ number_format($bk->total_harga,0,',','.') }}</div>
                            <div class="text-[11px] text-[#8E8E93] uppercase font-semibold">{{ $bk->pembayaran?->metode_pembayaran ?? 'tunai' }}</div>
                        </div>
                        <a href="{{ route('teknisi.task.show', $t->id) }}" class="apple-btn apple-btn-dark text-xs py-2 px-5">
                            Buka Tugas <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div>{{ $tasks->links() }}</div>
    @else
        <div class="apple-card p-16 text-center">
            <div class="w-16 h-16 rounded-full bg-[#F5F5F7] flex items-center justify-center mx-auto mb-4">
                <i data-lucide="check-check" class="w-8 h-8 text-[#15803D]"></i>
            </div>
            <h3 class="font-bold text-sm text-[#1D1D1F] mb-1">Tidak Ada Tugas</h3>
            <p class="text-xs text-[#8E8E93]">Semua pekerjaan pada filter ini telah tuntas.</p>
        </div>
    @endif
</div>
@endsection
