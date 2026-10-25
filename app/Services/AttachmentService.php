<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AttachmentService
{
    /**
     * @param  array<string, UploadedFile|null>  $files
     */
    public function syncBuktiSet(Model $owner, array $files, int $userId): void
    {
        $uploaded = array_filter($files, fn ($file) => $file instanceof UploadedFile);

        if ($uploaded === []) {
            return;
        }

        foreach (array_keys(Attachment::JENIS) as $jenis) {
            if (isset($uploaded[$jenis])) {
                $this->store($owner, $jenis, $uploaded[$jenis], $userId);

                continue;
            }

            if (! $owner->hasAttachment($jenis)) {
                throw new \RuntimeException(
                    'Jika mengunggah bukti, ketiga berkas wajib diisi lengkap: Foto Bukti Nota, Foto Bukti Bayar, dan Screenshot Transfer.'
                );
            }
        }

        $owner->unsetRelation('attachments');
    }

    /**
     * @param  array<string, UploadedFile|null>  $files
     */
    public function syncPaymentBukti(Payment $payment, array $files): void
    {
        $this->syncBuktiSet($payment, $files, (int) $payment->user_id);
    }

    public function store(Model $owner, string $jenis, UploadedFile $file, int $userId): Attachment
    {
        if (! array_key_exists($jenis, Attachment::JENIS)) {
            throw new \InvalidArgumentException("Jenis bukti [{$jenis}] tidak dikenal.");
        }

        $this->delete($owner, $jenis);

        $path = $file->store('attachments/'.date('Y/m'), 'public');

        $attachment = $owner->attachments()->create([
            'jenis' => $jenis,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'user_id' => $userId,
        ]);

        $owner->unsetRelation('attachments');

        return $attachment;
    }

    public function delete(Model $owner, string $jenis): bool
    {
        $attachment = $owner->attachments()->where('jenis', $jenis)->first();

        if (! $attachment) {
            return false;
        }

        Storage::disk('public')->delete($attachment->path);
        $attachment->delete();
        $owner->unsetRelation('attachments');

        return true;
    }

    public function deleteAll(Model $owner): void
    {
        foreach ($owner->attachments()->get() as $attachment) {
            Storage::disk('public')->delete($attachment->path);
            $attachment->delete();
        }

        $owner->unsetRelation('attachments');
    }

    public function isComplete(Model $owner): bool
    {
        foreach (array_keys(Attachment::JENIS) as $jenis) {
            if (! $owner->hasAttachment($jenis)) {
                return false;
            }
        }

        return true;
    }
}
