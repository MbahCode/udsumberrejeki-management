<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    use HasFactory;

    public const JENIS = [
        'bukti_nota' => 'Foto Bukti Nota',
        'bukti_bayar' => 'Foto Bukti Bayar',
        'screenshot_transfer' => 'Screenshot Transfer',
    ];

    public const MAX_KB = 3072;

    protected $fillable = [
        'jenis',
        'path',
        'original_name',
        'mime',
        'size',
        'user_id',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->path);
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    public function getHumanSizeAttribute(): string
    {
        $size = (int) $this->size;

        if ($size >= 1048576) {
            return number_format($size / 1048576, 1, ',', '.').' MB';
        }

        return number_format($size / 1024, 0, ',', '.').' KB';
    }
}
