@extends('layouts.main')

@section('title', 'Riwayat Pesanan - FIXORA')

@section('content')
<div class="py-10 bg-[#F3F6FC]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#4778D8]">Aktivitas Layanan</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#111B35] tracking-tight mt-1">
                    Daftar Pesanan Saya
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">Pantau status pelaksanaan servis dan riwayat pemesanan Anda.</p>
            </div>
            <a href="{{ route('customer.booking.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shadow-md transition-all shrink-0">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Pesan Layanan Baru</span>
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="flex items-center gap-2 p-1.5 rounded-2xl bg-white border border-slate-200/80 mb-8 max-w-md shadow-sm">
            <a href="{{ route('customer.booking.index', ['tab' => 'all']) }}" class="flex-1 py-2 text-center rounded-xl text-xs font-bold transition-all {{ $tab === 'all' ? 'bg-[#111B35] text-white shadow-sm' : 'text-slate-500 hover:text-[#111B35]' }}">
                Semua
            </a>
            <a href="{{ route('customer.booking.index', ['tab' => 'active']) }}" class="flex-1 py-2 text-center rounded-xl text-xs font-bold transition-all {{ $tab === 'active' ? 'bg-[#111B35] text-white shadow-sm' : 'text-slate-500 hover:text-[#111B35]' }}">
                Aktif
            </a>
            <a href="{{ route('customer.booking.index', ['tab' => 'completed']) }}" class="flex-1 py-2 text-center rounded-xl text-xs font-bold transition-all {{ $tab === 'completed' ? 'bg-[#111B35] text-white shadow-sm' : 'text-slate-500 hover:text-[#111B35]' }}">
                Selesai
            </a>
            <a href="{{ route('customer.booking.index', ['tab' => 'cancelled']) }}" class="flex-1 py-2 text-center rounded-xl text-xs font-bold transition-all {{ $tab === 'cancelled' ? 'bg-[#111B35] text-white shadow-sm' : 'text-slate-500 hover:text-[#111B35]' }}">
                Dibatalkan
            </a>
        </div>

        <!-- Bookings List -->
        @if($bookings->count() > 0)
            <div class="space-y-4">
                @foreach($bookings as $b)
                    <div class="glass-card rounded-3xl p-6 border border-white hover:border-[#4778D8]/20 transition-all shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-[#4778D8] flex items-center justify-center font-bold">
                                    <i data-lucide="wrench" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <span class="font-mono text-sm font-bold text-[#111B35]">{{ $b->kode_booking }}</span>
                                    <span class="block text-[11px] text-slate-400">Dipesan pada {{ $b->created_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div>
                                @if($b->status === 'completed')
                                    <span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Selesai
                                    </span>
                                @elseif($b->status === 'in_progress')
                                    <span class="badge-status bg-blue-50 text-blue-700 border border-blue-200 animate-pulse">
                                        <i data-lucide="loader-2" class="w-3.5 h-3.5 animate-spin"></i> Dalam Pengerjaan
                                    </span>
                                @elseif($b->status === 'assigned')
                                    <span class="badge-status bg-teal-50 text-teal-700 border border-teal-200">
                                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i> Teknisi Ditugaskan
                                    </span>
                                @elseif($b->status === 'waiting_quote_approval')
                                    <span class="badge-status bg-purple-50 text-purple-700 border border-purple-200 animate-pulse">
                                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> Menunggu Persetujuan Harga
                                    </span>
                                @elseif($b->status === 'confirmed')
                                    <span class="badge-status bg-blue-50 text-blue-700 border border-blue-200">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i> Dikonfirmasi (Siap Jadwal)
                                    </span>
                                @elseif($b->status === 'pending')
                                    <span class="badge-status bg-amber-50 text-amber-700 border border-amber-200">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i> Menunggu Konfirmasi Admin
                                    </span>
                                @elseif(in_array($b->status, ['rejected', 'cancelled']))
                                    <span class="badge-status bg-rose-50 text-rose-700 border border-rose-200">
                                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> Dibatalkan
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Service Details & Schedule Info -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                            <div class="md:col-span-7 space-y-2">
                                <div class="text-xs font-semibold text-slate-700">Layanan yang dipesan:</div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($b->details as $d)
                                        <span class="px-3 py-1 rounded-xl bg-[#F3F6FC] text-slate-700 text-xs font-medium border border-slate-200/60">
                                            {{ $d->nama_layanan }} (x{{ $d->jumlah }})
                                        </span>
                                    @endforeach
                                </div>
                                <div class="text-[11px] text-slate-400 pt-1 flex items-center gap-1.5">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                    <span>{{ $b->alamat }}, {{ $b->kota }}</span>
                                </div>
                            </div>

                            <div class="md:col-span-3 text-left md:text-right border-t md:border-t-0 pt-3 md:pt-0">
                                <span class="text-[11px] text-slate-400 block">Jadwal Kedatangan:</span>
                                <span class="text-xs font-bold text-slate-800">
                                    {{ \Carbon\Carbon::parse($b->tanggal_booking)->translatedFormat('l, d M Y') }}
                                </span>
                                <span class="block text-xs text-slate-500">{{ substr($b->jam_booking, 0, 5) }} WIB</span>
                                <div class="mt-2 text-base font-black text-[#111B35]">
                                    Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="md:col-span-2 text-right">
                                <a href="{{ route('customer.booking.show', $b->id) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#111B35] hover:bg-[#4778D8] text-white font-bold text-xs transition-colors">
                                    <span>Lihat Detail</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="pt-6">
                    {{ $bookings->links() }}
                </div>
            </div>
        @else
            <div class="glass-card rounded-3xl p-12 text-center max-w-md mx-auto border border-white">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="calendar-x" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-[#111B35] mb-1">Tidak Ada Pesanan</h3>
                <p class="text-xs text-slate-500 mb-6">Belum ada data pesanan pada filter tab ini.</p>
                <a href="{{ route('customer.booking.create') }}" class="px-5 py-2.5 rounded-xl bg-[#4778D8] text-white text-xs font-bold inline-block">
                    Pesan Layanan Sekarang
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
