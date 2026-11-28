<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $table = 'konsultasis';

    protected $fillable = [
        'user_id',
        'tanggal_konsultasi',
        'status',
    ];

    protected $casts = [
        'tanggal_konsultasi' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function konsultasiDetails(): HasMany
    {
        return $this->hasMany(
            KonsultasiDetail::class,
            'konsultasi_id'
        );
    }

    public function hasilKonsultasis(): HasMany
    {
        return $this->hasMany(
            HasilKonsultasi::class,
            'konsultasi_id'
        );
    }
}