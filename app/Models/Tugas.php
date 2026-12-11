<?php

namespace App\Models;

use App\Enums\StatusTugas;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\TugasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['mata_kuliah_id', 'judul', 'deskripsi', 'deadline', 'status'])]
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
     * Tugas yang deadlinenya sudah lewat dan belum selesai.
     *
     * @param  Builder<Tugas>  $query
     */
    public function scopeTerlambat(Builder $query, ?CarbonInterface $sekarang = null): void
    {
        $sekarang ??= CarbonImmutable::now();

        $query->where('deadline', '<', $sekarang)
            ->where('status', '!=', StatusTugas::Selesai->value);
    }

    /**
     * @param  Builder<Tugas>  $query
     */
    public function scopeBelumSelesai(Builder $query): void
    {
        $query->where('status', '!=', StatusTugas::Selesai->value);
    }

    public function sudahTerlambat(?CarbonInterface $sekarang = null): bool
    {
        $sekarang ??= CarbonImmutable::now();

        return $this->status !== StatusTugas::Selesai && $this->deadline->lt($sekarang);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'status' => StatusTugas::class,
        ];
    }
}
