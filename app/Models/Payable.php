<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payable extends Model
{
    use HasFactory;

    protected $fillable = [
        'ref_type',
        'ref_id',
        'pihak_type',
        'pihak_id',
        'tanggal',
        'total',
        'terbayar',
        'sisa',
        'status',
        'jatuh_tempo',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total' => 'decimal:2',
        'terbayar' => 'decimal:2',
        'sisa' => 'decimal:2',
        'jatuh_tempo' => 'date',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'ref_id')
            ->where('ref_type', 'payable');
    }

    // Dynamic relation untuk pihak (petani/supplier)
    public function pihak()
    {
        if ($this->pihak_type === 'petani') {
            return $this->belongsTo(Petani::class, 'pihak_id');
        }

        return $this->belongsTo(Supplier::class, 'pihak_id');
    }
}
