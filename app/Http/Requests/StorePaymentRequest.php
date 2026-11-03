<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
        return [
            'tanggal_bayar' => ['required', 'date'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'metode' => ['required', 'in:tunai,transfer'],
            'diterima_oleh' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'bukti_bayar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bukti_bayar.image' => 'Foto bukti harus berupa gambar (jpg, jpeg, png, webp).',
            'bukti_bayar.max' => 'Ukuran foto bukti maksimal 3 MB.',
        ];
    }
}
