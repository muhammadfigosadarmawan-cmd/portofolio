<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreMessageRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki hak akses (otorisasi) untuk request ini.
     * Karena form kontak ini bersifat PUBLIK (siapa saja boleh mengirim pesan),
     * kita wajib mengembalikan nilai TRUE.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi data yang wajib dipatuhi oleh input pengunjung.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sender_name'  => ['required', 'string', 'min:3', 'max:100'],
            // rfc,dns: selain format, domain email harus punya DNS record aktif (butuh koneksi internet).
            'sender_email' => ['required', 'email:rfc,dns', 'max:255'],
            'subject'      => ['required', 'string', 'min:3', 'max:150'],
            'body'         => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * Pesan kesalahan khusus dalam Bahasa Indonesia yang ramah pengguna.
     */
    public function messages(): array
    {
        return [
            'sender_name.required'  => 'Nama pengirim wajib diisi.',
            'sender_name.min'       => 'Nama pengirim minimal terdiri dari :min karakter.',
            'sender_name.max'       => 'Nama pengirim maksimal :max karakter.',
            'sender_email.required' => 'Alamat email pengirim wajib diisi.',
            'sender_email.email'    => 'Format alamat email tidak valid.',
            'subject.required'      => 'Subjek pesan wajib diisi.',
            'subject.min'           => 'Subjek pesan minimal terdiri dari :min karakter.',
            'body.required'         => 'Isi pesan wajib diisi.',
            'body.min'              => 'Isi pesan terlalu pendek, minimal :min karakter agar maksud pesan jelas.',
            'body.max'              => 'Isi pesan melebihi batas maksimal (:max karakter).',
        ];
    }

    /**
     * Memastikan respon error validasi SELALU berformat JSON (HTTP 422),
     * bahkan jika klien lupa menyertakan header 'Accept: application/json'.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => 'error',
            'message' => 'Validasi data gagal. Silakan periksa kembali form isian Anda.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
