<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilKonsultasi extends Model
{
    protected $table = 'hasil_konsultasis';

    protected $fillable = [
        'konsultasi_id',
        'kesimpulan_id',
        'nilai_cf',
        'rekomendasi',
        'perlu_penanganan_darurat',
    ];

    protected $casts = [
        'nilai_cf' => 'decimal:4',
        'perlu_penanganan_darurat' => 'boolean',
    ];

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(
            Konsultasi::class,
            'konsultasi_id'
        );
    }

    public function kesimpulan(): BelongsTo
    {
        return $this->belongsTo(
            Kesimpulan::class,
            'kesimpulan_id'
        );
    }
}

