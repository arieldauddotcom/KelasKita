<?php

namespace App\Http\Requests;

use App\Enums\MetodeKuliah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalKuliahRequest extends FormRequest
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
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'metode' => ['required', Rule::enum(MetodeKuliah::class)],
            'ruangan' => ['nullable', 'required_if:metode,tatap-muka', 'string', 'max:60'],
            'tautan' => ['nullable', 'required_if:metode,online', 'url', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal kuliah wajib diisi.',
            'tanggal.date' => 'Tanggal kuliah tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'metode.required' => 'Pilih metode kuliah.',
            'ruangan.required_if' => 'Ruangan wajib diisi untuk kelas tatap muka.',
            'tautan.required_if' => 'Tautan kelas wajib diisi untuk kelas online.',
            'tautan.url' => 'Tautan harus berupa alamat lengkap, mis. https://meet.google.com/abc.',
        ];
    }
}
