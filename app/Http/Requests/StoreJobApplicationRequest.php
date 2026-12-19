<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobApplicationRequest extends FormRequest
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
            'applicant_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'city' => ['required', 'string', 'max:100'],
            'education' => ['required', 'string', 'max:100'],
            'experience_years' => ['nullable', 'string', 'max:80'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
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
            'applicant_name.required' => 'Nama lengkap pelamar wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'city.required' => 'Kota domisili wajib diisi.',
            'education.required' => 'Pendidikan terakhir wajib diisi.',
            'cv.required' => 'Unggah berkas CV Anda (PDF/DOC/DOCX, maks. 5 MB).',
            'cv.mimes' => 'Format CV harus berupa PDF, DOC, atau DOCX.',
            'cv.max' => 'Ukuran berkas CV maksimal 5 MB.',
            'privacy_agreed.accepted' => 'Anda harus menyetujui Kebijakan Privasi pemrosesan data pelamar.',
            'website.max' => 'Pengiriman terdeteksi sebagai spam.',
        ];
    }
}
