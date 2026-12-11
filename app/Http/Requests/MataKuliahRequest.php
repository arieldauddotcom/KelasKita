<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MataKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $mataKuliahId = $this->route('mataKuliah')?->id;

        return [
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_kuliah', 'kode')->ignore($mataKuliahId),
            ],
            'nama' => ['required', 'string', 'max:120'],
            'dosen' => ['nullable', 'string', 'max:120'],
            'sks' => ['nullable', 'integer', 'between:1,6'],
            'warna' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode.required' => 'Kode mata kuliah wajib diisi.',
            'kode.unique' => 'Kode mata kuliah sudah dipakai.',
            'nama.required' => 'Nama mata kuliah wajib diisi.',
            'sks.between' => 'SKS harus antara 1 sampai 6.',
            'warna.regex' => 'Warna harus berupa kode hex, mis. #6366f1.',
        ];
    }
}
