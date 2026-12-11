<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTugasRequest extends FormRequest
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
        return [
            'mata_kuliah_id' => ['required', Rule::exists('mata_kuliah', 'id')],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'deadline' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mata_kuliah_id.required' => 'Pilih mata kuliah.',
            'mata_kuliah_id.exists' => 'Mata kuliah yang dipilih tidak ditemukan.',
            'judul.required' => 'Judul tugas wajib diisi.',
            'deadline.required' => 'Deadline wajib diisi.',
            'deadline.date' => 'Deadline harus berupa tanggal dan jam yang valid.',
        ];
    }
}
