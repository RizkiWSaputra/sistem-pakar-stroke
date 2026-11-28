<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AturanDetail extends Model
{
    protected $table = 'aturan_details';

    protected $fillable = [
        'aturan_id',
        'gejala_id',
        'cf_pakar',
    ];

    protected $casts = [
        'cf_pakar' => 'decimal:4',
    ];

    public function aturan(): BelongsTo
    {
        return $this->belongsTo(
            Aturan::class,
            'aturan_id'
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