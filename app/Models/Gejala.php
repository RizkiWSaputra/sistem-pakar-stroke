<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gejala extends Model
{
    protected $table = 'gejalas';

    protected $fillable = [
        'kode_gejala',
        'nama_gejala',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function aturanDetails(): HasMany
    {
        return $this->hasMany(
            AturanDetail::class,
            'gejala_id'
        );
    }

    public function konsultasiDetails(): HasMany
    {
        return $this->hasMany(
            KonsultasiDetail::class,
            'gejala_id'
        );
    }
}
