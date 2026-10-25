<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_invoice',
        'tanggal',
        'customer_id',
        'sales_user_id',
        'subtotal',
        'diskon',
        'total',
        'metode_bayar',
        'dp_jumlah',
        'sisa_bayar',
        'status_bayar',
        'jatuh_tempo',
        'catatan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total' => 'decimal:2',
        'dp_jumlah' => 'decimal:2',
        'sisa_bayar' => 'decimal:2',
        'jatuh_tempo' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function salesUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function receivable(): HasOne
    {
        return $this->hasOne(Receivable::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'ref_id')
            ->where('ref_type', 'sale');
    }
}
