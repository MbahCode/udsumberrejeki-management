<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class KrosokHarvest extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'petani_id',
        'tanggal',
        'qty_kg',
        'qty_zak',
        'harga_per_kg',
        'harga_per_zak',
        'total_harga',
        'status_bayar',
        'terbayar',
        'sisa_bayar',
        'catatan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'qty_kg' => 'decimal:2',
        'qty_zak' => 'integer',
        'harga_per_kg' => 'decimal:2',
        'harga_per_zak' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'terbayar' => 'decimal:2',
        'sisa_bayar' => 'decimal:2',
    ];

    public function petani(): BelongsTo
    {
        return $this->belongsTo(Petani::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function productionKrosokItems(): HasMany
    {
        return $this->hasMany(ProductionKrosokItem::class, 'source_id')
            ->where('source_type', 'harvest');
    }

    public function payable(): HasOne
    {
        return $this->hasOne(Payable::class, 'ref_id')
            ->where('ref_type', 'krosok_harvest');
    }
}
