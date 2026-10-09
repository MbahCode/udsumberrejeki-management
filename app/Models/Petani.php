<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Petani extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'alamat',
        'no_hp',
        'status',
    ];

    public function krosokHarvests(): HasMany
    {
        return $this->hasMany(KrosokHarvest::class);
    }

    public function payables(): HasMany
    {
        return $this->hasMany(Payable::class, 'pihak_id')
            ->where('pihak_type', 'petani');
    }
}
