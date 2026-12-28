<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class PendaftaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if (Auth::check()) {
            return [
                'uji_kompetensi_id' => ['required', 'exists:uji_kompetensis,id'],
            ];
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:3', 'confirmed'],
            'nisn' => ['required', 'string', 'max:255', 'unique:detail_users,nisn', 'regex:/^\d+$/'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'agama' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:255', 'regex:/^08[1-9][0-9]{6,9}$/'],
            'jenis_kelamin' => ['required', 'string', 'max:255'],
            'golongan_darah' => ['nullable', 'string', 'max:255'],
            'uji_kompetensi_id' => ['required', 'exists:uji_kompetensis,id'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password harus minimal 3 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nisn.required' => 'NISN harus diisi.',
            'nisn.string' => 'NISN harus berupa string.',
            'nisn.unique' => 'NISN sudah digunakan.',
            'nisn.regex' => 'NISN harus berupa nomor.',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tempat_lahir.string' => 'Tempat lahir harus berupa string.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal.',
            'agama.required' => 'Agama harus diisi.',
            'agama.string' => 'Agama harus berupa string.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.string' => 'Alamat harus berupa string.',
            'no_hp.required' => 'No HP harus diisi.',
            'no_hp.string' => 'No HP harus berupa string.',
            'no_hp.regex' => 'No HP harus dimulai dengan 08 dan diikuti oleh 8-12 digit angka.',
            'jenis_kelamin.required' => 'Jenis kelamin harus diisi.',
            'jenis_kelamin.string' => 'Jenis kelamin harus berupa string.',
            'golongan_darah.required' => 'Golongan darah harus diisi.',
            'golongan_darah.string' => 'Golongan darah harus berupa string.',
            'uji_kompetensi_id.required' => 'Uji kompetensi harus dipilih.',
            'uji_kompetensi_id.exists' => 'Uji kompetensi tidak valid.',

        ];
    }
}
