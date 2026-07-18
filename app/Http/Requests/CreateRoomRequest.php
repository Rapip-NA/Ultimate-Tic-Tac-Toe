<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateRoomRequest extends FormRequest
{
    /**
     * Selalu izinkan request ini (tidak ada autentikasi).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk membuat room baru.
     */
    public function rules(): array
    {
        return [
            'nickname' => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * Pesan validasi kustom dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nickname.required' => 'Nickname wajib diisi.',
            'nickname.max'      => 'Nickname maksimal 20 karakter.',
        ];
    }
}
