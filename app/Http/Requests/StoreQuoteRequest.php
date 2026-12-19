<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'business_type' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'whatsapp' => ['required', 'string', 'min:8', 'max:25'],
            'interested_products' => ['required', 'array', 'min:1'],
            'interested_products.*' => ['string', 'max:180'],
            'monthly_volume' => ['required', 'string', 'max:100'],
            'destination_city' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'privacy_agreed' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap PIC wajib diisi.',
            'company.required' => 'Nama perusahaan atau usaha wajib diisi.',
            'business_type.required' => 'Pilih jenis usaha Anda.',
            'email.required' => 'Alamat email bisnis wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'interested_products.required' => 'Pilih minimal satu produk yang diminati.',
            'monthly_volume.required' => 'Perkiraan volume kebutuhan per bulan wajib diisi.',
            'destination_city.required' => 'Kota tujuan pengiriman wajib diisi.',
            'privacy_agreed.accepted' => 'Anda harus menyetujui Kebijakan Privasi sesuai UU PDP.',
            'website.max' => 'Permintaan terdeteksi sebagai spam.',
        ];
    }
}
