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
