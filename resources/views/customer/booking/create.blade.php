@extends('layouts.main')

@section('title', 'Pesan Jasa Layanan Rumah - FIXORA')

@section('content')
<div class="py-12 bg-[#F3F6FC]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Title -->
        <div class="mb-10 text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-[#4778D8]">Formulir Booking</span>
            <h1 class="text-3xl font-extrabold text-[#111B35] tracking-tight mt-1">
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
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 text-[#4778D8] flex items-center justify-center font-bold text-sm">
                                    1
                                </div>
                                <div>
                                    <h3 class="font-bold text-base text-[#111B35]">Pilih Layanan Rumah</h3>
                                    <p class="text-xs text-slate-400">Bisa memilih lebih dari 1 jenis jasa dalam satu booking</p>
                                </div>
                            </div>
                        </div>

                        <!-- Dropdown Tambah Layanan -->
                        <div class="mb-6 bg-[#F3F6FC] p-4 rounded-2xl border border-slate-200/60">
                            <label class="block text-xs font-bold text-[#111B35] uppercase tracking-wider mb-2">
                                Tambahkan Layanan ke Pesanan:
                            </label>
                            <div class="flex gap-2">
                                <select id="servicePicker" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                                    <option value="">-- Pilih Jasa Layanan --</option>
                                    @foreach($categories as $category)
                                        <optgroup label="Kategori: {{ $category->nama_kategori }}">
                                            @foreach($category->layanan as $srv)
                                                <option value="{{ $srv->id }}" 
                                                        data-name="{{ $srv->nama_layanan }}"
                                                        data-category="{{ $category->nama_kategori }}"
                                                        data-price="{{ $srv->harga }}"
                                                        data-type="{{ $srv->tipe_harga }}"
                                                        {{ (old('preselected_id', $preselectedService->id ?? null) == $srv->id) ? 'data-auto-add="true"' : '' }}>
                                                    {{ $srv->nama_layanan }} - {{ $srv->tipe_harga === 'estimasi' ? 'Estimasi mulai Rp ' . number_format($srv->harga, 0, ',', '.') : 'Rp ' . number_format($srv->harga, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <button type="button" id="btnAddService" class="px-4 py-2.5 rounded-xl bg-[#4778D8] hover:bg-[#3560BC] text-white font-bold text-xs shrink-0 flex items-center gap-1.5 transition-colors">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    <span>Tambah</span>
                                </button>
                            </div>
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
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                            <div class="w-8 h-8 rounded-xl bg-teal-100 text-[#20B8A6] flex items-center justify-center font-bold text-sm">
                                2
                            </div>
                            <div>
                                <h3 class="font-bold text-base text-[#111B35]">Alamat Kunjungan Teknisi</h3>
                                <p class="text-xs text-slate-400">Pilih dari alamat tersimpan atau masukkan alamat baru</p>
                            </div>
                        </div>

                        <!-- Pilihan Radio Alamat -->
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <label class="p-3.5 rounded-2xl border cursor-pointer flex items-center gap-2.5 text-xs font-bold transition-all" id="labelSavedAddr">
                                <input type="radio" name="address_choice" value="saved" {{ ($savedAddresses->count() > 0) ? 'checked' : '' }} onchange="toggleAddressMode()" class="text-[#4778D8] focus:ring-[#4778D8]">
                                <span>Gunakan Alamat Tersimpan</span>
                            </label>
                            <label class="p-3.5 rounded-2xl border cursor-pointer flex items-center gap-2.5 text-xs font-bold transition-all" id="labelNewAddr">
                                <input type="radio" name="address_choice" value="new" {{ ($savedAddresses->count() == 0) ? 'checked' : '' }} onchange="toggleAddressMode()" class="text-[#4778D8] focus:ring-[#4778D8]">
                                <span>Ketik Alamat Baru</span>
                            </label>
                        </div>

                        <!-- Panel Alamat Tersimpan -->
                        <div id="savedAddressPanel" class="{{ ($savedAddresses->count() > 0) ? '' : 'hidden' }} space-y-3">
                            @if($savedAddresses->count() > 0)
                                @foreach($savedAddresses as $addr)
                                    <label class="block p-4 rounded-2xl border border-slate-200 hover:border-[#4778D8] bg-white cursor-pointer transition-all">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" name="saved_address_id" value="{{ $addr->id }}" {{ $loop->first ? 'checked' : '' }} class="mt-1 text-[#4778D8] focus:ring-[#4778D8]">
                                            <div class="flex-1 text-xs">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <span class="font-bold text-[#111B35]">{{ $addr->label }}</span>
                                                    @if($addr->is_default)
                                                        <span class="px-2 py-0.5 rounded-full bg-blue-50 text-[#4778D8] text-[10px] font-bold">Utama</span>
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
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                            <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-sm">
                                3
                            </div>
                            <div>
                                <h3 class="font-bold text-base text-[#111B35]">Jadwal & Catatan Tambahan</h3>
                                <p class="text-xs text-slate-400">Tentukan tanggal dan jam kedatangan teknisi</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kedatangan</label>
                                <input type="date" name="tanggal_booking" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_booking', date('Y-m-d')) }}" required
                                    class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Kedatangan</label>
                                <select name="jam_booking" required class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]">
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
                            <textarea name="catatan" rows="3" class="w-full py-2.5 px-3 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#4778D8]" placeholder="Misal: Harap bawa tangga lipat, rumah pagar hijau, AC ada di lantai 2.">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                </div>

                <!-- Right 5 cols: Ringkasan Pesanan & Submit Button -->
                <div class="lg:col-span-5 sticky top-28">
                    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white shadow-xl shadow-blue-900/5">
                        <h3 class="font-bold text-lg text-[#111B35] pb-4 border-b border-slate-100 mb-4">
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
                                <span class="text-sm font-bold text-[#111B35]">Perkiraan Total:</span>
                                <span class="text-2xl font-black text-[#111B35]" id="totalPriceText">Rp 0</span>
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

    function toggleAddressMode() {
        const choice = document.querySelector('input[name="address_choice"]:checked').value;
        const savedPanel = document.getElementById('savedAddressPanel');
        const newPanel = document.getElementById('newAddressPanel');
        const labelSaved = document.getElementById('labelSavedAddr');
        const labelNew = document.getElementById('labelNewAddr');

        if (choice === 'saved') {
            savedPanel.classList.remove('hidden');
            newPanel.classList.add('hidden');
            labelSaved.classList.add('border-[#4778D8]', 'bg-blue-50/50');
            labelNew.classList.remove('border-[#4778D8]', 'bg-blue-50/50');
        } else {
            savedPanel.classList.add('hidden');
            newPanel.classList.remove('hidden');
            labelNew.classList.add('border-[#4778D8]', 'bg-blue-50/50');
            labelSaved.classList.remove('border-[#4778D8]', 'bg-blue-50/50');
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
        btnSubmit.className = 'w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] hover:opacity-95 text-white font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-teal-500/20 cursor-pointer transition-all';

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
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full ${isEstimasi ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-[#4778D8]'}">
                                ${isEstimasi ? 'Estimasi Harga' : 'Harga Tetap'}
                            </span>
                            <h4 class="font-bold text-sm text-[#111B35] mt-1">${s.name}</h4>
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
                            <span class="font-black text-[#111B35]">${isEstimasi ? 'Mulai ' + formatRupiah(s.price) : formatRupiah(subtotal)}</span>
                        </div>
                    </div>

                    <!-- Item note input -->
                    <div class="mt-2.5">
                        <input type="text" name="services[${idx}][catatan]" value="${s.catatan}" onchange="updateItemNote('${s.id}', this.value)"
                            placeholder="Catatan tambahan untuk jasa ini (opsional)"
                            class="w-full py-1.5 px-2.5 text-[11px] bg-[#F3F6FC] border border-slate-200 rounded-lg">
                    </div>
                </div>
            `;

            summaryHtml += `
                <div class="flex justify-between items-start py-1 border-b border-slate-100">
                    <div>
                        <span class="font-bold text-slate-800">${s.name}</span>
                        <span class="text-[10px] text-slate-400 block">${s.qty} unit ${isEstimasi ? '(Estimasi)' : ''}</span>
                    </div>
                    <span class="font-black text-[#111B35]">${isEstimasi ? 'Estimasi' : formatRupiah(subtotal)}</span>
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
