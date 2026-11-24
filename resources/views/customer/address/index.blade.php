@extends('layouts.main')

@section('title', 'Buku Alamat - FIXORA')

@section('content')
<div class="py-10 bg-[#F3F6FC]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#4778D8]">Alamat Tersimpan</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#111B35] tracking-tight mt-1">
                    Kelola Buku Alamat
                </h1>
                <p class="text-xs sm:text-sm text-slate-500">Simpan alamat rumah, apartemen, atau kantor untuk kemudahan booking berikutnya.</p>
            </div>
            <button type="button" onclick="document.getElementById('modalAddAddress').classList.remove('hidden')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shadow-md transition-all shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Alamat Baru</span>
            </button>
        </div>

        @if($addresses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($addresses as $addr)
                    <div class="glass-card rounded-3xl p-6 border border-white flex flex-col justify-between shadow-sm relative">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <h3 class="font-bold text-base text-[#111B35]">{{ $addr->label }}</h3>
                                    @if($addr->is_default)
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-[#4778D8] text-[10px] font-bold">Utama</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('customer.address.destroy', $addr->id) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition-colors" title="Hapus Alamat">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="space-y-1 text-xs text-slate-600 mb-4">
                                <div class="font-bold text-slate-800">{{ $addr->recipient_name }}</div>
                                <div class="text-slate-500 font-mono">{{ $addr->phone }}</div>
                                <p class="text-slate-700 leading-relaxed pt-1">
                                    {{ $addr->address }}, {{ $addr->city }}, {{ $addr->province }} {{ $addr->postal_code }}
                                </p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            @if(!$addr->is_default)
                                <form action="{{ route('customer.address.update', $addr->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="label" value="{{ $addr->label }}">
                                    <input type="hidden" name="recipient_name" value="{{ $addr->recipient_name }}">
                                    <input type="hidden" name="phone" value="{{ $addr->phone }}">
                                    <input type="hidden" name="address" value="{{ $addr->address }}">
                                    <input type="hidden" name="city" value="{{ $addr->city }}">
                                    <input type="hidden" name="province" value="{{ $addr->province }}">
                                    <input type="hidden" name="postal_code" value="{{ $addr->postal_code }}">
                                    <input type="hidden" name="is_default" value="1">
                                    <button type="submit" class="text-xs font-semibold text-[#4778D8] hover:underline">
                                        Jadikan Alamat Utama
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] text-emerald-600 font-semibold flex items-center gap-1">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i> Alamat Default
                                </span>
                            @endif

                            <a href="{{ route('customer.booking.create') }}" class="font-bold text-[#111B35] hover:text-[#4778D8]">
                                Gunakan Booking &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="glass-card rounded-3xl p-12 text-center max-w-md mx-auto border border-white">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="map-pin-off" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-[#111B35] mb-1">Buku Alamat Masih Kosong</h3>
                <p class="text-xs text-slate-500 mb-6">Tambahkan alamat pertama Anda agar proses pemesanan teknisi lebih cepat.</p>
                <button type="button" onclick="document.getElementById('modalAddAddress').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-[#4778D8] text-white text-xs font-bold inline-block">
                    Tambah Alamat Sekarang
                </button>
            </div>
        @endif

    </div>
</div>

<!-- Modal Tambah Alamat -->
<div id="modalAddAddress" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h3 class="font-bold text-lg text-[#111B35]">Tambah Alamat Baru</h3>
            <button type="button" onclick="document.getElementById('modalAddAddress').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('customer.address.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Alamat (Misal: Rumah Utama, Kantor, Studio)</label>
                <input type="text" name="label" required placeholder="Rumah Utama" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penerima</label>
                    <input type="text" name="recipient_name" value="{{ auth()->user()->name }}" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon / WA</label>
                    <input type="text" name="phone" value="{{ auth()->user()->phone }}" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2" required placeholder="Jalan, No Rumah, RT/RW, Patokan" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs"></textarea>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kota / Kab</label>
                    <input type="text" name="city" value="Kota Batam" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Provinsi</label>
                    <input type="text" name="province" value="Kepulauan Riau" required class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Pos</label>
                    <input type="text" name="postal_code" placeholder="29464" class="w-full py-2.5 px-3 bg-[#F3F6FC] border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="is_default" name="is_default" value="1" class="rounded border-slate-300 text-[#4778D8]">
                <label for="is_default" class="text-xs font-medium text-slate-600">Jadikan alamat default / utama</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalAddAddress').classList.add('hidden')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white text-xs font-bold">
                    Simpan Alamat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
