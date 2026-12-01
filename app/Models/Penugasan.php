<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penugasan extends Model
{
    use HasFactory;

    protected $table = 'penugasan';

    protected $fillable = [
        'booking_id',
        'petugas_id',
        'ditugaskan_oleh',
        'tanggal_penugasan',
        'status_tugas', // 'ditugaskan', 'diterima', 'menuju_lokasi', 'sedang_dikerjakan', 'selesai', 'dibatalkan'
        'catatan_admin',
        'catatan_petugas',
        'waktu_mulai',
        'waktu_selesai',
    ];

    protected $casts = [
        'tanggal_penugasan' => 'datetime',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    /**
     * Urutan progres tugas teknisi (tidak dapat dibalik mundur).
     */
    public const STATUS_ORDER = [
        'ditugaskan' => 0,
        'diterima' => 1,
        'menuju_lokasi' => 2,
        'sedang_dikerjakan' => 3,
        'selesai' => 4,
    ];

    public const STATUS_LABELS = [
        'ditugaskan' => 'Baru Ditugaskan',
        'diterima' => 'Tugas Diterima',
        'menuju_lokasi' => 'Menuju Lokasi',
        'sedang_dikerjakan' => 'Sedang Dikerjakan',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public static function stepRank(string $status): int
    {
        return self::STATUS_ORDER[$status] ?? -1;
    }

    /**
     * Pastikan progres hanya maju atau tetap pada tahap saat ini, dan terkunci jika selesai/dibatalkan.
     */
    public function canTransitionTo(string $targetStatus): bool
    {
        if (in_array($this->status_tugas, ['selesai', 'dibatalkan'], true)) {
            return false;
        }

        $currentRank = self::stepRank($this->status_tugas);
        $targetRank = self::stepRank($targetStatus);

        if ($currentRank === -1 || $targetRank === -1) {
            return false;
        }

        return $targetRank >= $currentRank;
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditugaskan_oleh');
    }
}
