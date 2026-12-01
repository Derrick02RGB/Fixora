@extends('layouts.admin')

@section('title', 'Manajemen Teknisi - FIXORA')
@section('header_title', 'Manajemen Teknisi')

@section('content')
<div class="space-y-5">

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="stat-card text-center">
            <div class="text-2xl font-black text-[#1D1D1F]">{{ $teknisiList->count() }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Total Teknisi</div>
        </div>
        <div class="stat-card text-center">
            <div class="text-2xl font-black text-[#15803D]">{{ $teknisiList->where('status_ketersediaan','tersedia')->count() }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Siap Tugas</div>
        </div>
        <div class="stat-card text-center">
            <div class="text-2xl font-black text-[#B45309]">{{ $teknisiList->where('status_ketersediaan','sibuk')->count() }}</div>
            <div class="text-xs text-[#8E8E93] mt-1">Sedang Sibuk</div>
        </div>
    </div>

    <div class="flex justify-end">
        <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="apple-btn apple-btn-dark">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Teknisi
        </button>
    </div>

    {{-- Table --}}
    <div class="apple-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full apple-table">
                <thead>
                    <tr>
                        <th class="text-left">Teknisi</th>
                        <th class="text-left">Keahlian</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Komisi</th>
                        <th class="text-center">Total Tugas</th>
                        <th class="text-center">% Porsi</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-right">Est. Pendapatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teknisiList as $t)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-full bg-[#1D1D1F] text-white font-bold text-sm flex items-center justify-center flex-shrink-0">
                                    {{ substr($t->user?->name ?? 'T', 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-xs text-[#1D1D1F]">{{ $t->user?->name ?? '—' }}</div>
                                    <div class="text-[11px] text-[#8E8E93]">{{ $t->user?->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-xs text-[#3A3A3C] max-w-[140px]">
                            <span class="truncate block">{{ $t->keahlian }}</span>
                        </td>
                        <td class="text-center">
                            @if($t->status_ketersediaan === 'tersedia')
                                <span class="badge badge-green">● Siap</span>
                            @elseif($t->status_ketersediaan === 'sibuk')
                                <span class="badge badge-amber">● Sibuk</span>
                            @else
                                <span class="badge badge-gray">● Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge badge-blue font-bold">{{ $t->persentase_komisi ?? 70 }}%</span>
                        </td>
                        <td class="text-center font-semibold text-xs">{{ $t->total_tugas }}</td>
                        <td class="text-center">
                            <div class="flex items-center gap-1 justify-center">
                                <div class="w-12 h-1.5 bg-[#F5F5F7] rounded-full overflow-hidden">
                                    <div class="h-full rounded-full bg-[#1D1D1F]" style="width:{{ min($t->porsi_tugas_persen,100) }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-[#1D1D1F]">{{ $t->porsi_tugas_persen }}%</span>
                            </div>
                        </td>
                        <td class="text-center font-semibold text-xs text-[#15803D]">{{ $t->tugas_selesai }}</td>
                        <td class="text-right font-semibold text-xs text-[#1D1D1F] whitespace-nowrap">
                            Rp {{ number_format($t->pendapatan_petugas,0,',','.') }}
                        </td>
                        <td class="text-center">
                            <button onclick="openEdit({{ $t->id }}, '{{ addslashes($t->user?->name) }}', '{{ addslashes($t->user?->phone ?? '') }}', '{{ addslashes($t->keahlian) }}', '{{ addslashes($t->alamat ?? '') }}', '{{ $t->status_ketersediaan }}', {{ $t->persentase_komisi ?? 70 }})"
                                class="apple-btn apple-btn-secondary text-xs py-1 px-3">Edit</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-16 text-[#8E8E93] text-sm">
                            <i data-lucide="users" class="w-10 h-10 mx-auto mb-3 text-[#D1D1D6]"></i>
                            Belum ada teknisi terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Add Modal --}}
<div id="modal-add" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden" style="background:rgba(0,0,0,0.4);">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="p-5 border-b border-black/5 flex items-center justify-between">
            <h3 class="font-semibold text-sm text-[#1D1D1F]">Tambah Teknisi Baru</h3>
            <button onclick="document.getElementById('modal-add').classList.add('hidden')" class="text-[#8E8E93] hover:text-[#1D1D1F]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.teknisi.store') }}" class="p-5 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required class="apple-input" placeholder="Nama teknisi">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Email</label>
                    <input type="email" name="email" required class="apple-input" placeholder="email@contoh.com">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">No. HP</label>
                    <input type="text" name="phone" required class="apple-input" placeholder="08xx...">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Password</label>
                    <input type="password" name="password" required class="apple-input" placeholder="Min. 6 karakter">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Keahlian</label>
                    <input type="text" name="keahlian" required class="apple-input" placeholder="Contoh: AC, Listrik, Plumbing">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Alamat</label>
                    <input type="text" name="alamat" class="apple-input" placeholder="Alamat domisili">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Status Ketersediaan</label>
                    <select name="status_ketersediaan" class="apple-input">
                        <option value="tersedia">Tersedia</option>
                        <option value="sibuk">Sibuk</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">% Komisi Teknisi</label>
                    <input type="number" name="persentase_komisi" value="70" min="1" max="100" required class="apple-input" placeholder="70">
                    <p class="text-[11px] text-[#8E8E93] mt-1">Persentase pendapatan yang diterima teknisi dari total order selesai.</p>
                </div>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="apple-btn apple-btn-dark flex-1 justify-center">Simpan Teknisi</button>
                <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="apple-btn apple-btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="modal-edit" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden" style="background:rgba(0,0,0,0.4);">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="p-5 border-b border-black/5 flex items-center justify-between">
            <h3 class="font-semibold text-sm text-[#1D1D1F]">Edit Data Teknisi</h3>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-[#8E8E93] hover:text-[#1D1D1F]">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form id="form-edit" method="POST" action="" class="p-5 space-y-3">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Nama Lengkap</label>
                    <input type="text" id="edit_name" name="name" required class="apple-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">No. HP</label>
                    <input type="text" id="edit_phone" name="phone" class="apple-input">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Password Baru (opsional)</label>
                    <input type="password" name="password" class="apple-input" placeholder="Kosongkan jika tidak diubah">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Keahlian</label>
                    <input type="text" id="edit_keahlian" name="keahlian" required class="apple-input">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Alamat</label>
                    <input type="text" id="edit_alamat" name="alamat" class="apple-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">Status</label>
                    <select id="edit_status" name="status_ketersediaan" class="apple-input">
                        <option value="tersedia">Tersedia</option>
                        <option value="sibuk">Sibuk</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#3A3A3C] mb-1.5">% Komisi</label>
                    <input type="number" id="edit_komisi" name="persentase_komisi" min="1" max="100" required class="apple-input">
                </div>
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
function openEdit(id, name, phone, keahlian, alamat, status, komisi) {
    document.getElementById('form-edit').action = '/admin/teknisi/' + id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_keahlian').value = keahlian;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_status').value = status;
    document.getElementById('edit_komisi').value = komisi;
    document.getElementById('modal-edit').classList.remove('hidden');
}
</script>
@endpush
@endsection
