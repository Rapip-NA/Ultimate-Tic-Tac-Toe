<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JoinRoomRequest extends FormRequest
{
    /**
     * Selalu izinkan request ini (tidak ada autentikasi).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk bergabung ke room.
     */
    public function rules(): array
    {
        return [
            'room_code' => ['required', 'string', 'size:6'],
            'nickname'  => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * Pesan validasi kustom dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'room_code.required' => 'Kode room wajib diisi.',
            'room_code.size'     => 'Kode room harus tepat 6 karakter.',
            'nickname.required'  => 'Nickname wajib diisi.',
            'nickname.max'       => 'Nickname maksimal 20 karakter.',
        ];
    }
}
