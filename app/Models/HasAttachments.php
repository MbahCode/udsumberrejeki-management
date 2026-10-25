<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasAttachments
{
    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function attachment(string $jenis): ?Attachment
    {
        return $this->attachments->firstWhere('jenis', $jenis);
    }

    public function attachmentUrl(string $jenis): ?string
    {
        return $this->attachment($jenis)?->url;
    }

    public function hasAttachment(string $jenis): bool
    {
        return $this->attachment($jenis) !== null;
    }

    public function hasAnyAttachment(): bool
    {
        return $this->attachments()->exists();
    }
}
