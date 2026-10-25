<?php

namespace App\Http\Requests;

use App\Models\Attachment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePaymentRequest extends FormRequest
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
        $rules = [
            'tanggal_bayar' => ['required', 'date'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'metode' => ['required', 'in:tunai,transfer'],
            'no_bukti' => ['nullable', 'string', 'max:100'],
            'diterima_oleh' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ];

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

                $uploaded = collect(array_keys(Attachment::JENIS))
                    ->filter(fn (string $jenis) => $this->hasFile($jenis))
                    ->count();

                if ($uploaded > 0 && $uploaded < count(Attachment::JENIS)) {
                    $validator->errors()->add(
                        'bukti_nota',
                        'Jika mengunggah bukti pembayaran, ketiga berkas wajib diisi: Foto Bukti Nota, Foto Bukti Bayar, dan Screenshot Transfer.'
                    );
                }
            },
        ];
    }
}
