<?php

namespace App\Support;

use App\Enums\StatusTugas;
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

        $belumSelesai = $tugas->reject(fn (Tugas $t): bool => $t->status === StatusTugas::Selesai);
        $selesai = $tugas->filter(fn (Tugas $t): bool => $t->status === StatusTugas::Selesai);

        return collect([
            'Terlambat' => $belumSelesai->filter(fn (Tugas $t): bool => $t->deadline->lt($sekarang)),
            'Hari ini' => $belumSelesai->filter(fn (Tugas $t): bool => $t->deadline->gte($sekarang) && $t->deadline->isSameDay($sekarang)),
            'Besok' => $belumSelesai->filter(fn (Tugas $t): bool => $t->deadline->betweenIncluded($besokAwal, $besokAkhir)),
            'Minggu ini' => $belumSelesai->filter(fn (Tugas $t): bool => $t->deadline->gt($besokAkhir) && $t->deadline->lte($akhirMinggu)),
            'Nanti' => $belumSelesai->filter(fn (Tugas $t): bool => $t->deadline->gt($akhirMinggu)),
            'Selesai' => $selesai,
        ])->map(fn (Collection $daftar): Collection => $daftar->values());
    }
}
