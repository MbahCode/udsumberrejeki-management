<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'product_id',
        'tipe',
        'ref_type',
        'ref_id',
        'qty_masuk',
        'qty_keluar',
        'saldo_qty',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'qty_masuk' => 'integer',
        'qty_keluar' => 'integer',
        'saldo_qty' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
