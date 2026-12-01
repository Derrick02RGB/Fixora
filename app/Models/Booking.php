<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'booking';

    protected $fillable = [
        'kode_booking',
        'user_id',
        'address_id',
        'nama_penerima',
        'telepon',
        'alamat',
        'kota',
        'provinsi',
        'kode_pos',
        'tanggal_booking',
        'jam_booking',
        'total_harga',
        'status', // pending, waiting_quote_approval, confirmed, assigned, in_progress, completed, rejected, cancelled
        'catatan',
    ];

    protected $casts = [
        'tanggal_booking' => 'date',
        'total_harga' => 'decimal:2',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Pending',
        'waiting_quote_approval' => 'Menunggu Persetujuan Harga',
        'confirmed' => 'Dikonfirmasi',
        'assigned' => 'Teknisi Ditugaskan',
        'in_progress' => 'Dalam Pengerjaan',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailBooking::class, 'booking_id');
    }

    public function penugasan(): HasOne
    {
        return $this->hasOne(Penugasan::class, 'booking_id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'booking_id');
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class, 'booking_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(BookingStatusLog::class, 'booking_id');
    }

    // Helper to check if any item is 'estimasi'
    public function hasEstimasiItems(): bool
    {
        return $this->details()->where('tipe_harga', 'estimasi')->exists();
    }
}
