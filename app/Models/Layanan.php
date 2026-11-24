<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';

    protected $fillable = [
        'kategori_id',
        'nama_layanan',
        'slug',
        'deskripsi',
        'deskripsi_lengkap',
        'tipe_harga', // 'fixed' atau 'estimasi'
        'harga',
        'estimasi_durasi',
        'foto',
        'status',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'estimasi_durasi' => 'integer',
        'status' => 'boolean',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->nama_layanan);
            }
        });
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriLayanan::class, 'kategori_id');
    }

    public function detailBookings(): HasMany
    {
        return $this->hasMany(DetailBooking::class, 'layanan_id');
    }
}
