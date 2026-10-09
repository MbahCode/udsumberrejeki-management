<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionKrosokItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_id',
        'source_type',
        'source_id',
        'qty_kg_dipakai',
    ];

    protected $casts = [
        'qty_kg_dipakai' => 'decimal:2',
    ];

    public function production(): BelongsTo
    {
        return $this->belongsTo(Production::class);
    }

    // Polymorphic relation untuk harvest atau purchase
    public function source()
    {
        if ($this->source_type === 'harvest') {
            return $this->belongsTo(KrosokHarvest::class, 'source_id');
        }

        return $this->belongsTo(KrosokPurchase::class, 'source_id');
    }
}
