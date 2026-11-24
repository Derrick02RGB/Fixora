<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Booking;
use App\Models\BookingStatusLog;
use App\Models\DetailBooking;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Penugasan;
use App\Models\Petugas;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (Users)
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@fixora.com'],
            [
                'name' => 'Admin Fixora',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // Teknisi 1 (AC & Listrik)
        $userTeknisi1 = User::firstOrCreate(
            ['email' => 'teknisi1@fixora.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081298765431',
                'role' => 'teknisi',
                'password' => Hash::make('password'),
            ]
        );
        $petugas1 = Petugas::firstOrCreate(
            ['user_id' => $userTeknisi1->id],
            [
                'keahlian' => 'Spesialis Servis AC (Split, Inverter) dan Instalasi Kelistrikan Rumah.',
                'alamat' => 'Jl. Merdeka No. 45, Batam Center',
                'status_ketersediaan' => 'tersedia',
            ]
        );

        // Teknisi 2 (Pipa, Air & Perbaikan Rumah)
        $userTeknisi2 = User::firstOrCreate(
            ['email' => 'teknisi2@fixora.com'],
            [
                'name' => 'Ahmad Rifai',
                'phone' => '081298765432',
                'role' => 'teknisi',
                'password' => Hash::make('password'),
            ]
        );
        $petugas2 = Petugas::firstOrCreate(
            ['user_id' => $userTeknisi2->id],
            [
                'keahlian' => 'Ahli Perpipaan, Pompa Air, Keran Bocor, Pengecatan Dinding & Plafon.',
                'alamat' => 'Jl. Sudirman Blok B-12, Batam',
                'status_ketersediaan' => 'tersedia',
            ]
        );

        // Teknisi 3 (Cleaning Service & Perawatan Taman)
        $userTeknisi3 = User::firstOrCreate(
            ['email' => 'teknisi3@fixora.com'],
            [
                'name' => 'Dedi Pratama',
                'phone' => '081298765433',
                'role' => 'teknisi',
                'password' => Hash::make('password'),
            ]
        );
        $petugas3 = Petugas::firstOrCreate(
            ['user_id' => $userTeknisi3->id],
            [
                'keahlian' => 'General & Deep Cleaning Rumah, Cuci Sofa/Kasur, Perawatan Taman & Landscaping.',
                'alamat' => 'Komp. Ruko Nagoya Indah Blok C-5, Batam',
                'status_ketersediaan' => 'tersedia',
            ]
        );

        // Customer Demo
        $customer = User::firstOrCreate(
            ['email' => 'customer@fixora.com'],
            [
                'name' => 'Rina Kusuma',
                'phone' => '081377889900',
                'role' => 'customer',
                'password' => Hash::make('password'),
            ]
        );

        // Alamat Customer Demo
        $address1 = Address::firstOrCreate(
            [
                'user_id' => $customer->id,
                'label' => 'Rumah Utama',
            ],
            [
                'recipient_name' => 'Rina Kusuma',
                'phone' => '081377889900',
                'address' => 'Perumahan Villa Pesona Asri Blok E2 No. 18',
                'city' => 'Kota Batam',
                'province' => 'Kepulauan Riau',
                'postal_code' => '29464',
                'is_default' => true,
            ]
        );

        $address2 = Address::firstOrCreate(
            [
                'user_id' => $customer->id,
                'label' => 'Kantor / Studio',
            ],
            [
                'recipient_name' => 'Rina Kusuma (Studio)',
                'phone' => '081377889900',
                'address' => 'Ruko Orchid Park Blok A No. 7, Batam Center',
                'city' => 'Kota Batam',
                'province' => 'Kepulauan Riau',
                'postal_code' => '29462',
                'is_default' => false,
            ]
        );

        // 2. Kategori Layanan (7 Kategori) & Layanan (~25 Layanan)
        $categoriesData = [
            [
                'nama' => 'Cleaning Service',
                'slug' => 'cleaning-service',
                'deskripsi' => 'Layanan kebersihan menyeluruh untuk rumah, apartemen, perabot sofa, kasur, dan lantai.',
                'icon' => 'sparkles',
                'layanan' => [
                    [
                        'nama' => 'General Cleaning (Pembersihan Standar)',
                        'slug' => 'general-cleaning',
                        'deskripsi' => 'Sapu, pel, pembersihan debu perabotan, dan pembersihan kamar mandi harian.',
                        'tipe_harga' => 'fixed',
                        'harga' => 120000,
                        'estimasi_durasi' => 120, // 2 jam
                    ],
                    [
                        'nama' => 'Deep Cleaning Rumah Kosong / Pindahan',
                        'slug' => 'deep-cleaning',
                        'deskripsi' => 'Pembersihan tuntas pasca renovasi atau menjelang pindahan, kerak kamar mandi & kaca.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 350000,
                        'estimasi_durasi' => 240,
                    ],
                    [
                        'nama' => 'Cuci Sofa & Kursi Makan',
                        'slug' => 'cuci-sofa',
                        'deskripsi' => 'Pembersihan sofa kain / velvet dengan metode hydro-vacuum anti tungau dan jamur.',
                        'tipe_harga' => 'fixed',
                        'harga' => 75000,
                        'estimasi_durasi' => 60,
                    ],
                    [
                        'nama' => 'Cuci Kasur / Springbed (Anti Tungau)',
                        'slug' => 'cuci-kasur',
                        'deskripsi' => 'Ekstraksi debu mendalam, pembasmian tungau kasur, dan sterilisasi anti bakteri.',
                        'tipe_harga' => 'fixed',
                        'harga' => 150000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Poles & Kristalisasi Lantai Marmer / Granit',
                        'slug' => 'poles-lantai',
                        'deskripsi' => 'Mengembalikan kilau alami lantai marmer, granit, atau keramik yang kusam.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 400000,
                        'estimasi_durasi' => 180,
                    ],
                ]
            ],
            [
                'nama' => 'Servis AC',
                'slug' => 'servis-ac',
                'deskripsi' => 'Perawatan rutin, cuci uap, pengisian freon, dan perbaikan AC mati/tidak dingin.',
                'icon' => 'air-vent',
                'layanan' => [
                    [
                        'nama' => 'Cuci AC Standar (0.5 PK - 1 PK)',
                        'slug' => 'cuci-ac-standar',
                        'deskripsi' => 'Pembersihan filter, evaporator indoor, dan kondensor outdoor agar udara sejuk higienis.',
                        'tipe_harga' => 'fixed',
                        'harga' => 75000,
                        'estimasi_durasi' => 45,
                    ],
                    [
                        'nama' => 'Cuci Besar / Overhaul AC',
                        'slug' => 'cuci-besar-ac',
                        'deskripsi' => 'Pencopotan unit indoor untuk pembersihan menyeluruh sampai ke talang belakang.',
                        'tipe_harga' => 'fixed',
                        'harga' => 180000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Tambah / Isi Ulang Freon (R32 / R410A)',
                        'slug' => 'isi-freon-ac',
                        'deskripsi' => 'Pengisian ulang freon ramah lingkungan untuk AC yang kurang dingin.',
                        'tipe_harga' => 'fixed',
                        'harga' => 150000,
                        'estimasi_durasi' => 40,
                    ],
                    [
                        'nama' => 'Perbaikan AC Bocor Air / Berisik',
                        'slug' => 'perbaikan-ac-bocor',
                        'deskripsi' => 'Mengatasi pipa drain mampet, getaran kompresor, dan kebocoran air di dalam ruangan.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 120000,
                        'estimasi_durasi' => 60,
                    ],
                    [
                        'nama' => 'Bongkar Pasang AC',
                        'slug' => 'bongkar-pasang-ac',
                        'deskripsi' => 'Jasa relokasi AC rumah lama ke tempat baru termasuk pemasangan pipa dan bracket.',
                        'tipe_harga' => 'fixed',
                        'harga' => 300000,
                        'estimasi_durasi' => 120,
                    ],
                ]
            ],
            [
                'nama' => 'Servis Listrik',
                'slug' => 'servis-listrik',
                'deskripsi' => 'Instalasi kelistrikan aman, pasang lampu, stopkontak, dan perbaikan korsleting.',
                'icon' => 'zap',
                'layanan' => [
                    [
                        'nama' => 'Pemasangan Lampu & Stopkontak Baru',
                        'slug' => 'pasang-lampu-stopkontak',
                        'deskripsi' => 'Instalasi titik lampu plafon, downlight, lampu gantung, atau penambahan colokan.',
                        'tipe_harga' => 'fixed',
                        'harga' => 60000,
                        'estimasi_durasi' => 45,
                    ],
                    [
                        'nama' => 'Perbaikan Korsleting Listrik / MCB Turun',
                        'slug' => 'perbaikan-korsleting',
                        'deskripsi' => 'Pemeriksaan jalur kabel yang bermasalah dan perbaikan sakelar/kabel terbakar.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 150000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Instalasi Panel MCB & Grounding Pengaman',
                        'slug' => 'instalasi-mcb-grounding',
                        'deskripsi' => 'Pemasangan boks sekering/MCB pembagi daya dan grounding proteksi petir.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 250000,
                        'estimasi_durasi' => 120,
                    ],
                    [
                        'nama' => 'Pemasangan Kipas Angin Gantung / Exhaust Fan',
                        'slug' => 'pasang-kipas-exhaust',
                        'deskripsi' => 'Instalasi kipas angin langit-langit (ceiling fan) dan exhaust fan kamar mandi.',
                        'tipe_harga' => 'fixed',
                        'harga' => 85000,
                        'estimasi_durasi' => 60,
                    ],
                ]
            ],
            [
                'nama' => 'Servis Pipa dan Air',
                'slug' => 'servis-pipa-air',
                'deskripsi' => 'Perbaikan keran bocor, pipa mampet, pompa air, dan instalasi pemanas air (water heater).',
                'icon' => 'droplets',
                'layanan' => [
                    [
                        'nama' => 'Ganti / Perbaikan Keran & Shower Bocor',
                        'slug' => 'perbaikan-keran-shower',
                        'deskripsi' => 'Mengatasi keran wastafel, kran dapur, shower, atau kloset yang terus menetes.',
                        'tipe_harga' => 'fixed',
                        'harga' => 65000,
                        'estimasi_durasi' => 40,
                    ],
                    [
                        'nama' => 'Pelancaran Pipa Saluran Air Mampet (Wastafel / Toilet)',
                        'slug' => 'pipa-saluran-mampet',
                        'deskripsi' => 'Menghilangkan sumbatan lemak, kotoran pipa pembuangan tanpa merusak keramik.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 180000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Pemasangan / Servis Mesin Pompa Air & Otomatis',
                        'slug' => 'servis-pompa-air',
                        'deskripsi' => 'Pemasangan pompa pendorong (booster) atau pompa sumur, ganti radar otomatis tandon.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 150000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Instalasi Water Heater Listrik / Gas',
                        'slug' => 'instalasi-water-heater',
                        'deskripsi' => 'Pemasangan unit water heater baru lengkap dengan pipa air panas & katup pengaman.',
                        'tipe_harga' => 'fixed',
                        'harga' => 200000,
                        'estimasi_durasi' => 120,
                    ],
                ]
            ],
            [
                'nama' => 'Perbaikan Rumah',
                'slug' => 'perbaikan-rumah',
                'deskripsi' => 'Tukang terampil untuk cat dinding, plafon gipsum, pasang keramik, dan atap bocor.',
                'icon' => 'home',
                'layanan' => [
                    [
                        'nama' => 'Pengecatan Dinding Interior / Eksterior',
                        'slug' => 'pengecatan-dinding',
                        'deskripsi' => 'Jasa cat tembok rapi, plamir retak rambut, dan pelapisan cat anti bocor/jamur.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 250000,
                        'estimasi_durasi' => 240,
                    ],
                    [
                        'nama' => 'Perbaikan Plafon Gypsum / PVC Jebol & Lapuk',
                        'slug' => 'perbaikan-plafon',
                        'deskripsi' => 'Mengganti lembaran gipsum yang rembes air atau patah, kompon dan cat ulang.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 200000,
                        'estimasi_durasi' => 180,
                    ],
                    [
                        'nama' => 'Pemasangan & Penggantian Keramik / Granit Lantai',
                        'slug' => 'pasang-keramik-lantai',
                        'deskripsi' => 'Mengganti keramik pecah / menggelembung (popping) atau pasang keramik baru.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 220000,
                        'estimasi_durasi' => 180,
                    ],
                    [
                        'nama' => 'Penambalan Genteng & Atap Bocor (Waterproofing)',
                        'slug' => 'atap-genteng-bocor',
                        'deskripsi' => 'Melacak titik bocor pada talang jurai, bubungan atap, dan pelapisan waterproofing.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 250000,
                        'estimasi_durasi' => 150,
                    ],
                ]
            ],
            [
                'nama' => 'Perakitan dan Pemasangan',
                'slug' => 'perakitan-pemasangan',
                'deskripsi' => 'Perakitan lemari furnitur, bracket dinding TV, rak gantung, rel gorden, dan kunci pintu.',
                'icon' => 'wrench',
                'layanan' => [
                    [
                        'nama' => 'Perakitan Lemari & Furnitur Knockdown (IKEA/Informa)',
                        'slug' => 'perakitan-furnitur',
                        'deskripsi' => 'Merakit lemari pakaian, meja kerja, dipan tempat tidur dari paket kemasan box.',
                        'tipe_harga' => 'fixed',
                        'harga' => 125000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Pemasangan Bracket TV Dinding & Soundbar',
                        'slug' => 'pasang-bracket-tv',
                        'deskripsi' => 'Bor dinding presisi dengan waterpass untuk TV ukuran 32 hingga 75 inch.',
                        'tipe_harga' => 'fixed',
                        'harga' => 85000,
                        'estimasi_durasi' => 45,
                    ],
                    [
                        'nama' => 'Pemasangan Batang Gorden / Roller Blind',
                        'slug' => 'pasang-rel-gorden',
                        'deskripsi' => 'Instalasi rel gorden jendela, tirai minimalis, krey kayu atau roller blind.',
                        'tipe_harga' => 'fixed',
                        'harga' => 50000,
                        'estimasi_durasi' => 30,
                    ],
                    [
                        'nama' => 'Ganti Kunci Pintu Rumah / Handle & Grendel',
                        'slug' => 'ganti-kunci-handle-pintu',
                        'deskripsi' => 'Pergantian silinder kunci macet, mortise lock, atau pasang smart digital lock.',
                        'tipe_harga' => 'fixed',
                        'harga' => 70000,
                        'estimasi_durasi' => 45,
                    ],
                ]
            ],
            [
                'nama' => 'Perawatan Taman',
                'slug' => 'perawatan-taman',
                'deskripsi' => 'Potong rumput rapi, pemangkasan dahan pohon, pemupukan tanaman, dan tata taman.',
                'icon' => 'tree-pine',
                'layanan' => [
                    [
                        'nama' => 'Pemotongan Rumput Halaman (Mesin Potong)',
                        'slug' => 'potong-rumput-halaman',
                        'deskripsi' => 'Pembersihan dan babat rumput liar / gajah mini agar halaman depan rapi.',
                        'tipe_harga' => 'fixed',
                        'harga' => 100000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Pemangkasan Dahan Tanaman & Bentuk Bonsai/Pohon',
                        'slug' => 'pangkas-tanaman-dahan',
                        'deskripsi' => 'Merapikan semak pagar hidup, pangkas ranting pohon rindang yang membahayakan kabel.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 150000,
                        'estimasi_durasi' => 90,
                    ],
                    [
                        'nama' => 'Pemupukan, Penyiangan Gulma & Semprot Hama',
                        'slug' => 'pemupukan-semprot-hama',
                        'deskripsi' => 'Perawatan nutrisi tanah tanaman hias dan penyemprotan insektisida organik.',
                        'tipe_harga' => 'fixed',
                        'harga' => 90000,
                        'estimasi_durasi' => 60,
                    ],
                    [
                        'nama' => 'Desain / Renovasi Taman Rumah Minimalis',
                        'slug' => 'renovasi-taman-minimalis',
                        'deskripsi' => 'Penataan ulang batu koral, rumput baru, pot tanaman estetik, dan lampu taman.',
                        'tipe_harga' => 'estimasi',
                        'harga' => 500000,
                        'estimasi_durasi' => 300,
                    ],
                ]
            ],
        ];

        $allLayananModels = [];

        foreach ($categoriesData as $cat) {
            $kategori = KategoriLayanan::firstOrCreate(
                ['slug' => $cat['slug']],
                [
                    'nama_kategori' => $cat['nama'],
                    'deskripsi' => $cat['deskripsi'],
                    'icon' => $cat['icon'],
                    'status' => true,
                ]
            );

            foreach ($cat['layanan'] as $item) {
                $createdLayanan = Layanan::firstOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'kategori_id' => $kategori->id,
                        'nama_layanan' => $item['nama'],
                        'deskripsi' => $item['deskripsi'],
                        'deskripsi_lengkap' => $item['deskripsi'] . ' Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.',
                        'tipe_harga' => $item['tipe_harga'],
                        'harga' => $item['harga'],
                        'estimasi_durasi' => $item['estimasi_durasi'],
                        'status' => true,
                    ]
                );
                $allLayananModels[$item['slug']] = $createdLayanan;
            }
        }

        // 3. Sample Data Booking untuk Demo Lengkap
        // Booking 1: Selesai dengan Pembayaran Transfer Bank & Ulasan Bintang 5
        $booking1 = Booking::firstOrCreate(
            ['kode_booking' => 'FIX-202611-001'],
            [
                'user_id' => $customer->id,
                'address_id' => $address1->id,
                'nama_penerima' => $address1->recipient_name,
                'telepon' => $address1->phone,
                'alamat' => $address1->address,
                'kota' => $address1->city,
                'provinsi' => $address1->province,
                'kode_pos' => $address1->postal_code,
                'tanggal_booking' => now()->subDays(3)->format('Y-m-d'),
                'jam_booking' => '09:00:00',
                'total_harga' => 225000, // 2x Cuci AC + 1x Ganti Keran
                'status' => 'completed',
                'catatan' => 'Mohon teknisi membawa tangga lipat untuk unit AC di lantai 2.',
            ]
        );

        if ($booking1->wasRecentlyCreated || $booking1->details()->count() === 0) {
            // Details
            DetailBooking::create([
                'booking_id' => $booking1->id,
                'layanan_id' => $allLayananModels['cuci-ac-standar']->id,
                'nama_layanan' => $allLayananModels['cuci-ac-standar']->nama_layanan,
                'jumlah' => 2,
                'tipe_harga' => 'tetap',
                'harga_satuan' => 75000,
                'harga_penawaran' => null,
                'subtotal' => 150000,
                'catatan' => '2 unit kamar tidur',
            ]);

            DetailBooking::create([
                'booking_id' => $booking1->id,
                'layanan_id' => $allLayananModels['perbaikan-keran-shower']->id,
                'nama_layanan' => $allLayananModels['perbaikan-keran-shower']->nama_layanan,
                'jumlah' => 1,
                'tipe_harga' => 'tetap',
                'harga_satuan' => 75000,
                'harga_penawaran' => null,
                'subtotal' => 75000,
                'catatan' => 'Keran dapur menetes terus',
            ]);

            // Penugasan
            Penugasan::create([
                'booking_id' => $booking1->id,
                'petugas_id' => $petugas1->id,
                'ditugaskan_oleh' => $admin->id,
                'tanggal_penugasan' => now()->subDays(3)->setTime(8, 0),
                'status_tugas' => 'selesai',
                'catatan_admin' => 'Tugaskan Pak Budi, pelanggan minta jam 9 tepat.',
                'catatan_petugas' => 'Pekerjaan cuci AC dan perbaikan keran telah tuntas. Tekanan freon stabil.',
                'waktu_mulai' => now()->subDays(3)->setTime(9, 10),
                'waktu_selesai' => now()->subDays(3)->setTime(11, 0),
            ]);

            // Pembayaran
            Pembayaran::create([
                'booking_id' => $booking1->id,
                'user_id' => $customer->id,
                'kode_pembayaran' => 'PAY-202611-001',
                'metode_pembayaran' => 'transfer_bank',
                'nama_bank' => 'BCA',
                'nomor_rekening_pengirim' => '8210984421',
                'nama_pengirim' => 'Rina Kusuma',
                'jumlah_bayar' => 225000,
                'status_pembayaran' => 'lunas',
                'diverifikasi_oleh' => $admin->id,
                'waktu_pembayaran' => now()->subDays(3)->setTime(8, 30),
                'waktu_verifikasi' => now()->subDays(3)->setTime(8, 45),
                'catatan' => 'Pembayaran terverifikasi lunas.',
            ]);

            // Ulasan
            Ulasan::create([
                'booking_id' => $booking1->id,
                'user_id' => $customer->id,
                'petugas_id' => $petugas1->id,
                'rating' => 5,
                'komentar' => 'Sangat puas! Teknisi Pak Budi datang tepat waktu, kerjanya rapi dan AC sekarang dingin seperti baru. Sangat direkomendasikan!',
                'balasan_admin' => 'Terima kasih banyak Bu Rina! Senang bisa melayani Anda.',
            ]);

            // Logs
            BookingStatusLog::create([
                'booking_id' => $booking1->id,
                'user_id' => $customer->id,
                'status_sebelumnya' => null,
                'status_terbaru' => 'pending',
                'keterangan' => 'Booking baru dibuat oleh customer',
            ]);
            BookingStatusLog::create([
                'booking_id' => $booking1->id,
                'user_id' => $admin->id,
                'status_sebelumnya' => 'pending',
                'status_terbaru' => 'confirmed',
                'keterangan' => 'Booking dikonfirmasi & pembayaran diverifikasi',
            ]);
            BookingStatusLog::create([
                'booking_id' => $booking1->id,
                'user_id' => $admin->id,
                'status_sebelumnya' => 'confirmed',
                'status_terbaru' => 'assigned',
                'keterangan' => 'Teknisi Budi Santoso ditugaskan',
            ]);
            BookingStatusLog::create([
                'booking_id' => $booking1->id,
                'user_id' => $userTeknisi1->id,
                'status_sebelumnya' => 'assigned',
                'status_terbaru' => 'in_progress',
                'keterangan' => 'Teknisi tiba di lokasi dan memulai pengerjaan',
            ]);
            BookingStatusLog::create([
                'booking_id' => $booking1->id,
                'user_id' => $userTeknisi1->id,
                'status_sebelumnya' => 'in_progress',
                'status_terbaru' => 'completed',
                'keterangan' => 'Pekerjaan selesai dilaksanakan',
            ]);
        }

        // Booking 2: Sedang Dikerjakan (In Progress)
        $booking2 = Booking::firstOrCreate(
            ['kode_booking' => 'FIX-202611-002'],
            [
                'user_id' => $customer->id,
                'address_id' => $address1->id,
                'nama_penerima' => $address1->recipient_name,
                'telepon' => $address1->phone,
                'alamat' => $address1->address,
                'kota' => $address1->city,
                'provinsi' => $address1->province,
                'kode_pos' => $address1->postal_code,
                'tanggal_booking' => now()->format('Y-m-d'),
                'jam_booking' => '14:00:00',
                'total_harga' => 100000, // Potong rumput
                'status' => 'in_progress',
                'catatan' => 'Halaman belakang ada anjing kecil, nanti diamankan dulu.',
            ]
        );

        if ($booking2->wasRecentlyCreated || $booking2->details()->count() === 0) {
            DetailBooking::create([
                'booking_id' => $booking2->id,
                'layanan_id' => $allLayananModels['potong-rumput-halaman']->id,
                'nama_layanan' => $allLayananModels['potong-rumput-halaman']->nama_layanan,
                'jumlah' => 1,
                'tipe_harga' => 'tetap',
                'harga_satuan' => 100000,
                'subtotal' => 100000,
                'catatan' => 'Potong rapi sampai pinggir pagar',
            ]);

            Penugasan::create([
                'booking_id' => $booking2->id,
                'petugas_id' => $petugas3->id,
                'ditugaskan_oleh' => $admin->id,
                'tanggal_penugasan' => now()->setTime(13, 0),
                'status_tugas' => 'sedang_dikerjakan',
                'catatan_admin' => 'Pastikan membawa kantong sampah daun.',
                'catatan_petugas' => 'Sudah mulai potong rumput bagian depan.',
                'waktu_mulai' => now()->setTime(14, 5),
            ]);

            Pembayaran::create([
                'booking_id' => $booking2->id,
                'user_id' => $customer->id,
                'kode_pembayaran' => 'PAY-202611-002',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 100000,
                'status_pembayaran' => 'menunggu_pembayaran', // Dibayar tunai saat selesai
                'catatan' => 'Bayar tunai kepada teknisi setelah selesai.',
            ]);

            BookingStatusLog::create([
                'booking_id' => $booking2->id,
                'user_id' => $customer->id,
                'status_sebelumnya' => null,
                'status_terbaru' => 'pending',
                'keterangan' => 'Booking potong rumput diajukan',
            ]);
            BookingStatusLog::create([
                'booking_id' => $booking2->id,
                'user_id' => $admin->id,
                'status_sebelumnya' => 'pending',
                'status_terbaru' => 'assigned',
                'keterangan' => 'Dikonfirmasi dengan opsi bayar tunai dan ditugaskan ke Dedi Pratama',
            ]);
            BookingStatusLog::create([
                'booking_id' => $booking2->id,
                'user_id' => $userTeknisi3->id,
                'status_sebelumnya' => 'assigned',
                'status_terbaru' => 'in_progress',
                'keterangan' => 'Teknisi tiba dan memulai pengerjaan',
            ]);
        }

        // Booking 3: Layanan Estimasi (waiting_quote_approval)
        $booking3 = Booking::firstOrCreate(
            ['kode_booking' => 'FIX-202611-003'],
            [
                'user_id' => $customer->id,
                'address_id' => $address2->id,
                'nama_penerima' => $address2->recipient_name,
                'telepon' => $address2->phone,
                'alamat' => $address2->address,
                'kota' => $address2->city,
                'provinsi' => $address2->province,
                'kode_pos' => $address2->postal_code,
                'tanggal_booking' => now()->addDays(2)->format('Y-m-d'),
                'jam_booking' => '10:00:00',
                'total_harga' => 450000, // Admin sudah menawar harga estimasi
                'status' => 'waiting_quote_approval',
                'catatan' => 'Dinding ruang studio studio ada rembesan air dan cat mengelupas sekitar 2x3 meter.',
            ]
        );

        if ($booking3->wasRecentlyCreated || $booking3->details()->count() === 0) {
            DetailBooking::create([
                'booking_id' => $booking3->id,
                'layanan_id' => $allLayananModels['pengecatan-dinding']->id,
                'nama_layanan' => $allLayananModels['pengecatan-dinding']->nama_layanan,
                'jumlah' => 1,
                'tipe_harga' => 'estimasi',
                'harga_satuan' => 250000,
                'harga_penawaran' => 450000,
                'subtotal' => 450000,
                'catatan' => 'Termasuk plamir anti jamur dan 2 lapis cat Nippon Paint',
            ]);

            BookingStatusLog::create([
                'booking_id' => $booking3->id,
                'user_id' => $customer->id,
                'status_sebelumnya' => null,
                'status_terbaru' => 'pending',
                'keterangan' => 'Booking layanan estimasi dibuat',
            ]);
            BookingStatusLog::create([
                'booking_id' => $booking3->id,
                'user_id' => $admin->id,
                'status_sebelumnya' => 'pending',
                'status_terbaru' => 'waiting_quote_approval',
                'keterangan' => 'Admin menetapkan estimasi penawaran harga Rp 450.000 menunggu persetujuan pelanggan',
            ]);
        }
    }
}
