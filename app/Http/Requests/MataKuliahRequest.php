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
            'dosen' => ['required', 'array', 'min:1'],
            'dosen.*' => ['required', 'string', 'max:120', 'distinct'],
            'sks' => ['nullable', 'integer', 'between:1,6'],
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
            'dosen.required' => 'Isi minimal satu dosen pengampu.',
            'dosen.*.required' => 'Nama dosen tidak boleh kosong.',
            'dosen.*.distinct' => 'Nama dosen tidak boleh sama.',
            'sks.between' => 'SKS harus antara 1 sampai 6.',
        ];
    }
}
