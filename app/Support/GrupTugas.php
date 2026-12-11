<?php

namespace App\Support;

use App\Models\Tugas;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class GrupTugas
{
    /**
     * Label untuk tugas yang deadlinenya sudah lewat, selalu di urutan terakhir.
     */
    public const RIWAYAT = 'Riwayat tugas';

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
            'Hari ini' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->gte($sekarang) && $t->deadline->isSameDay($sekarang)),
            'Besok' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->betweenIncluded($besokAwal, $besokAkhir)),
            'Minggu ini' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->gt($besokAkhir) && $t->deadline->lte($akhirMinggu)),
            'Nanti' => $tugas->filter(fn (Tugas $t): bool => $t->deadline->gt($akhirMinggu)),
            self::RIWAYAT => $tugas->filter(fn (Tugas $t): bool => $t->deadline->lt($sekarang)),
        ])->map(fn (Collection $daftar): Collection => $daftar->values());
    }
}
