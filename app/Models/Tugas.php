<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\TugasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['mata_kuliah_id', 'judul', 'deskripsi', 'deadline'])]
class Tugas extends Model
{
    /** @use HasFactory<TugasFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<MataKuliah, $this>
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    /**
     * Tugas yang deadlinenya sudah lewat.
     *
     * @param  Builder<Tugas>  $query
     */
    public function scopeLewatTenggat(Builder $query, ?CarbonInterface $sekarang = null): void
    {
        $sekarang ??= CarbonImmutable::now();

        $query->where('deadline', '<', $sekarang);
    }

    public function tenggatLewat(?CarbonInterface $sekarang = null): bool
    {
        $sekarang ??= CarbonImmutable::now();

        return $this->deadline->lt($sekarang);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
        ];
    }
}
