<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

final class Tanggal
{
    private const HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    private const BULAN = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public static function namaHari(int $hariIso): string
    {
        return self::HARI[$hariIso] ?? '';
    }

    public static function hari(CarbonInterface $tanggal): string
    {
        return self::namaHari((int) $tanggal->dayOfWeekIso);
    }

    /**
     * Format lengkap, mis. "Rabu, 12 Des 2026".
     */
    public static function lengkap(CarbonInterface $tanggal): string
    {
        return self::hari($tanggal)
            .', '.$tanggal->format('j')
            .' '.self::BULAN[(int) $tanggal->month]
            .' '.$tanggal->format('Y');
    }

    /**
     * Label relatif terhadap hari ini, mis. "Besok", "Lusa", "3 hari lagi", "Terlambat".
     */
    public static function labelRelatif(CarbonInterface $tanggal, ?CarbonInterface $acuan = null): string
    {
        $acuan = CarbonImmutable::parse($acuan ?? CarbonImmutable::now())->startOfDay();
        $target = CarbonImmutable::parse($tanggal)->startOfDay();
        $selisih = (int) round($acuan->diffInDays($target, false));

        return match (true) {
            $selisih === 0 => 'Hari ini',
            $selisih === 1 => 'Besok',
            $selisih === 2 => 'Lusa',
            $selisih > 2 => $selisih.' hari lagi',
            $selisih === -1 => 'Kemarin',
            default => abs($selisih).' hari lalu',
        };
    }
}
