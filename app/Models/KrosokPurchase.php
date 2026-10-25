<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class KrosokPurchase extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'tanggal',
        'no_nota',
        'qty_kg',
        'qty_zak',
        'harga_per_kg',
        'harga_per_zak',
        'total_harga',
        'metode_bayar',
        'status_bayar',
        'terbayar',
        'sisa_bayar',
        'jatuh_tempo',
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
        'jatuh_tempo' => 'date',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payable(): HasOne
    {
        return $this->hasOne(Payable::class, 'ref_id')
            ->where('ref_type', 'krosok_purchase');
    }
}
