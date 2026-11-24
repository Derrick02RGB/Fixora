<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Booking;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FixoraSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_fixora_booking_and_management_workflow(): void
    {
        // 1. Create Users
        $admin = User::create([
            'name' => 'Admin Fixora',
            'email' => 'admin@fixora.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $teknisiUser = User::create([
            'name' => 'Budi Teknisi',
            'email' => 'teknisi@fixora.com',
            'role' => 'teknisi',
            'password' => bcrypt('password'),
        ]);

        $petugas = Petugas::create([
            'user_id' => $teknisiUser->id,
            'keahlian' => 'Servis AC & Listrik',
            'status_ketersediaan' => 'tersedia',
        ]);

        $customer = User::create([
            'name' => 'Rina Pelanggan',
            'email' => 'customer@fixora.com',
            'phone' => '08123456789',
            'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        // 2. Create Category & Services
        $kategori = KategoriLayanan::create([
            'nama_kategori' => 'Servis AC',
            'slug' => 'servis-ac',
            'status' => true,
        ]);

        $layananFixed = Layanan::create([
            'kategori_id' => $kategori->id,
            'nama_layanan' => 'Cuci AC Standar',
            'slug' => 'cuci-ac-standar',
            'tipe_harga' => 'fixed',
            'harga' => 75000,
            'status' => true,
        ]);

        $layananEstimasi = Layanan::create([
            'kategori_id' => $kategori->id,
            'nama_layanan' => 'Perbaikan AC Bocor',
            'slug' => 'perbaikan-ac-bocor',
            'tipe_harga' => 'estimasi',
            'harga' => 120000,
            'status' => true,
        ]);

        // 3. Customer submits Multi-Service Booking
        $response = $this->actingAs($customer)->post(route('customer.booking.store'), [
            'address_choice' => 'new',
            'nama_penerima' => 'Rina Pelanggan',
            'telepon' => '08123456789',
            'alamat' => 'Perumahan Villa Asri Blok C-10',
            'kota' => 'Kota Batam',
            'provinsi' => 'Kepulauan Riau',
            'kode_pos' => '29464',
            'tanggal_booking' => now()->addDay()->format('Y-m-d'),
            'jam_booking' => '10:00:00',
            'catatan' => 'Unit ada di lantai 2',
            'services' => [
                ['id' => $layananFixed->id, 'qty' => 2, 'catatan' => 'Kamar depan dan belakang'],
                ['id' => $layananEstimasi->id, 'qty' => 1, 'catatan' => 'Air menetes ke kasur'],
            ],
        ]);

        $this->assertDatabaseHas('booking', [
            'user_id' => $customer->id,
            'nama_penerima' => 'Rina Pelanggan',
            'status' => 'pending',
        ]);

        $booking = Booking::where('user_id', $customer->id)->first();
        $this->assertEquals(2, $booking->details()->count());
        $response->assertRedirect(route('customer.booking.show', $booking->id));

        // 4. Admin reviews and sets quote for estimasi item
        $estDetail = $booking->details()->where('tipe_harga', 'estimasi')->first();
        $this->actingAs($admin)->post(route('admin.booking.quote', $booking->id), [
            'quotes' => [
                $estDetail->id => [
                    'detail_id' => $estDetail->id,
                    'harga_penawaran' => 150000,
                    'catatan' => 'Perlu penggantian selang drain',
                ]
            ]
        ]);

        $booking->refresh();
        $this->assertEquals('waiting_quote_approval', $booking->status);
        $this->assertEquals(300000, (float)$booking->total_harga); // 2x75k + 150k = 300k

        // 5. Customer approves quote
        $this->actingAs($customer)->post(route('customer.booking.approve_quote', $booking->id));
        $booking->refresh();
        $this->assertEquals('confirmed', $booking->status);

        // 6. Customer chooses cash payment (or bank transfer)
        $this->actingAs($customer)->post(route('customer.booking.pay', $booking->id), [
            'metode_pembayaran' => 'tunai',
        ]);

        $this->assertDatabaseHas('pembayaran', [
            'booking_id' => $booking->id,
            'metode_pembayaran' => 'tunai',
        ]);

        // 7. Admin assigns technician
        $this->actingAs($admin)->post(route('admin.booking.assign', $booking->id), [
            'petugas_id' => $petugas->id,
            'catatan_admin' => 'Bawa tangga lipat dan selang pembuangan baru.',
        ]);

        $booking->refresh();
        $this->assertEquals('assigned', $booking->status);
        $this->assertDatabaseHas('penugasan', [
            'booking_id' => $booking->id,
            'petugas_id' => $petugas->id,
            'status_tugas' => 'ditugaskan',
        ]);

        // 8. Technician advances task status: diterima -> menuju_lokasi -> sedang_dikerjakan -> selesai
        $penugasan = $booking->penugasan;

        $this->actingAs($teknisiUser)->post(route('teknisi.task.update_status', $penugasan->id), [
            'status_tugas' => 'diterima',
        ]);
        $penugasan->refresh();
        $this->assertEquals('diterima', $penugasan->status_tugas);

        $this->actingAs($teknisiUser)->post(route('teknisi.task.update_status', $penugasan->id), [
            'status_tugas' => 'sedang_dikerjakan',
        ]);
        $penugasan->refresh();
        $booking->refresh();
        $this->assertEquals('sedang_dikerjakan', $penugasan->status_tugas);
        $this->assertEquals('in_progress', $booking->status);

        $this->actingAs($teknisiUser)->post(route('teknisi.task.update_status', $penugasan->id), [
            'status_tugas' => 'selesai',
            'catatan_petugas' => 'Semua pekerjaan selesai, kebocoran teratasi.',
            'cash_collected' => 1,
        ]);
        $penugasan->refresh();
        $booking->refresh();
        $this->assertEquals('selesai', $penugasan->status_tugas);
        $this->assertEquals('completed', $booking->status);

        // Check cash payment marked as lunas
        $this->assertDatabaseHas('pembayaran', [
            'booking_id' => $booking->id,
            'status_pembayaran' => 'lunas',
        ]);

        // 9. Customer submits review & rating
        $this->actingAs($customer)->post(route('customer.booking.review', $booking->id), [
            'rating' => 5,
            'komentar' => 'Pekerjaan sangat memuaskan, teknisi ramah dan tepat waktu!',
        ]);

        $this->assertDatabaseHas('ulasan', [
            'booking_id' => $booking->id,
            'rating' => 5,
        ]);

        // 10. Admin views and prints invoice
        $invoiceRes = $this->actingAs($admin)->get(route('admin.booking.invoice', $booking->id));
        $invoiceRes->assertStatus(200);

        // 11. Admin views and prints report
        $laporanIndexRes = $this->actingAs($admin)->get(route('admin.laporan.index'));
        $laporanIndexRes->assertStatus(200);

        // Also create a booking without assignment to ensure nullsafe navigation works
        Booking::create([
            'kode_booking' => 'FX-UNASSIGNED',
            'user_id' => $customer->id,
            'nama_penerima' => 'Unassigned Tester',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Uji Coba',
            'kota' => 'Batam',
            'provinsi' => 'Kepri',
            'kode_pos' => '29432',
            'tanggal_booking' => now()->format('Y-m-d'),
            'jam_booking' => '10:00',
            'total_harga' => 50000,
            'status' => 'pending',
        ]);

        $laporanUnassignedRes = $this->actingAs($admin)->get(route('admin.laporan.index'));
        $laporanUnassignedRes->assertStatus(200);

        $reportRes = $this->actingAs($admin)->get(route('admin.laporan.print'));
        $reportRes->assertStatus(200);

        // 12. Admin views customer list & customer detail
        $pelangganIndexRes = $this->actingAs($admin)->get(route('admin.pelanggan.index'));
        $pelangganIndexRes->assertStatus(200);
        $pelangganIndexRes->assertSee($customer->name);

        $pelangganShowRes = $this->actingAs($admin)->get(route('admin.pelanggan.show', $customer->id));
        $pelangganShowRes->assertStatus(200);
        $pelangganShowRes->assertSee($customer->email);
    }
}
