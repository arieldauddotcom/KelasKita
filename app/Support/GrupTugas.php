<?php

namespace App\Support;

use App\Models\Tugas;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class GrupTugas
{
    /**
     * Kelompokkan tugas berdasarkan jarak deadline terhadap hari ini.
     *
     * @param  Collection<int, Tugas>  $tugas
     * @return Collection<string, Collection<int, Tugas>>
     */
    public static function kelompokkan(Collection $tugas): Collection
    {
        $sekarang = CarbonImmutable::now();
        $besokAwal = $sekarang->startOfDay()->addDay();
        $besokAkhir = $besokAwal->endOfDay();
        $akhirMinggu = $sekarang->endOfWeek();

        return collect([
            'Terlambat' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->lt($sekarang)),
            'Hari ini' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->gte($sekarang) && $t->deadline->isSameDay($sekarang)),
            'Besok' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->betweenIncluded($besokAwal, $besokAkhir)),
            'Minggu ini' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->gt($besokAkhir) && $t->deadline->lte($akhirMinggu)),
            'Nanti' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->gt($akhirMinggu)),
        ])->map(fn (Collection $daftar): Collection => $daftar->values());
    }
}
