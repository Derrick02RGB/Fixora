@extends('layouts.teknisi')

@section('title', 'Lembar Kerja '.$penugasan->booking->kode_booking.' - FIXORA')

@section('content')
@php
    $bk = $penugasan->booking;
    $stStatus = $penugasan->status_tugas;
    $stepOrder = ['ditugaskan'=>0,'diterima'=>1,'menuju_lokasi'=>2,'sedang_dikerjakan'=>3,'selesai'=>4];
    $curStep = $stepOrder[$stStatus] ?? 0;
    $isDone = $stStatus === 'selesai' || $stStatus === 'dibatalkan';
@endphp

<div class="space-y-5">

    <div>
        <a href="{{ route('teknisi.dashboard') }}" class="text-xs font-semibold text-[#8E8E93] hover:text-[#1D1D1F] flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke daftar tugas
        </a>
    </div>

    {{-- Header --}}
    <div class="apple-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="font-mono text-xs font-bold text-[#0071E3]">{{ $bk->kode_booking }}</span>
            <h1 class="text-xl font-black text-[#1D1D1F] mt-0.5">Lembar Kerja Lapangan</h1>
            <p class="text-xs text-[#8E8E93] mt-0.5">Ditugaskan: {{ $penugasan->tanggal_penugasan?->format('d M Y, H:i') }} WIB</p>
        </div>
        @if($isDone)
            <span class="badge badge-green text-sm px-5 py-2">✓ Pekerjaan Selesai</span>
        @elseif($stStatus === 'sedang_dikerjakan')
            <span class="badge badge-blue text-sm px-5 py-2">● Sedang Dikerjakan</span>
        @elseif($stStatus === 'menuju_lokasi')
            <span class="badge" style="background:#EEF2FF;color:#4338CA;font-size:12px;padding:6px 16px;">● Menuju Lokasi</span>
        @elseif($stStatus === 'diterima')
            <span class="badge badge-teal text-sm px-5 py-2">● Tugas Diterima</span>
        @else
            <span class="badge badge-amber text-sm px-5 py-2">● Baru Ditugaskan</span>
        @endif
    </div>

    {{-- Progress Stepper --}}
    <div class="apple-card p-5">
        <h2 class="font-semibold text-sm text-[#1D1D1F] mb-4">Progress Pekerjaan</h2>
        <div class="flex items-center">
            @php
                $steps = [
                    ['key'=>'ditugaskan','label'=>'Ditugaskan'],
                    ['key'=>'diterima','label'=>'Diterima'],
                    ['key'=>'menuju_lokasi','label'=>'Menuju Lokasi'],
                    ['key'=>'sedang_dikerjakan','label'=>'Dikerjakan'],
                    ['key'=>'selesai','label'=>'Selesai'],
                ];
            @endphp
            @foreach($steps as $i => $step)
                @php $stepIdx = $stepOrder[$step['key']]; $isCompleted = $curStep > $stepIdx; $isActive = $curStep === $stepIdx; @endphp
                <div class="flex items-center {{ $i < count($steps)-1 ? 'flex-1' : '' }}">
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 transition-all
                            {{ $isCompleted ? 'bg-[#1D1D1F] border-[#1D1D1F] text-white' : ($isActive ? 'bg-[#0071E3] border-[#0071E3] text-white' : 'bg-white border-[#D1D1D6] text-[#8E8E93]') }}">
                            @if($isCompleted)
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            @else
                                {{ $stepIdx + 1 }}
                            @endif
                        </div>
                        <span class="text-[9px] font-semibold mt-1 text-center leading-tight w-14
                            {{ $isCompleted || $isActive ? 'text-[#1D1D1F]' : 'text-[#AEAEB2]' }}">
                            {{ $step['label'] }}
                        </span>
                    </div>
                    @if($i < count($steps)-1)
                    <div class="flex-1 h-0.5 mx-1 {{ $curStep > $stepIdx ? 'bg-[#1D1D1F]' : 'bg-[#D1D1D6]' }} mb-4"></div>
                    @endif
                </div>
            @endforeach
        </div>
        @if(!$isDone)
        <p class="text-xs text-[#8E8E93] mt-3 text-center">
            <i data-lucide="lock" class="w-3 h-3 inline mr-1"></i>
            Progress tidak dapat dibalik ke tahap sebelumnya
        </p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Left: Booking Info --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Customer Info --}}
            <div class="apple-card p-5">
                <h3 class="font-semibold text-sm text-[#1D1D1F] mb-4">Informasi Pelanggan & Lokasi</h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#1D1D1F] text-white font-bold flex items-center justify-center flex-shrink-0">
                            {{ substr($bk->nama_penerima, 0, 1) }}
                        </div>
                        <div>
                            <div class="font-semibold text-sm text-[#1D1D1F]">{{ $bk->nama_penerima }}</div>
                            <div class="text-xs text-[#8E8E93]">{{ $bk->telepon }}</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-black/5 space-y-2 text-xs">
                        <div class="flex items-start gap-2 text-[#3A3A3C]">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#8E8E93] flex-shrink-0 mt-0.5"></i>
                            <span>{{ $bk->alamat }}, {{ $bk->kecamatan }}, {{ $bk->kota }} {{ $bk->kode_pos }}</span>
                        </div>
                        @if($bk->catatan)
                        <div class="flex items-start gap-2 text-[#3A3A3C]">
                            <i data-lucide="file-text" class="w-4 h-4 text-[#8E8E93] flex-shrink-0 mt-0.5"></i>
                            <span>{{ $bk->catatan }}</span>
                        </div>
                        @endif
                        <div class="flex items-center gap-2 text-[#3A3A3C]">
                            <i data-lucide="calendar" class="w-4 h-4 text-[#8E8E93] flex-shrink-0"></i>
                            <span>{{ \Carbon\Carbon::parse($bk->tanggal_booking)->translatedFormat('l, d F Y') }} pukul {{ substr($bk->jam_booking,0,5) }} WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Services --}}
            <div class="apple-card p-5">
                <h3 class="font-semibold text-sm text-[#1D1D1F] mb-4">Daftar Layanan</h3>
                <div class="space-y-2">
                    @foreach($bk->details as $det)
                    <div class="flex justify-between items-center py-2.5 border-b border-black/5 last:border-0">
                        <div>
                            <div class="font-medium text-xs text-[#1D1D1F]">{{ $det->nama_layanan }}</div>
                            @if($det->catatan)
                                <div class="text-[11px] text-[#8E8E93]">{{ $det->catatan }}</div>
                            @endif
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-xs text-[#1D1D1F]">Rp {{ number_format($det->subtotal,0,',','.') }}</div>
                            @if($det->tipe_harga === 'estimasi')<div class="text-[10px] text-[#8E8E93]">estimasi</div>@endif
                        </div>
                    </div>
                    @endforeach
                    <div class="flex justify-between items-center pt-2">
                        <span class="font-bold text-sm text-[#1D1D1F]">Total</span>
                        <span class="font-black text-sm text-[#1D1D1F]">Rp {{ number_format($bk->total_harga,0,',','.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Status Log --}}
            @if($bk->statusLogs && $bk->statusLogs->count() > 0)
            <div class="apple-card p-5">
                <h3 class="font-semibold text-sm text-[#1D1D1F] mb-4">Riwayat Progress</h3>
                <div class="space-y-3">
                    @foreach($bk->statusLogs->sortByDesc('created_at') as $log)
                    <div class="flex gap-3 text-xs">
                        <div class="w-1 bg-[#D1D1D6] rounded-full flex-shrink-0 self-stretch"></div>
                        <div>
                            <div class="font-semibold text-[#1D1D1F]">{{ $log->keterangan ?? $log->status_terbaru }}</div>
                            <div class="text-[#8E8E93] mt-0.5">{{ $log->created_at?->format('d M Y, H:i') }} · {{ $log->user?->name }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Right: Update Status --}}
        <div class="space-y-4">
            {{-- Payment Info --}}
            <div class="apple-card p-5">
                <h3 class="font-semibold text-sm text-[#1D1D1F] mb-3">Pembayaran</h3>
                <div class="text-2xl font-black text-[#1D1D1F] mb-1">Rp {{ number_format($bk->total_harga,0,',','.') }}</div>
                <div class="text-xs text-[#8E8E93] uppercase font-semibold mb-3">{{ $bk->pembayaran?->metode_pembayaran ?? 'Tunai' }}</div>
                @if($bk->pembayaran)
                    @if($bk->pembayaran->status_pembayaran === 'lunas')
                        <span class="badge badge-green w-full justify-center py-2">✓ Lunas</span>
                    @else
                        <span class="badge badge-amber w-full justify-center py-2">Belum Lunas</span>
                    @endif
                @else
                    <span class="badge badge-amber w-full justify-center py-2">Belum Ada Data</span>
                @endif
            </div>

            {{-- Update Status Form --}}
            @if(!$isDone)
            <div class="apple-card p-5">
                <h3 class="font-semibold text-sm text-[#1D1D1F] mb-4">Perbarui Progress</h3>
                <form method="POST" action="{{ route('teknisi.task.update_status', $penugasan->id) }}" class="space-y-3">
                    @csrf

                    <div class="space-y-2">
                        @php
                            $nextSteps = [
                                'ditugaskan' => [['value'=>'diterima','label'=>'✓ Terima Tugas']],
                                'diterima' => [['value'=>'menuju_lokasi','label'=>'🚗 Menuju Lokasi']],
                                'menuju_lokasi' => [['value'=>'sedang_dikerjakan','label'=>'🔧 Mulai Kerjakan']],
                                'sedang_dikerjakan' => [['value'=>'selesai','label'=>'✓ Selesai Dikerjakan']],
                            ];
                            $available = $nextSteps[$stStatus] ?? [];
                        @endphp

                        @foreach($available as $ns)
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-black/8 hover:border-[#0071E3] cursor-pointer transition-all group has-[:checked]:border-[#0071E3] has-[:checked]:bg-[#EFF6FF]">
                            <input type="radio" name="status_tugas" value="{{ $ns['value'] }}" class="w-4 h-4 accent-[#0071E3]" checked>
                            <span class="text-sm font-semibold text-[#1D1D1F]">{{ $ns['label'] }}</span>
                        </label>
                        @endforeach

                        @if(empty($available))
                            <div class="text-xs text-center text-[#8E8E93] py-2">Status sudah final</div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Catatan Teknisi (opsional)</label>
                        <textarea name="catatan_petugas" rows="3" class="apple-input resize-none" placeholder="Tambahkan catatan pengerjaan, kendala, dll...">{{ $penugasan->catatan_petugas }}</textarea>
                    </div>

                    @if(!empty($available))
                    <button type="submit" class="apple-btn apple-btn-dark w-full justify-center py-3"
                        onclick="return confirm('Yakin memperbarui progress? Tindakan ini tidak dapat dibatalkan.')">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        Perbarui Progress
                    </button>
                    @endif
                </form>
            </div>
            @else
            <div class="apple-card p-5 text-center">
                <div class="w-12 h-12 rounded-full bg-[#ECFDF5] flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="check-circle" class="w-6 h-6 text-[#15803D]"></i>
                </div>
                <div class="font-semibold text-sm text-[#1D1D1F] mb-1">Pekerjaan Selesai</div>
                <div class="text-xs text-[#8E8E93]">Progress tidak dapat diubah lagi.</div>
                @if($penugasan->waktu_selesai)
                <div class="text-xs text-[#8E8E93] mt-1">{{ \Carbon\Carbon::parse($penugasan->waktu_selesai)->format('d M Y, H:i') }} WIB</div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
