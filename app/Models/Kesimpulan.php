<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kesimpulan extends Model
{
    protected $table = 'kesimpulans';

    protected $fillable = [
        'kode_kesimpulan',
        'nama_kesimpulan',
        'deskripsi',
        'rekomendasi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function aturans(): HasMany
    {
        return $this->hasMany(
            Aturan::class,
            'kesimpulan_id'
        );
    }

    public function hasilKonsultasis(): HasMany
    {
        return $this->hasMany(
            HasilKonsultasi::class,
            'kesimpulan_id'
        );
    }
}
