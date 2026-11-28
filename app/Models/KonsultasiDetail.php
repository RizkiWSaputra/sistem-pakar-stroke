<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiDetail extends Model
{
    protected $table = 'konsultasi_details';

    protected $fillable = [
        'konsultasi_id',
        'gejala_id',
        'jawaban',
        'cf_user',
    ];

    protected $casts = [
        'jawaban' => 'boolean',
        'cf_user' => 'decimal:4',
    ];

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(
            Konsultasi::class,
            'konsultasi_id'
        );
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(
            Gejala::class,
            'gejala_id'
        );
    }
}