<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Booking;
use App\Models\BookingStatusLog;
use App\Models\DetailBooking;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $request->query('tab', 'all');
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Booking::where('user_id', $user->id)
            ->with(['details.layanan', 'penugasan.petugas.user', 'pembayaran', 'ulasan'])
            ->latest();

        if ($statusFilter !== 'all' && !empty($statusFilter)) {
            if ($statusFilter === 'cancelled') {
                $query->whereIn('status', ['rejected', 'cancelled']);
            } else {
                $query->where('status', $statusFilter);
            }
        } elseif ($tab === 'active') {
            $query->whereIn('status', ['pending', 'waiting_quote_approval', 'confirmed', 'assigned', 'in_progress']);
        } elseif ($tab === 'completed') {
            $query->where('status', 'completed');
        } elseif ($tab === 'cancelled') {
            $query->whereIn('status', ['rejected', 'cancelled']);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('kode_booking', 'like', "%{$search}%")
                    ->orWhereHas('details', function ($d) use ($search) {
                        $d->where('nama_layanan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('penugasan.petugas.user', function ($ptg) use ($search) {
                        $ptg->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->paginate(8)->withQueryString();

        return view('customer.booking.index', compact('bookings', 'tab', 'statusFilter', 'search'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $categories = KategoriLayanan::where('status', true)->with('layanan')->get();
        $savedAddresses = $user->addresses()->latest()->get();

        // Optional preselected service ID from query parameter
        $preselectedId = $request->query('layanan_id');
        $preselectedService = null;
        if ($preselectedId) {
            $preselectedService = Layanan::where('id', $preselectedId)->where('status', true)->first();
        }

        return view('customer.booking.create', compact('categories', 'savedAddresses', 'preselectedService'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'address_choice' => 'required|in:saved,new',
            'saved_address_id' => 'required_if:address_choice,saved|nullable|exists:addresses,id',
            'nama_penerima' => 'required_if:address_choice,new|nullable|string|max:100',
            'telepon' => 'required_if:address_choice,new|nullable|string|max:20',
            'alamat' => 'required_if:address_choice,new|nullable|string',
            'kota' => 'required_if:address_choice,new|nullable|string|max:100',
            'provinsi' => 'required_if:address_choice,new|nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'save_address_label' => 'nullable|string|max:50',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jam_booking' => 'required',
            'catatan' => 'nullable|string',
            'services' => 'required|array|min:1',
            'services.*.id' => 'required|exists:layanan,id',
            'services.*.qty' => 'required|integer|min:1',
            'services.*.catatan' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($request, $user) {
            // 1. Tentukan Alamat
            $addressId = null;
            if ($request->address_choice === 'saved') {
                $address = Address::where('id', $request->saved_address_id)
                    ->where('user_id', $user->id)
                    ->firstOrFail();

                $namaPenerima = $address->recipient_name;
                $telepon = $address->phone;
                $alamatLengkap = $address->address;
                $kota = $address->city;
                $provinsi = $address->province;
                $kodePos = $address->postal_code;
                $addressId = $address->id;
            } else {
                $namaPenerima = $request->nama_penerima;
                $telepon = $request->telepon;
                $alamatLengkap = $request->alamat;
                $kota = $request->kota;
                $provinsi = $request->provinsi;
                $kodePos = $request->kode_pos;

                // Simpan ke buku alamat jika user memberi label
                if ($request->filled('save_address_label')) {
                    $newAddress = Address::create([
                        'user_id' => $user->id,
                        'label' => $request->save_address_label,
                        'recipient_name' => $namaPenerima,
                        'phone' => $telepon,
                        'address' => $alamatLengkap,
                        'city' => $kota,
                        'province' => $provinsi,
                        'postal_code' => $kodePos,
                        'is_default' => $user->addresses()->count() === 0,
                    ]);
                    $addressId = $newAddress->id;
                }
            }

            // 2. Hitung Total & Periksa Apakah Ada Layanan Estimasi
            $totalHarga = 0;
            $hasEstimasi = false;
            $serviceItems = [];

            foreach ($request->services as $itemData) {
                $layanan = Layanan::where('status', true)->findOrFail($itemData['id']);
                $qty = (int) $itemData['qty'];
                $catatanItem = $itemData['catatan'] ?? null;

                if ($layanan->tipe_harga === 'estimasi') {
                    $hasEstimasi = true;
                    $subtotal = 0; // Menunggu penawaran admin
                } else {
                    $subtotal = $layanan->harga * $qty;
                    $totalHarga += $subtotal;
                }

                $serviceItems[] = [
                    'layanan_id' => $layanan->id,
                    'nama_layanan' => $layanan->nama_layanan,
                    'jumlah' => $qty,
                    'tipe_harga' => $layanan->tipe_harga === 'estimasi' ? 'estimasi' : 'tetap',
                    'harga_satuan' => $layanan->harga,
                    'subtotal' => $subtotal,
                    'catatan' => $catatanItem,
                ];
            }

            // Status awal: jika ada estimasi, status 'pending' menunggu admin memberikan harga penawaran
            $statusAwal = 'pending';

            $kodeBooking = 'FIX-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $booking = Booking::create([
                'kode_booking' => $kodeBooking,
                'user_id' => $user->id,
                'address_id' => $addressId,
                'nama_penerima' => $namaPenerima,
                'telepon' => $telepon,
                'alamat' => $alamatLengkap,
                'kota' => $kota,
                'provinsi' => $provinsi,
                'kode_pos' => $kodePos,
                'tanggal_booking' => $request->tanggal_booking,
                'jam_booking' => $request->jam_booking,
                'total_harga' => $totalHarga,
                'status' => $statusAwal,
                'catatan' => $request->catatan,
            ]);

            foreach ($serviceItems as $item) {
                $item['booking_id'] = $booking->id;
                DetailBooking::create($item);
            }

            // Log status
            BookingStatusLog::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'status_sebelumnya' => null,
                'status_terbaru' => $statusAwal,
                'keterangan' => 'Booking berhasil dibuat oleh pelanggan' . ($hasEstimasi ? ' (Menunggu estimasi harga admin)' : ''),
            ]);

            return redirect()->route('customer.booking.show', $booking->id)
                ->with('success', 'Pesanan berhasil dibuat! Kode booking: ' . $booking->kode_booking);
        });
    }

    public function show($id)
    {
        $user = Auth::user();
        $booking = Booking::where('id', $id)
            ->where('user_id', $user->id)
            ->with([
                'details.layanan.kategori',
                'penugasan.petugas.user',
                'pembayaran',
                'ulasan',
                'statusLogs.user'
            ])
            ->firstOrFail();

        return view('customer.booking.show', compact('booking'));
    }

    public function approveQuote($id)
    {
        $user = Auth::user();
        $booking = Booking::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'waiting_quote_approval')
            ->firstOrFail();

        $booking->update([
            'status' => 'confirmed',
        ]);

        BookingStatusLog::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'status_sebelumnya' => 'waiting_quote_approval',
            'status_terbaru' => 'confirmed',
            'keterangan' => 'Pelanggan menyetujui penawaran harga sebesar Rp ' . number_format($booking->total_harga, 0, ',', '.'),
        ]);

        return redirect()->back()->with('success', 'Penawaran harga disetujui! Silakan lanjutkan ke proses pembayaran.');
    }

    public function rejectQuote($id)
    {
        $user = Auth::user();
        $booking = Booking::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'waiting_quote_approval')
            ->firstOrFail();

        $booking->update([
            'status' => 'cancelled',
        ]);

        BookingStatusLog::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'status_sebelumnya' => 'waiting_quote_approval',
            'status_terbaru' => 'cancelled',
            'keterangan' => 'Pelanggan menolak estimasi penawaran harga.',
        ]);

        return redirect()->back()->with('info', 'Pesanan telah dibatalkan.');
    }

    public function submitPayment(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $request->validate([
            'metode_pembayaran' => 'required|in:transfer_bank,tunai',
            'nama_bank' => 'required_if:metode_pembayaran,transfer_bank|nullable|string|max:50',
            'nomor_rekening_pengirim' => 'required_if:metode_pembayaran,transfer_bank|nullable|string|max:50',
            'nama_pengirim' => 'required_if:metode_pembayaran,transfer_bank|nullable|string|max:100',
            'bukti_transfer' => ($booking->pembayaran && $booking->pembayaran->bukti_transfer) ? 'nullable|image|mimes:jpg,jpeg,png|max:4096' : 'required_if:metode_pembayaran,transfer_bank|nullable|image|mimes:jpg,jpeg,png|max:4096',
            'catatan' => 'nullable|string',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_transfer')) {
            $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
        }

        $kodePembayaran = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        $pembayaran = Pembayaran::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id' => $user->id,
                'kode_pembayaran' => $kodePembayaran,
                'metode_pembayaran' => $request->metode_pembayaran,
                'nama_bank' => $request->nama_bank,
                'nomor_rekening_pengirim' => $request->nomor_rekening_pengirim,
                'nama_pengirim' => $request->nama_pengirim,
                'bukti_transfer' => $buktiPath ?? ($booking->pembayaran->bukti_transfer ?? null),
                'jumlah_bayar' => $booking->total_harga,
                'status_pembayaran' => $request->metode_pembayaran === 'transfer_bank' ? 'menunggu_verifikasi' : 'menunggu_pembayaran',
                'waktu_pembayaran' => now(),
                'catatan' => $request->catatan,
            ]
        );

        // Jika bayar tunai dan status masih pending/confirmed, siap ditugaskan
        if ($request->metode_pembayaran === 'tunai' && $booking->status === 'pending') {
            $booking->update(['status' => 'confirmed']);
        }

        BookingStatusLog::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'status_sebelumnya' => $booking->status,
            'status_terbaru' => $booking->status,
            'keterangan' => 'Pelanggan memilih metode pembayaran: ' . ($request->metode_pembayaran === 'transfer_bank' ? 'Transfer Bank (Menunggu Verifikasi)' : 'Tunai / Cash on Service'),
        ]);

        return redirect()->back()->with('success', 'Informasi pembayaran berhasil dikirim!');
    }

    public function submitReview(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5|max:1000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('ulasan_foto', 'public');
        }

        $petugasId = optional($booking->penugasan)->petugas_id;

        Ulasan::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id' => $user->id,
                'petugas_id' => $petugasId,
                'rating' => $request->rating,
                'komentar' => $request->komentar,
                'foto' => $fotoPath,
            ]
        );

        return redirect()->back()->with('success', 'Terima kasih atas ulasan dan rating yang Anda berikan!');
    }

    public function cancel($id)
    {
        $user = Auth::user();
        $booking = Booking::where('id', $id)
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'waiting_quote_approval'])
            ->firstOrFail();

        $oldStatus = $booking->status;
        $booking->update(['status' => 'cancelled']);

        BookingStatusLog::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'status_sebelumnya' => $oldStatus,
            'status_terbaru' => 'cancelled',
            'keterangan' => 'Pelanggan membatalkan pesanan.',
        ]);

        return redirect()->back()->with('info', 'Pesanan telah berhasil dibatalkan.');
    }
}
