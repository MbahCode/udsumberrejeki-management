<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KrosokStockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'tipe',
        'keterangan',
        'ref_type',
        'ref_id',
        'qty_kg_masuk',
        'qty_kg_keluar',
        'saldo_kg',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'qty_kg_masuk' => 'decimal:2',
        'qty_kg_keluar' => 'decimal:2',
        'saldo_kg' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
