<?php

namespace App\Models;

use App\Enums\MetodeKuliah;
use Database\Factories\JadwalKuliahFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['mata_kuliah_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'metode', 'dosen', 'ruangan', 'tautan', 'catatan'])]
class JadwalKuliah extends Model
{
    /** @use HasFactory<JadwalKuliahFactory> */
    use HasFactory;

    protected $table = 'jadwal_kuliah';

    /**
     * @return BelongsTo<MataKuliah, $this>
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function jamMulai(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function jamSelesai(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }

    /**
     * Dosen pengampu sesi ini; jatuh ke dosen mata kuliah kalau tidak dipilih.
     */
    public function namaDosen(): ?string
    {
        return $this->dosen ?: ($this->mataKuliah?->labelDosen() ?: null);
    }

    /**
     * Ruangan untuk kelas tatap muka, tautan untuk kelas online.
     */
    public function lokasi(): ?string
    {
        return $this->metode === MetodeKuliah::Online ? $this->tautan : $this->ruangan;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'metode' => MetodeKuliah::class,
        ];
    }
}
