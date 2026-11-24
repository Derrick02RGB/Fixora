@extends('layouts.teknisi')

@section('title', 'Dashboard Teknisi - FIXORA')

@section('content')
<div class="space-y-6">
    
    <!-- Profile & Availability Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#111B35] to-[#4778D8] text-white flex items-center justify-center font-bold text-xl shadow-md">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div>
                <span class="text-xs font-bold text-[#20B8A6] uppercase tracking-wider">Mitra Teknisi Lapangan</span>
                <h1 class="text-xl sm:text-2xl font-black text-[#111B35]">{{ auth()->user()->name }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">{{ $petugas->keahlian }}</p>
            </div>
        </div>

        <!-- Availability Toggle Form -->
        <form action="{{ route('teknisi.availability.update') }}" method="POST" class="bg-[#F3F6FC] p-2 rounded-2xl border border-slate-200/60 flex items-center gap-2">
            @csrf
            <button type="submit" name="status_ketersediaan" value="tersedia"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $petugas->status_ketersediaan === 'tersedia' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                🟢 Siap Tugas
            </button>
            <button type="submit" name="status_ketersediaan" value="sibuk"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $petugas->status_ketersediaan === 'sibuk' ? 'bg-amber-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                🟡 Sedang Sibuk
            </button>
        </form>
    </div>

    <!-- Quick Stats for Technician -->
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm text-center">
            <span class="text-[11px] font-bold text-slate-400 uppercase block mb-1">Tugas Aktif</span>
            <div class="text-2xl font-black text-[#4778D8]">{{ $counts['active'] }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm text-center">
            <span class="text-[11px] font-bold text-slate-400 uppercase block mb-1">Jadwal Hari Ini</span>
            <div class="text-2xl font-black text-amber-600">{{ $counts['today'] }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm text-center">
            <span class="text-[11px] font-bold text-slate-400 uppercase block mb-1">Tugas Selesai</span>
            <div class="text-2xl font-black text-emerald-600">{{ $counts['completed'] }}</div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2 p-1.5 rounded-2xl bg-white border border-slate-200/80 max-w-xs shadow-sm">
        <a href="{{ route('teknisi.dashboard', ['tab' => 'active']) }}" class="flex-1 py-2 text-center rounded-xl text-xs font-bold transition-all {{ $tab === 'active' ? 'bg-[#111B35] text-white shadow-sm' : 'text-slate-500 hover:text-[#111B35]' }}">
            Tugas Berjalan ({{ $counts['active'] }})
        </a>
        <a href="{{ route('teknisi.dashboard', ['tab' => 'completed']) }}" class="flex-1 py-2 text-center rounded-xl text-xs font-bold transition-all {{ $tab === 'completed' ? 'bg-[#111B35] text-white shadow-sm' : 'text-slate-500 hover:text-[#111B35]' }}">
            Selesai ({{ $counts['completed'] }})
        </a>
    </div>

    <!-- Task Cards List -->
    @if($tasks->count() > 0)
        <div class="space-y-4">
            @foreach($tasks as $t)
                @php $bk = $t->booking; @endphp
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:border-[#4778D8]/30 transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3 mb-4">
                        <div>
                            <span class="font-mono text-xs font-bold text-[#4778D8]">{{ $bk->kode_booking }}</span>
                            <h3 class="font-bold text-base text-[#111B35] mt-0.5">{{ $bk->nama_penerima }}</h3>
                        </div>

                        <!-- Progress Status Badge -->
                        <div>
                            @if($t->status_tugas === 'selesai')
                                <span class="badge-status bg-emerald-50 text-emerald-700">Tugas Selesai</span>
                            @elseif($t->status_tugas === 'sedang_dikerjakan')
                                <span class="badge-status bg-blue-50 text-blue-700 animate-pulse">Sedang Dikerjakan</span>
                            @elseif($t->status_tugas === 'menuju_lokasi')
                                <span class="badge-status bg-indigo-50 text-indigo-700">Menuju Lokasi</span>
                            @elseif($t->status_tugas === 'diterima')
                                <span class="badge-status bg-teal-50 text-teal-700">Tugas Diterima</span>
                            @else
                                <span class="badge-status bg-amber-50 text-amber-700">Baru Ditugaskan</span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                        <div class="sm:col-span-8 space-y-2 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Layanan:</span>
                                <span class="font-semibold text-slate-800">{{ $bk->details->pluck('nama_layanan')->join(', ') }}</span>
                            </div>

                            <div class="flex items-start gap-1.5 text-slate-600">
                                <i data-lucide="map-pin" class="w-4 h-4 text-slate-400 shrink-0 mt-0.5"></i>
                                <span>{{ $bk->alamat }}, {{ $bk->kota }}</span>
                            </div>

                            <div class="flex items-center gap-4 text-slate-500 pt-1">
                                <span class="flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#4778D8]"></i>
                                    {{ \Carbon\Carbon::parse($bk->tanggal_booking)->translatedFormat('d M Y') }}
                                </span>
                                <span class="flex items-center gap-1 font-semibold text-slate-700">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-[#20B8A6]"></i>
                                    {{ substr($bk->jam_booking, 0, 5) }} WIB
                                </span>
                            </div>
                        </div>

                        <div class="sm:col-span-4 text-left sm:text-right pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                            <span class="text-[10px] text-slate-400 block">Total Biaya & Metode:</span>
                            <span class="text-base font-black text-[#111B35] block">Rp {{ number_format($bk->total_harga, 0, ',', '.') }}</span>
                            <span class="text-[11px] font-semibold text-slate-500 uppercase block mb-3">
                                {{ $bk->pembayaran?->metode_pembayaran === 'tunai' ? '💵 Bayar Tunai di Tempat' : '💳 Transfer Bank' }}
                            </span>

                            <a href="{{ route('teknisi.task.show', $t->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#111B35] hover:bg-[#4778D8] text-white font-bold text-xs shadow-md transition-colors w-full sm:w-auto justify-center">
                                <span>Buka Lembar Kerja</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="pt-4">
                {{ $tasks->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl p-12 text-center max-w-md mx-auto border border-slate-200/80 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="check-check" class="w-8 h-8 text-emerald-600"></i>
            </div>
            <h3 class="text-base font-bold text-[#111B35] mb-1">Tidak Ada Tugas Tertunda</h3>
            <p class="text-xs text-slate-500">Semua pekerjaan pada filter ini telah tuntas diselesaikan.</p>
        </div>
    @endif

</div>
@endsection
