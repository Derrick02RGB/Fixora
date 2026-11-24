<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'booking_id',
        'user_id',
        'kode_pembayaran',
        'metode_pembayaran', // 'transfer_bank', 'tunai'
        'nama_bank',
        'nomor_rekening_pengirim',
        'nama_pengirim',
        'bukti_transfer',
        'jumlah_bayar',
        'status_pembayaran', // 'menunggu_pembayaran', 'menunggu_verifikasi', 'lunas', 'ditolak'
        'diverifikasi_oleh',
        'waktu_pembayaran',
        'waktu_verifikasi',
        'catatan',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'waktu_pembayaran' => 'datetime',
        'waktu_verifikasi' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
