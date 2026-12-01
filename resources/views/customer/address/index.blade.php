@extends('layouts.main')

@section('title', 'Kelola Alamat - FIXORA')

@section('content')
<div class="bg-[#F5F5F7] min-h-screen py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-5">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-black text-xl text-[#1D1D1F]">Alamat Tersimpan</h1>
                <p class="text-xs text-[#8E8E93] mt-0.5">Kelola alamat layanan kamu</p>
            </div>
            <button onclick="document.getElementById('modal-add').classList.remove('hidden')"
                class="apple-btn apple-btn-dark">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Alamat
            </button>
        </div>

        @if($errors->any())
        <div class="bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] rounded-2xl px-4 py-3 text-xs">
            <ul class="list-disc pl-4 space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        @if($addresses->count() > 0)
        <div class="space-y-3">
            @foreach($addresses as $addr)
            <div class="bg-white rounded-2xl border border-black/7 p-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex gap-4 flex-1">
                        <div class="w-10 h-10 rounded-xl bg-[#F5F5F7] flex items-center justify-center flex-shrink-0">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#3A3A3C]"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-semibold text-sm text-[#1D1D1F]">{{ $addr->label ?? 'Alamat' }}</span>
                                @if($addr->is_default)
                                    <span class="bg-[#ECFDF5] text-[#15803D] px-2.5 py-0.5 rounded-full text-[10px] font-bold">Utama</span>
                                @endif
                            </div>
                            <p class="text-xs font-medium text-[#1D1D1F]">{{ $addr->recipient_name }} · {{ $addr->phone }}</p>
                            <p class="text-xs text-[#3A3A3C] mt-0.5">{{ $addr->address }}</p>
                            <p class="text-xs text-[#8E8E93] mt-0.5">{{ $addr->city }}, {{ $addr->province }} {{ $addr->postal_code }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <button type="button"
                            onclick="openEditAddress({{ $addr->id }}, '{{ addslashes($addr->label) }}', '{{ addslashes($addr->recipient_name) }}', '{{ addslashes($addr->phone) }}', '{{ addslashes($addr->address) }}', '{{ addslashes($addr->city) }}', '{{ addslashes($addr->province) }}', '{{ addslashes($addr->postal_code ?? '') }}', {{ $addr->is_default ? 'true' : 'false' }})"
                            class="apple-btn apple-btn-secondary text-xs py-1.5 px-3">Edit</button>
                        <form method="POST" action="{{ route('customer.address.destroy', $addr->id) }}" onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="apple-btn text-xs py-1.5 px-3 bg-[#FEF2F2] text-[#B91C1C] hover:bg-[#FEE2E2]">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-2xl border border-black/7 p-16 text-center">
            <div class="w-16 h-16 rounded-full bg-[#F5F5F7] flex items-center justify-center mx-auto mb-4">
                <i data-lucide="map-pin" class="w-7 h-7 text-[#AEAEB2]"></i>
            </div>
            <h3 class="font-bold text-sm text-[#1D1D1F] mb-1">Belum Ada Alamat</h3>
            <p class="text-xs text-[#8E8E93]">Tambahkan alamat untuk mempermudah pemesanan layanan.</p>
        </div>
        @endif
    </div>
</div>

{{-- Add Modal --}}
<div id="modal-add" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden" style="background:rgba(0,0,0,0.4);">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="p-5 border-b border-black/5 flex items-center justify-between sticky top-0 bg-white">
            <h3 class="font-semibold text-sm text-[#1D1D1F]">Tambah Alamat Baru</h3>
            <button onclick="document.getElementById('modal-add').classList.add('hidden')" class="text-[#8E8E93] hover:text-[#1D1D1F]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('customer.address.store') }}" class="p-5 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Label Alamat <span class="text-red-500">*</span></label>
                    <input type="text" name="label" required class="apple-input" placeholder="Rumah, Kantor, dll" value="{{ old('label') }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Penerima <span class="text-red-500">*</span></label>
                    <input type="text" name="recipient_name" required class="apple-input" placeholder="Nama lengkap" value="{{ old('recipient_name', auth()->user()->name) }}">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nomor HP <span class="text-red-500">*</span></label>
                <input type="text" name="phone" required class="apple-input" placeholder="08xx..." value="{{ old('phone', auth()->user()->phone) }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                <textarea name="address" required rows="3" class="apple-input resize-none" placeholder="Nama jalan, nomor rumah, RT/RW, patokan...">{{ old('address') }}</textarea>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Kota <span class="text-red-500">*</span></label>
                    <input type="text" name="city" required value="{{ old('city') }}" class="apple-input" placeholder="Kota">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Provinsi <span class="text-red-500">*</span></label>
                    <input type="text" name="province" required value="{{ old('province') }}" class="apple-input" placeholder="Provinsi">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Kode Pos</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="apple-input" placeholder="12345">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_default" id="is_default" value="1" class="w-4 h-4 rounded" {{ old('is_default') ? 'checked' : '' }}>
                <label for="is_default" class="text-xs font-semibold text-[#3A3A3C]">Jadikan alamat utama</label>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="apple-btn apple-btn-dark flex-1 justify-center">Simpan Alamat</button>
                <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="apple-btn apple-btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="modal-edit" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden" style="background:rgba(0,0,0,0.4);">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="p-5 border-b border-black/5 flex items-center justify-between sticky top-0 bg-white">
            <h3 class="font-semibold text-sm text-[#1D1D1F]">Edit Alamat</h3>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-[#8E8E93] hover:text-[#1D1D1F]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form id="form-edit-address" method="POST" action="" class="p-5 space-y-3">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Label Alamat <span class="text-red-500">*</span></label>
                    <input type="text" id="ea_label" name="label" required class="apple-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Penerima <span class="text-red-500">*</span></label>
                    <input type="text" id="ea_recipient" name="recipient_name" required class="apple-input">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nomor HP <span class="text-red-500">*</span></label>
                <input type="text" id="ea_phone" name="phone" required class="apple-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                <textarea id="ea_address" name="address" required rows="3" class="apple-input resize-none"></textarea>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Kota <span class="text-red-500">*</span></label>
                    <input type="text" id="ea_city" name="city" required class="apple-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Provinsi <span class="text-red-500">*</span></label>
                    <input type="text" id="ea_province" name="province" required class="apple-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Kode Pos</label>
                    <input type="text" id="ea_postal" name="postal_code" class="apple-input">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_default" id="ea_default" value="1" class="w-4 h-4 rounded">
                <label for="ea_default" class="text-xs font-semibold text-[#3A3A3C]">Jadikan alamat utama</label>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="apple-btn apple-btn-dark flex-1 justify-center">Simpan Perubahan</button>
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="apple-btn apple-btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditAddress(id, label, recipient, phone, address, city, province, postal, isDefault) {
    document.getElementById('form-edit-address').action = '/customer/addresses/' + id;
    document.getElementById('ea_label').value = label;
    document.getElementById('ea_recipient').value = recipient;
    document.getElementById('ea_phone').value = phone;
    document.getElementById('ea_address').value = address;
    document.getElementById('ea_city').value = city;
    document.getElementById('ea_province').value = province;
    document.getElementById('ea_postal').value = postal;
    document.getElementById('ea_default').checked = isDefault;
    document.getElementById('modal-edit').classList.remove('hidden');
}
</script>
@endpush
@endsection
