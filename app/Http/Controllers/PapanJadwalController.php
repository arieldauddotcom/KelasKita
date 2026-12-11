<?php

namespace App\Http\Controllers;

use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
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
        $akhir = $besok->addDays(self::HARI_KE_DEPAN - 1);

        $jadwalPerTanggal = JadwalKuliah::query()
            ->with('mataKuliah')
            ->whereDate('tanggal', '>=', $besok->toDateString())
            ->whereDate('tanggal', '<=', $akhir->toDateString())
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy(fn (JadwalKuliah $jadwal): string => $jadwal->tanggal->toDateString());

        $hari = collect(range(0, self::HARI_KE_DEPAN - 1))
            ->map(fn (int $offset): CarbonImmutable => $besok->addDays($offset))
            ->map(fn (CarbonImmutable $tanggal): array => [
                'tanggal' => $tanggal,
                'label' => Tanggal::labelRelatif($tanggal),
                'judul' => Tanggal::lengkap($tanggal),
                'jadwal' => $jadwalPerTanggal->get($tanggal->toDateString(), collect())->values(),
            ])
            ->filter(fn (array $entri): bool => $entri['jadwal']->isNotEmpty())
            ->values();

        $grupTugas = GrupTugas::kelompokkan(
            Tugas::query()
                ->with('mataKuliah')
                ->orderBy('deadline')
                ->get()
        )->except([GrupTugas::TENGGAT_LEWAT]);

        return view('jadwal.index', [
            'hari' => $hari,
            'grupTugas' => $grupTugas,
            'zonaWaktu' => config('app.timezone'),
        ]);
    }
}
