<?php

namespace App\Models;

use App\Support\Tanggal;
use Database\Factories\JadwalKuliahFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['mata_kuliah_id', 'hari', 'jam_mulai', 'jam_selesai', 'ruangan'])]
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

    public function namaHari(): string
    {
        return Tanggal::namaHari((int) $this->hari);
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
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hari' => 'integer',
        ];
    }
}
