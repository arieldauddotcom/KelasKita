<?php

namespace App\Http\Controllers;

use App\Models\JadwalKuliah;
use App\Models\Tugas;
use App\Support\GrupTugas;
use App\Support\Tanggal;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;

class PapanJadwalController extends Controller
{
    /**
     * Banyaknya hari ke depan yang ditampilkan di papan (mulai dari besok).
     */
    private const HARI_KE_DEPAN = 7;

    public function index(): View
    {
        $besok = CarbonImmutable::now()->startOfDay()->addDay();

        $tanggal = collect(range(0, self::HARI_KE_DEPAN - 1))
            ->map(fn (int $offset): CarbonImmutable => $besok->addDays($offset));

        $jadwalPerHari = JadwalKuliah::query()
            ->with('mataKuliah')
            ->whereIn('hari', $tanggal->map(fn (CarbonImmutable $t): int => $t->dayOfWeekIso)->all())
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        $hari = $tanggal
            ->map(fn (CarbonImmutable $t): array => [
                'tanggal' => $t,
                'label' => Tanggal::labelRelatif($t),
                'judul' => Tanggal::lengkap($t),
                'jadwal' => $jadwalPerHari->get($t->dayOfWeekIso, collect())->values(),
            ])
            ->filter(fn (array $entri): bool => $entri['jadwal']->isNotEmpty())
            ->values();

        $grupTugas = GrupTugas::kelompokkan(
            Tugas::query()
                ->with('mataKuliah')
                ->orderBy('deadline')
                ->get()
        )->except(['Selesai']);

        return view('jadwal.index', [
            'hari' => $hari,
            'grupTugas' => $grupTugas,
            'zonaWaktu' => config('app.timezone'),
        ]);
    }
}
