<?php

namespace App\Models;

use Database\Factories\MataKuliahFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'dosen', 'sks', 'warna'])]
class MataKuliah extends Model
{
    /** @use HasFactory<MataKuliahFactory> */
    use HasFactory;

    protected $table = 'mata_kuliah';

    /**
     * Daftar dosen pengampu; satu mata kuliah bisa punya beberapa (team teaching).
     *
     * @return array<int, string>
     */
    public function daftarDosen(): array
    {
        return array_values($this->dosen ?? []);
    }

    public function labelDosen(): string
    {
        return implode(', ', $this->daftarDosen());
    }

    /**
     * @return HasMany<JadwalKuliah, $this>
     */
    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalKuliah::class);
    }

    /**
     * @return HasMany<Tugas, $this>
     */
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sks' => 'integer',
            'dosen' => 'array',
        ];
    }
}
