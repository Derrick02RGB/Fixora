@extends('layouts.admin')

@section('title', 'Dashboard Administrator - FIXORA')
@section('header_title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#8E8E93] uppercase tracking-wide">Total Pesanan</span>
                <div class="w-8 h-8 rounded-xl bg-[#F5F5F7] flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-4 h-4 text-[#3A3A3C]"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-[#1D1D1F]">{{ number_format($totalBookings) }}</div>
            <div class="mt-1 text-xs text-[#8E8E93]">Semua waktu</div>
        </div>
        <div class="stat-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#8E8E93] uppercase tracking-wide">Menunggu</span>
                <div class="w-8 h-8 rounded-xl bg-[#FFFBEB] flex items-center justify-center">
                    <i data-lucide="clock" class="w-4 h-4 text-[#B45309]"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-[#B45309]">{{ number_format($pendingBookings) }}</div>
            <div class="mt-1 text-xs text-[#8E8E93]">Butuh tindakan</div>
        </div>
        <div class="stat-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#8E8E93] uppercase tracking-wide">Selesai</span>
                <div class="w-8 h-8 rounded-xl bg-[#ECFDF5] flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-4 h-4 text-[#15803D]"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-[#15803D]">{{ number_format($completedBookings) }}</div>
            <div class="mt-1 text-xs text-[#8E8E93]">Terlayani</div>
        </div>
        <div class="stat-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-[#8E8E93] uppercase tracking-wide">Pendapatan</span>
                <div class="w-8 h-8 rounded-xl bg-[#EFF6FF] flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-4 h-4 text-[#1D4ED8]"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#1D1D1F]">Rp {{ number_format($totalRevenue/1000000, 1) }}jt</div>
            <div class="mt-1 text-xs text-[#8E8E93]">Total lunas</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Recent Orders --}}
        <div class="lg:col-span-2 apple-card">
            <div class="p-5 border-b border-black/5 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-sm text-[#1D1D1F]">Pesanan Terbaru</h2>
                    <p class="text-xs text-[#8E8E93] mt-0.5">6 pesanan terakhir masuk</p>
                </div>
                <a href="{{ route('admin.booking.index') }}" class="text-xs font-semibold text-[#0071E3] hover:underline">Lihat semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full apple-table">
                    <thead>
                        <tr>
                            <th class="text-left">Kode</th>
                            <th class="text-left">Pelanggan</th>
                            <th class="text-left">Layanan</th>
                            <th class="text-left">Status</th>
                            <th class="text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $b)
                        <tr>
                            <td>
                                <a href="{{ route('admin.booking.show', $b->id) }}" class="font-mono font-bold text-[#0071E3] text-xs hover:underline">{{ $b->kode_booking }}</a>
                            </td>
                            <td>
                                <div class="font-medium text-[#1D1D1F] text-xs">{{ $b->nama_penerima }}</div>
                                <div class="text-[#8E8E93] text-[11px]">{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M') }}</div>
                            </td>
                            <td class="max-w-[160px]">
                                <span class="text-xs text-[#3A3A3C] truncate block">{{ $b->details->pluck('nama_layanan')->join(', ') }}</span>
                            </td>
                            <td>
                                @php
                                    $statusMap = ['completed'=>['g','Selesai'],'pending'=>['a','Pending'],'in_progress'=>['b','Proses'],'assigned'=>['t','Ditugaskan'],'cancelled'=>['r','Batal'],'rejected'=>['r','Ditolak'],'confirmed'=>['b','Konfirmasi'],'waiting_quote_approval'=>['p','Estimasi']];
                                    $s = $statusMap[$b->status] ?? ['g','Lainnya'];
                                    $cl = ['g'=>'badge-green','a'=>'badge-amber','b'=>'badge-blue','t'=>'badge-teal','r'=>'badge-red','p'=>'badge-purple'][$s[0]];
                                @endphp
                                <span class="badge {{ $cl }}">{{ $s[1] }}</span>
                            </td>
                            <td class="text-right font-semibold text-xs text-[#1D1D1F]">Rp {{ number_format($b->total_harga,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Team Workload --}}
        <div class="apple-card">
            <div class="p-5 border-b border-black/5">
                <h2 class="font-semibold text-sm text-[#1D1D1F]">Porsi Tugas Teknisi</h2>
                <p class="text-xs text-[#8E8E93] mt-0.5">Distribusi penugasan tim</p>
            </div>
            <div class="p-5 space-y-4">
                @forelse($availableTeknisi as $t)
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-[#1D1D1F] text-white text-[10px] font-bold flex items-center justify-center flex-shrink-0">
                                {{ substr($t->user?->name ?? 'T', 0, 1) }}
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-[#1D1D1F] leading-none">{{ $t->user?->name ?? 'Teknisi' }}</div>
                                <div class="text-[10px] text-[#8E8E93] mt-0.5">{{ $t->total_tugas }} tugas · {{ $t->porsi_tugas_persen }}%</div>
                            </div>
                        </div>
                        @if($t->status_ketersediaan === 'tersedia')
                            <span class="text-[10px] font-bold text-[#15803D]">●  Aktif</span>
                        @elseif($t->status_ketersediaan === 'sibuk')
                            <span class="text-[10px] font-bold text-[#B45309]">● Sibuk</span>
                        @else
                            <span class="text-[10px] font-bold text-[#8E8E93]">● Offline</span>
                        @endif
                    </div>
                    <div class="h-1.5 bg-[#F5F5F7] rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-[#1D1D1F] transition-all" style="width: {{ min($t->porsi_tugas_persen, 100) }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-xs text-[#8E8E93] text-center py-6">Belum ada teknisi terdaftar.</p>
                @endforelse
            </div>
            <div class="p-5 pt-0">
                <a href="{{ route('admin.teknisi.index') }}" class="apple-btn apple-btn-secondary w-full justify-center text-xs py-2">
                    Kelola Teknisi
                </a>
            </div>
        </div>
    </div>

    {{-- Quick Stats Bottom --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="stat-card flex items-center gap-4">
            <div class="w-10 h-10 rounded-2xl bg-[#F5F5F7] flex items-center justify-center flex-shrink-0">
                <i data-lucide="users" class="w-5 h-5 text-[#3A3A3C]"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#1D1D1F]">{{ $totalCustomers }}</div>
                <div class="text-xs text-[#8E8E93]">Pelanggan</div>
            </div>
        </div>
        <div class="stat-card flex items-center gap-4">
            <div class="w-10 h-10 rounded-2xl bg-[#F5F5F7] flex items-center justify-center flex-shrink-0">
                <i data-lucide="wrench" class="w-5 h-5 text-[#3A3A3C]"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#1D1D1F]">{{ $totalLayanan }}</div>
                <div class="text-xs text-[#8E8E93]">Layanan Aktif</div>
            </div>
        </div>
        <div class="stat-card flex items-center gap-4">
            <div class="w-10 h-10 rounded-2xl bg-[#F5F5F7] flex items-center justify-center flex-shrink-0">
                <i data-lucide="user-cog" class="w-5 h-5 text-[#3A3A3C]"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#1D1D1F]">{{ $totalTeknisi }}</div>
                <div class="text-xs text-[#8E8E93]">Tim Teknisi</div>
            </div>
        </div>
    </div>

</div>
@endsection
