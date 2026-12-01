@extends('layouts.main')

@section('title', 'Pesan Jasa Layanan Rumah - FIXORA')

@section('content')
<div class="py-12 bg-[#F5F5F7]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Title -->
        <div class="mb-10 text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-[#0071E3]">Formulir Booking</span>
            <h1 class="text-3xl font-extrabold text-[#1D1D1F] tracking-tight mt-1">
                Pesan Layanan Perawatan Rumah
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Pilih satu atau beberapa layanan, tentukan alamat dan jadwal kedatangan teknisi Anda.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.booking.store') }}" method="POST" id="bookingForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left 7 cols: Service Selection & Address & Schedule -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- 1. Pilih Layanan (Multi-Layanan) -->
                    <div class="apple-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 text-[#0071E3] flex items-center justify-center font-bold text-sm">
                                    1
                                </div>
                                <div>
                                    <h3 class="font-bold text-base text-[#1D1D1F]">Pilih Layanan Rumah</h3>
                                    <p class="text-xs text-slate-400">Bisa memilih lebih dari 1 jenis jasa dalam satu booking</p>
                                </div>
                            </div>
                        </div>

                        <!-- Visual Photo Service Picker (Apple Card Grid + Filter) -->
                        <div class="mb-6 bg-[#F5F5F7] p-4 rounded-2xl border border-black/[0.06]">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                                <label class="text-xs font-bold text-[#1D1D1F] uppercase tracking-wider">
                                    Tambahkan Layanan ke Pesanan:
                                </label>
                                <div class="relative w-full sm:w-56">
                                    <i data-lucide="search" class="w-3.5 h-3.5 text-[#8E8E93] absolute left-3 top-1/2 -translate-y-1/2"></i>
                                    <input type="text" id="serviceSearchInput" placeholder="Cari layanan..." oninput="filterServiceCards()" class="w-full pl-8 pr-3 py-1.5 bg-white border border-black/[0.08] rounded-full text-xs focus:outline-none focus:ring-2 focus:ring-[#0071E3]">
                                </div>
                            </div>

                            <!-- Category Filter Pills -->
                            <div class="flex items-center gap-1.5 overflow-x-auto pb-2 mb-3 no-scrollbar">
                                <button type="button" onclick="filterServiceCategory('all', this)" class="cat-pill px-3 py-1.5 rounded-full text-[11px] font-semibold whitespace-nowrap bg-[#1D1D1F] text-white transition-colors">
                                    Semua
                                </button>
                                @foreach($categories as $category)
                                    <button type="button" onclick="filterServiceCategory('{{ $category->slug }}', this)" class="cat-pill px-3 py-1.5 rounded-full text-[11px] font-semibold whitespace-nowrap bg-white text-[#3A3A3C] border border-black/[0.08] hover:bg-[#E8E8ED] transition-colors">
                                        {{ $category->nama_kategori }}
                                    </button>
                                @endforeach
                            </div>

                            <!-- Service Photo Cards Grid -->
                            <div id="serviceCardsGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[380px] overflow-y-auto pr-1">
                                @foreach($categories as $category)
                                    @foreach($category->layanan as $srv)
                                        <div class="service-pick-card bg-white rounded-2xl border border-black/[0.07] overflow-hidden flex flex-col justify-between hover:shadow-sm transition-all"
                                             data-cat="{{ $category->slug }}"
                                             data-name="{{ strtolower($srv->nama_layanan . ' ' . $category->nama_kategori) }}">
                                            <div>
                                                <div class="aspect-[16/9] bg-[#E8E8ED] relative overflow-hidden">
                                                    <img src="{{ $srv->foto_url }}" alt="{{ $srv->nama_layanan }}" class="w-full h-full object-cover">
                                                    <span class="absolute top-2 left-2 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-white/90 text-[#1D1D1F] border border-black/[0.06]">
                                                        {{ $category->nama_kategori }}
                                                    </span>
                                                    @if($srv->tipe_harga === 'estimasi')
                                                        <span class="absolute top-2 right-2 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FFF4E5] text-[#B26800]">Estimasi</span>
                                                    @else
                                                        <span class="absolute top-2 right-2 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#E8F8EC] text-[#1D8A34]">Tetap</span>
                                                    @endif
                                                </div>
                                                <div class="p-3 pb-2">
                                                    <h4 class="font-bold text-xs text-[#1D1D1F] leading-snug line-clamp-1">{{ $srv->nama_layanan }}</h4>
                                                    <p class="text-[11px] text-[#8E8E93] line-clamp-1 mt-0.5">{{ $srv->deskripsi }}</p>
                                                </div>
                                            </div>
                                            <div class="px-3 pb-3 pt-2 border-t border-black/[0.05] flex items-center justify-between gap-2">
                                                <div>
                                                    <div class="text-[10px] text-[#8E8E93]">~{{ $srv->estimasi_durasi ?? 60 }} mnt</div>
                                                    <div class="font-bold text-xs text-[#1D1D1F]">
                                                        {{ $srv->tipe_harga === 'estimasi' ? 'Mulai ' : '' }}Rp {{ number_format($srv->harga, 0, ',', '.') }}
                                                    </div>
                                                </div>
                                                <button type="button"
                                                    onclick="addServiceItem({ id: '{{ $srv->id }}', name: '{{ addslashes($srv->nama_layanan) }}', category: '{{ addslashes($category->nama_kategori) }}', price: {{ (float) $srv->harga }}, type: '{{ $srv->tipe_harga }}', qty: 1, catatan: '' })"
                                                    class="px-3.5 py-1.5 rounded-full bg-[#0071E3] hover:bg-[#0077ED] text-white font-semibold text-[11px] flex items-center gap-1 shrink-0 transition-colors">
                                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                                    <span>Tambah</span>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>

                            <!-- Hidden select for preselected_id compatibility -->
                            <select id="servicePicker" class="hidden">
                                <option value="">-- Pilih Jasa Layanan --</option>
                                @foreach($categories as $category)
                                    @foreach($category->layanan as $srv)
                                        <option value="{{ $srv->id }}"
                                                data-name="{{ $srv->nama_layanan }}"
                                                data-category="{{ $category->nama_kategori }}"
                                                data-price="{{ $srv->harga }}"
                                                data-type="{{ $srv->tipe_harga }}"
                                                {{ (old('preselected_id', $preselectedService->id ?? null) == $srv->id) ? 'data-auto-add="true"' : '' }}>
                                            {{ $srv->nama_layanan }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                            <button type="button" id="btnAddService" class="hidden"></button>
                        </div>

                        <!-- Container Layanan Terpilih -->
                        <div>
                            <div class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3 flex items-center justify-between">
                                <span>Daftar Layanan Terpilih (<span id="selectedCount">0</span>)</span>
                                <span class="text-[11px] font-normal text-slate-400">Minimal 1 layanan</span>
                            </div>

                            <div id="selectedServicesContainer" class="space-y-3">
                                <!-- Dynamic items rendered via JS -->
                            </div>

                            <div id="emptyServicesNotice" class="text-center py-8 rounded-2xl border-2 border-dashed border-slate-200 text-slate-400 text-xs">
                                <i data-lucide="layers" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                Belum ada layanan yang dipilih. Gunakan pemilih di atas untuk menambahkan layanan.
                            </div>
                        </div>
                    </div>

                    <!-- 2. Alamat Pelaksanaan Servis -->
                    <div class="apple-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                            <div class="w-8 h-8 rounded-xl bg-teal-100 text-[#20B8A6] flex items-center justify-center font-bold text-sm">
                                2
                            </div>
                            <div>
                                <h3 class="font-bold text-base text-[#1D1D1F]">Alamat Kunjungan Teknisi</h3>
                                <p class="text-xs text-slate-400">Pilih dari alamat tersimpan atau masukkan alamat baru</p>
                            </div>
                        </div>

                        <!-- Pilihan Radio Alamat -->
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <label class="p-3.5 rounded-2xl border cursor-pointer flex items-center gap-2.5 text-xs font-bold transition-all" id="labelSavedAddr">
                                <input type="radio" name="address_choice" value="saved" {{ ($savedAddresses->count() > 0) ? 'checked' : '' }} onchange="toggleAddressMode()" class="text-[#0071E3] focus:ring-[#0071E3]">
                                <span>Gunakan Alamat Tersimpan</span>
                            </label>
                            <label class="p-3.5 rounded-2xl border cursor-pointer flex items-center gap-2.5 text-xs font-bold transition-all" id="labelNewAddr">
                                <input type="radio" name="address_choice" value="new" {{ ($savedAddresses->count() == 0) ? 'checked' : '' }} onchange="toggleAddressMode()" class="text-[#0071E3] focus:ring-[#0071E3]">
                                <span>Ketik Alamat Baru</span>
                            </label>
                        </div>

                        <!-- Panel Alamat Tersimpan -->
                        <div id="savedAddressPanel" class="{{ ($savedAddresses->count() > 0) ? '' : 'hidden' }} space-y-3">
                            @if($savedAddresses->count() > 0)
                                @foreach($savedAddresses as $addr)
                                    <label class="block p-4 rounded-2xl border border-slate-200 hover:border-[#0071E3] bg-white cursor-pointer transition-all">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" name="saved_address_id" value="{{ $addr->id }}" {{ $loop->first ? 'checked' : '' }} class="mt-1 text-[#0071E3] focus:ring-[#0071E3]">
                                            <div class="flex-1 text-xs">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <span class="font-bold text-[#1D1D1F]">{{ $addr->label }}</span>
                                                    @if($addr->is_default)
                                                        <span class="px-2 py-0.5 rounded-full bg-blue-50 text-[#0071E3] text-[10px] font-bold">Utama</span>
                                                    @endif
                                                </div>
                                                <div class="text-slate-700 font-medium">{{ $addr->recipient_name }} ({{ $addr->phone }})</div>
                                                <div class="text-slate-500 mt-0.5">{{ $addr->address }}, {{ $addr->city }}, {{ $addr->province }} {{ $addr->postal_code }}</div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            @else
                                <p class="text-xs text-slate-400">Belum ada alamat tersimpan.</p>
                            @endif
                        </div>

                        <!-- Panel Alamat Baru -->
                        <div id="newAddressPanel" class="{{ ($savedAddresses->count() > 0) ? 'hidden' : '' }} space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penerima / Kontak</label>
                                    <input type="text" name="nama_penerima" value="{{ old('nama_penerima', auth()->user()->name) }}" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon / WA</label>
                                    <input type="text" name="telepon" value="{{ old('telepon', auth()->user()->phone) }}" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap (Jalan, No Rumah, Blok, Patokan)</label>
                                <textarea name="alamat" rows="2" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs" placeholder="Contoh: Jl. Diponegoro No. 12, Perumahan Cendana Blok C-4">{{ old('alamat') }}</textarea>
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Kota / Kab</label>
                                    <input type="text" name="kota" value="{{ old('kota', 'Kota Batam') }}" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Provinsi</label>
                                    <input type="text" name="provinsi" value="{{ old('provinsi', 'Kepulauan Riau') }}" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Pos</label>
                                    <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs" placeholder="29464">
                                </div>
                            </div>

                            <div class="pt-2">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Simpan ke Buku Alamat dengan Label (Opsional):</label>
                                <input type="text" name="save_address_label" value="{{ old('save_address_label') }}" class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs" placeholder="Misal: Rumah Baru, Kantor Cabang">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Jadwal Kunjungan & Catatan -->
                    <div class="apple-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                            <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-sm">
                                3
                            </div>
                            <div>
                                <h3 class="font-bold text-base text-[#1D1D1F]">Jadwal & Catatan Tambahan</h3>
                                <p class="text-xs text-slate-400">Tentukan tanggal dan jam kedatangan teknisi</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kedatangan</label>
                                <input type="date" name="tanggal_booking" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_booking', date('Y-m-d')) }}" required
                                    class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#0071E3]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Kedatangan</label>
                                <select name="jam_booking" required class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#0071E3]">
                                    <option value="09:00:00">09:00 WIB (Pagi)</option>
                                    <option value="10:30:00">10:30 WIB (Pagi)</option>
                                    <option value="13:00:00">13:00 WIB (Siang)</option>
                                    <option value="14:30:00">14:30 WIB (Siang)</option>
                                    <option value="16:00:00">16:00 WIB (Sore)</option>
                                    <option value="17:30:00">17:30 WIB (Sore)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Khusus untuk Teknisi (Opsional)</label>
                            <textarea name="catatan" rows="3" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#0071E3]" placeholder="Misal: Harap bawa tangga lipat, rumah pagar hijau, AC ada di lantai 2.">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                </div>

                <!-- Right 5 cols: Ringkasan Pesanan & Submit Button -->
                <div class="lg:col-span-5 sticky top-28">
                    <div class="apple-card rounded-3xl p-6 sm:p-8 border border-white shadow-xl shadow-blue-900/5">
                        <h3 class="font-bold text-lg text-[#1D1D1F] pb-4 border-b border-slate-100 mb-4">
                            Ringkasan Pemesanan
                        </h3>

                        <!-- Live Summary Items -->
                        <div id="orderSummaryList" class="space-y-3 mb-6 max-h-60 overflow-y-auto pr-1 text-xs">
                            <p class="text-slate-400 italic">Belum ada layanan yang dipilih.</p>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="space-y-2 pt-4 border-t border-slate-100 text-xs text-slate-600 mb-6">
                            <div class="flex justify-between">
                                <span>Subtotal (Harga Pasti):</span>
                                <span class="font-bold text-slate-800" id="fixedSubtotalText">Rp 0</span>
                            </div>
                            <div class="flex justify-between" id="estimasiRow" style="display: none;">
                                <span class="text-amber-600">Layanan Estimasi:</span>
                                <span class="font-bold text-amber-600" id="estimasiCountText">0 layanan</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Biaya Panggilan Teknisi:</span>
                                <span class="font-bold text-emerald-600">GRATIS</span>
                            </div>
                            <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline">
                                <span class="text-sm font-bold text-[#1D1D1F]">Perkiraan Total:</span>
                                <span class="text-2xl font-black text-[#1D1D1F]" id="totalPriceText">Rp 0</span>
                            </div>
                        </div>

                        <div id="noticeEstimasi" class="hidden p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] mb-6 leading-relaxed">
                            <i data-lucide="info" class="w-4 h-4 inline-block mr-1 text-amber-600"></i>
                            Pesanan Anda memuat layanan dengan <strong>biaya estimasi</strong>. Admin FIXORA akan memberikan penawaran harga final yang harus Anda setujui sebelum pembayaran.
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="btnSubmitOrder" disabled class="w-full py-3.5 px-4 rounded-2xl bg-slate-300 text-slate-500 font-bold text-sm flex items-center justify-center gap-2 cursor-not-allowed transition-all">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Konfirmasi & Buat Pesanan</span>
                        </button>

                        <p class="text-center text-[10px] text-slate-400 mt-4">
                            Dengan menekan tombol di atas, Anda menyetujui syarat & ketentuan layanan FIXORA.
                        </p>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
    let selectedServices = [];
    let activeCategoryFilter = 'all';

    function filterServiceCategory(catSlug, btn) {
        activeCategoryFilter = catSlug;
        document.querySelectorAll('.cat-pill').forEach(el => {
            el.className = 'cat-pill px-3 py-1.5 rounded-full text-[11px] font-semibold whitespace-nowrap bg-white text-[#3A3A3C] border border-black/[0.08] hover:bg-[#E8E8ED] transition-colors';
        });
        if (btn) {
            btn.className = 'cat-pill px-3 py-1.5 rounded-full text-[11px] font-semibold whitespace-nowrap bg-[#1D1D1F] text-white transition-colors';
        }
        filterServiceCards();
    }

    function filterServiceCards() {
        const q = (document.getElementById('serviceSearchInput')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.service-pick-card').forEach(card => {
            const matchesCat = activeCategoryFilter === 'all' || card.dataset.cat === activeCategoryFilter;
            const matchesQuery = !q || (card.dataset.name || '').includes(q);
            card.classList.toggle('hidden', !(matchesCat && matchesQuery));
        });
    }

    function toggleAddressMode() {
        const choice = document.querySelector('input[name="address_choice"]:checked').value;
        const savedPanel = document.getElementById('savedAddressPanel');
        const newPanel = document.getElementById('newAddressPanel');
        const labelSaved = document.getElementById('labelSavedAddr');
        const labelNew = document.getElementById('labelNewAddr');

        if (choice === 'saved') {
            savedPanel.classList.remove('hidden');
            newPanel.classList.add('hidden');
            labelSaved.classList.add('border-[#0071E3]', 'bg-blue-50/50');
            labelNew.classList.remove('border-[#0071E3]', 'bg-blue-50/50');
        } else {
            savedPanel.classList.add('hidden');
            newPanel.classList.remove('hidden');
            labelNew.classList.add('border-[#0071E3]', 'bg-blue-50/50');
            labelSaved.classList.remove('border-[#0071E3]', 'bg-blue-50/50');
        }
    }

    document.getElementById('btnAddService').addEventListener('click', function() {
        const picker = document.getElementById('servicePicker');
        const selectedOption = picker.options[picker.selectedIndex];
        if (!selectedOption || !selectedOption.value) return;

        addServiceItem({
            id: selectedOption.value,
            name: selectedOption.dataset.name,
            category: selectedOption.dataset.category,
            price: parseFloat(selectedOption.dataset.price),
            type: selectedOption.dataset.type,
            qty: 1,
            catatan: ''
        });

        picker.selectedIndex = 0;
    });

    function addServiceItem(item) {
        // Cek jika sudah ada, tambahkan qty
        const existing = selectedServices.find(s => s.id === item.id);
        if (existing) {
            existing.qty += 1;
        } else {
            selectedServices.push(item);
        }
        renderSelectedServices();
    }

    function removeServiceItem(id) {
        selectedServices = selectedServices.filter(s => s.id !== id);
        renderSelectedServices();
    }

    function updateQty(id, delta) {
        const s = selectedServices.find(item => item.id === id);
        if (s) {
            s.qty += delta;
            if (s.qty < 1) s.qty = 1;
        }
        renderSelectedServices();
    }

    function updateItemNote(id, note) {
        const s = selectedServices.find(item => item.id === id);
        if (s) {
            s.catatan = note;
        }
    }

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function renderSelectedServices() {
        const container = document.getElementById('selectedServicesContainer');
        const emptyNotice = document.getElementById('emptyServicesNotice');
        const summaryList = document.getElementById('orderSummaryList');
        const countSpan = document.getElementById('selectedCount');
        const fixedSubtotalText = document.getElementById('fixedSubtotalText');
        const totalPriceText = document.getElementById('totalPriceText');
        const estimasiRow = document.getElementById('estimasiRow');
        const estimasiCountText = document.getElementById('estimasiCountText');
        const noticeEstimasi = document.getElementById('noticeEstimasi');
        const btnSubmit = document.getElementById('btnSubmitOrder');

        countSpan.textContent = selectedServices.length;

        if (selectedServices.length === 0) {
            container.innerHTML = '';
            emptyNotice.classList.remove('hidden');
            summaryList.innerHTML = '<p class="text-slate-400 italic">Belum ada layanan yang dipilih.</p>';
            fixedSubtotalText.textContent = 'Rp 0';
            totalPriceText.textContent = 'Rp 0';
            estimasiRow.style.display = 'none';
            noticeEstimasi.classList.add('hidden');
            btnSubmit.disabled = true;
            btnSubmit.className = 'w-full py-3.5 px-4 rounded-2xl bg-slate-300 text-slate-500 font-bold text-sm flex items-center justify-center gap-2 cursor-not-allowed transition-all';
            return;
        }

        emptyNotice.classList.add('hidden');
        btnSubmit.disabled = false;
        btnSubmit.className = 'w-full py-3.5 px-4 rounded-full bg-[#1D1D1F] hover:bg-[#3A3A3C] text-white font-bold text-sm flex items-center justify-center gap-2 cursor-pointer transition-all';

        let html = '';
        let summaryHtml = '';
        let fixedTotal = 0;
        let estimasiCount = 0;

        selectedServices.forEach((s, idx) => {
            const isEstimasi = s.type === 'estimasi';
            const subtotal = isEstimasi ? 0 : (s.price * s.qty);
            if (!isEstimasi) {
                fixedTotal += subtotal;
            } else {
                estimasiCount += 1;
            }

            html += `
                <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <input type="hidden" name="services[${idx}][id]" value="${s.id}">
                    <input type="hidden" name="services[${idx}][qty]" value="${s.qty}">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full ${isEstimasi ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-[#0071E3]'}">
                                ${isEstimasi ? 'Estimasi Harga' : 'Harga Tetap'}
                            </span>
                            <h4 class="font-bold text-sm text-[#1D1D1F] mt-1">${s.name}</h4>
                            <p class="text-[11px] text-slate-400">${s.category}</p>
                        </div>
                        <button type="button" onclick="removeServiceItem('${s.id}')" class="p-1 text-slate-300 hover:text-rose-600 transition-colors" title="Hapus">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                        <!-- Qty changer -->
                        <div class="flex items-center gap-2 bg-slate-100 rounded-lg p-1">
                            <button type="button" onclick="updateQty('${s.id}', -1)" class="w-6 h-6 rounded bg-white text-slate-600 hover:bg-slate-200 font-bold flex items-center justify-center">-</button>
                            <span class="px-2 font-bold">${s.qty}</span>
                            <button type="button" onclick="updateQty('${s.id}', 1)" class="w-6 h-6 rounded bg-white text-slate-600 hover:bg-slate-200 font-bold flex items-center justify-center">+</button>
                        </div>

                        <!-- Price display -->
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 block">${isEstimasi ? 'Biaya estimasi per unit:' : 'Subtotal:'}</span>
                            <span class="font-black text-[#1D1D1F]">${isEstimasi ? 'Mulai ' + formatRupiah(s.price) : formatRupiah(subtotal)}</span>
                        </div>
                    </div>

                    <!-- Item note input -->
                    <div class="mt-2.5">
                        <input type="text" name="services[${idx}][catatan]" value="${s.catatan}" onchange="updateItemNote('${s.id}', this.value)"
                            placeholder="Catatan tambahan untuk jasa ini (opsional)"
                            class="w-full py-1.5 px-2.5 text-[11px] bg-[#F5F5F7] border border-slate-200 rounded-lg">
                    </div>
                </div>
            `;

            summaryHtml += `
                <div class="flex justify-between items-start py-1 border-b border-slate-100">
                    <div>
                        <span class="font-bold text-slate-800">${s.name}</span>
                        <span class="text-[10px] text-slate-400 block">${s.qty} unit ${isEstimasi ? '(Estimasi)' : ''}</span>
                    </div>
                    <span class="font-black text-[#1D1D1F]">${isEstimasi ? 'Estimasi' : formatRupiah(subtotal)}</span>
                </div>
            `;
        });

        container.innerHTML = html;
        summaryList.innerHTML = summaryHtml;
        fixedSubtotalText.textContent = formatRupiah(fixedTotal);
        totalPriceText.textContent = formatRupiah(fixedTotal);

        if (estimasiCount > 0) {
            estimasiRow.style.display = 'flex';
            estimasiCountText.textContent = estimasiCount + ' jasa';
            noticeEstimasi.classList.remove('hidden');
        } else {
            estimasiRow.style.display = 'none';
            noticeEstimasi.classList.add('hidden');
        }

        lucide.createIcons();
    }

    // Auto-add preselected item if available
    document.addEventListener('DOMContentLoaded', function() {
        toggleAddressMode();
        const autoOption = document.querySelector('#servicePicker option[data-auto-add="true"]');
        if (autoOption) {
            addServiceItem({
                id: autoOption.value,
                name: autoOption.dataset.name,
                category: autoOption.dataset.category,
                price: parseFloat(autoOption.dataset.price),
                type: autoOption.dataset.type,
                qty: 1,
                catatan: ''
            });
        }
    });
</script>
@endpush
