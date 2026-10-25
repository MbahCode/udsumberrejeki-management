<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasAttachments, HasFactory;

    protected $fillable = [
        'ref_type',
        'ref_id',
        'pihak_type',
        'pihak_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode',
        'no_bukti',
        'bukti_nota_path',
        'bukti_bayar_path',
        'screenshot_transfer_path',
        'diterima_oleh',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jumlah_bayar' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getBuktiNotaUrlAttribute(): ?string
    {
        return $this->attachmentUrl('bukti_nota')
            ?? ($this->bukti_nota_path ? asset('storage/'.$this->bukti_nota_path) : null);
    }

    public function getBuktiBayarUrlAttribute(): ?string
    {
        return $this->attachmentUrl('bukti_bayar')
            ?? ($this->bukti_bayar_path ? asset('storage/'.$this->bukti_bayar_path) : null);
    }

    public function getScreenshotTransferUrlAttribute(): ?string
    {
        return $this->attachmentUrl('screenshot_transfer')
            ?? ($this->screenshot_transfer_path ? asset('storage/'.$this->screenshot_transfer_path) : null);
    }

    public function getBuktiLengkapAttribute(): bool
    {
        return $this->bukti_nota_url && $this->bukti_bayar_url && $this->screenshot_transfer_url;
    }
}
