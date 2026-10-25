<?php

namespace App\Http\Requests;

use App\Models\Attachment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [];

        foreach (array_keys(Attachment::JENIS) as $jenis) {
            $rules[$jenis] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.Attachment::MAX_KB];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bukti_nota.image' => 'Foto Bukti Nota harus berupa gambar (jpg, jpeg, png, webp).',
            'bukti_bayar.image' => 'Foto Bukti Bayar harus berupa gambar (jpg, jpeg, png, webp).',
            'screenshot_transfer.image' => 'Screenshot Transfer harus berupa gambar (jpg, jpeg, png, webp).',
            'bukti_nota.max' => 'Ukuran setiap berkas maksimal 3 MB.',
            'bukti_bayar.max' => 'Ukuran setiap berkas maksimal 3 MB.',
            'screenshot_transfer.max' => 'Ukuran setiap berkas maksimal 3 MB.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $owner = $this->route('sale') ?? $this->route('pembelian') ?? $this->route('payment');
                $types = array_keys(Attachment::JENIS);
                $uploaded = collect($types)->filter(fn (string $jenis) => $this->hasFile($jenis));

                if ($uploaded->isEmpty()) {
                    $validator->errors()->add('bukti_nota', 'Pilih minimal satu berkas bukti yang akan diunggah.');

                    return;
                }

                foreach ($types as $jenis) {
                    if (! $this->hasFile($jenis) && ! $owner?->hasAttachment($jenis)) {
                        $validator->errors()->add(
                            $jenis,
                            'Jika mengganti bukti, ketiga berkas wajib lengkap. Unggah juga: '.Attachment::JENIS[$jenis].'.'
                        );
                    }
                }
            },
        ];
    }
}
