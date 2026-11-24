<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBooking extends Model
{
    use HasFactory;

    protected $table = 'detail_booking';

    protected $fillable = [
        'booking_id',
        'layanan_id',
        'nama_layanan',
        'jumlah',
        'tipe_harga', // 'tetap', 'estimasi'
        'harga_satuan',
        'harga_penawaran',
        'subtotal',
        'catatan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'harga_penawaran' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }
}
