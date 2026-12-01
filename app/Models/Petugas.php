<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Petugas extends Model
{
    use HasFactory;

    protected $table = 'petugas';

    protected $fillable = [
        'user_id',
        'keahlian',
        'alamat',
        'status_ketersediaan', // 'tersedia', 'sibuk', 'tidak_aktif'
        'persentase_komisi',
    ];

    protected $casts = [
        'persentase_komisi' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class, 'petugas_id');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'petugas_id');
    }
}
