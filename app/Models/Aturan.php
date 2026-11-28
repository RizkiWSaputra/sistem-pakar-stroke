<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aturan extends Model
{
    protected $table = 'aturans';

    protected $fillable = [
        'kode_aturan',
        'kesimpulan_id',
        'operator',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function kesimpulan(): BelongsTo
    {
        return $this->belongsTo(
            Kesimpulan::class,
            'kesimpulan_id'
        );
    }

    public function aturanDetails(): HasMany
    {
        return $this->hasMany(
            AturanDetail::class,
            'aturan_id'
        );
    }

    public function details()
    {
    return $this->hasMany(
        \App\Models\AturanDetail::class,
        'aturan_id'
    );
}
}
