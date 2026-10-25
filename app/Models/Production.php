<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Production extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_batch',
        'tanggal_produksi',
        'total_kg_pakai',
        'hasil_kotak_pcs',
        'hasil_halus_ball',
        'hasil_zak',
        'susut_kg',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_produksi' => 'date',
        'total_kg_pakai' => 'decimal:2',
        'hasil_kotak_pcs' => 'integer',
        'hasil_halus_ball' => 'integer',
        'hasil_zak' => 'integer',
        'susut_kg' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function krosokItems(): HasMany
    {
        return $this->hasMany(ProductionKrosokItem::class);
    }

    public function outputs(): HasMany
    {
        return $this->hasMany(ProductionOutput::class);
    }
}
