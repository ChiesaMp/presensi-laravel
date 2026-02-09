<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // Tambahkan validasi foto: harus gambar, maksimal 2MB
            'foto' => [
                'nullable', 
                'image', 
                'mimes:jpeg,png,jpg', 
                'max:2048'
            ],
            // Tambahkan validasi password: opsional, tapi jika diisi harus sama dengan konfirmasi
            'password' => [
                'nullable', 
                'confirmed', 
                Password::defaults()
            ],
        ];
    }

    /**
     * Custom message jika validasi gagal (opsional)
     */
    public function messages()
    {
        return [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'foto.max' => 'Ukuran foto maksimal adalah 2MB.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ];
    }
}