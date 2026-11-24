@extends('layouts.admin')

@section('title', 'Detail Pelanggan: ' . $customer->name . ' - FIXORA Admin')
@section('header_title', 'Profil & Riwayat Pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Top Action / Back Button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.pelanggan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#4778D8] transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Pelanggan</span>
        </a>
    </div>

    <!-- Customer Overview Glass Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Profile Summary Card -->
        <div class="glass-card rounded-3xl p-6 border border-white shadow-sm space-y-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-3xl bg-gradient-to-tr from-[#111B35] to-[#4778D8] text-white flex items-center justify-center font-black text-2xl shadow-md">
                    {{ substr($customer->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="font-extrabold text-lg text-[#111B35]">{{ $customer->name }}</h3>
                    <span class="text-xs text-slate-400 block font-mono">ID Customer: #CUS-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</span>
                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">
                        Akun Aktif
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-3 text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Email:</span>
                    <span class="font-semibold text-slate-800">{{ $customer->email }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Nomor Telepon:</span>
                    <span class="font-mono font-bold text-[#4778D8]">{{ $customer->phone ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Bergabung Pada:</span>
                    <span class="text-slate-600 font-medium">{{ $customer->created_at->format('d F Y, H:i') }} WIB</span>
                </div>
            </div>

            <!-- Total Spending Highlight -->
            <div class="p-4 rounded-2xl bg-gradient-to-br from-[#111B35] to-[#1A2E5A] text-white">
                <span class="text-[10px] uppercase tracking-wider text-slate-300 block font-bold">Total Nilai Transaksi Lunas:</span>
                <span class="text-2xl font-black text-[#20B8A6] block mt-1">
                    Rp {{ number_format($totalSpent, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-slate-400 block mt-1">Dari {{ $customer->bookings->count() }} kali pemesanan</span>
            </div>
        </div>

        <!-- Right 2 cols: Saved Addresses & Stats -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Address Book Card -->
            <div class="glass-card rounded-3xl p-6 border border-white shadow-sm">
                <h4 class="font-bold text-sm text-[#111B35] flex items-center gap-2 mb-4">
                    <i data-lucide="map-pin" class="w-4 h-4 text-rose-500"></i>
                    Buku Alamat Tersimpan ({{ $customer->addresses->count() }})
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($customer->addresses as $addr)
                        <div class="p-4 rounded-2xl bg-white/70 border border-slate-200/80 text-xs space-y-1 relative">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#111B35]">{{ $addr->label ?? 'Alamat Rumah' }}</span>
                                @if($addr->is_default)
                                    <span class="px-2 py-0.5 rounded-full bg-blue-50 text-[#4778D8] text-[9px] font-bold">Utama</span>
                                @endif
                            </div>
                            <p class="font-semibold text-slate-700">{{ $addr->recipient_name }} ({{ $addr->phone }})</p>
                            <p class="text-slate-500 leading-relaxed">{{ $addr->address }}, {{ $addr->city }}, {{ $addr->province }} {{ $addr->postal_code }}</p>
                        </div>
                    @empty
                        <div class="col-span-2 py-4 text-center text-slate-400 text-xs italic">
                            Pelanggan belum menambahkan alamat di buku alamat.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Bookings Table -->
            <div class="glass-card rounded-3xl p-6 border border-white shadow-sm">
                <h4 class="font-bold text-sm text-[#111B35] flex items-center gap-2 mb-4">
                    <i data-lucide="calendar" class="w-4 h-4 text-[#4778D8]"></i>
                    Riwayat Pemesanan ({{ $customer->bookings->count() }})
                </h4>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 uppercase font-bold text-[10px]">
                                <th class="py-2.5 px-3">Kode Booking</th>
                                <th class="py-2.5 px-3">Tanggal</th>
                                <th class="py-2.5 px-3">Layanan</th>
                                <th class="py-2.5 px-3">Teknisi</th>
                                <th class="py-2.5 px-3 text-right">Total</th>
                                <th class="py-2.5 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($customer->bookings as $b)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-3 px-3 font-mono font-bold text-[#4778D8]">
                                        <a href="{{ route('admin.booking.show', $b->id) }}" class="hover:underline">
                                            {{ $b->kode_booking }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-3 text-slate-500">
                                        {{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d/m/Y') }}
                                    </td>
                                    <td class="py-3 px-3 text-slate-700 max-w-[180px] truncate" title="{{ $b->details->pluck('nama_layanan')->join(', ') }}">
                                        {{ $b->details->pluck('nama_layanan')->join(', ') }}
                                    </td>
                                    <td class="py-3 px-3 text-slate-600">
                                        {{ $b->penugasan?->petugas?->user?->name ?? '-' }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-black text-[#111B35] font-mono">
                                        Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold 
                                            {{ $b->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 
                                               ($b->status === 'in_progress' ? 'bg-blue-50 text-blue-700' : 
                                               ($b->status === 'assigned' ? 'bg-teal-50 text-teal-700' : 'bg-slate-100 text-slate-600')) }}">
                                            {{ ucfirst(str_replace('_', ' ', $b->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-slate-400 italic">
                                        Belum ada riwayat pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
