<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'alamat',
        'kontak',
        'npwp',
        'status',
    ];

    public function krosokPurchases(): HasMany
    {
        return $this->hasMany(KrosokPurchase::class);
    }

    public function payables(): HasMany
    {
        return $this->hasMany(Payable::class, 'pihak_id')
            ->where('pihak_type', 'supplier');
    }
}
