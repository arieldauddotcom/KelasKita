<?php

namespace Tests\Unit;

use App\Support\Tanggal;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class TanggalTest extends TestCase
{
    public function test_label_relatif_mengenali_hari_relatif(): void
    {
        $acuan = CarbonImmutable::parse('2026-12-11 09:00', 'Asia/Makassar');

        $this->assertSame('Hari ini', Tanggal::labelRelatif($acuan, $acuan));
        $this->assertSame('Besok', Tanggal::labelRelatif($acuan->addDay(), $acuan));
        $this->assertSame('Lusa', Tanggal::labelRelatif($acuan->addDays(2), $acuan));
        $this->assertSame('5 hari lagi', Tanggal::labelRelatif($acuan->addDays(5), $acuan));
        $this->assertSame('Kemarin', Tanggal::labelRelatif($acuan->subDay(), $acuan));
        $this->assertSame('3 hari lalu', Tanggal::labelRelatif($acuan->subDays(3), $acuan));
    }

    public function test_lengkap_memakai_nama_hari_dan_bulan_indonesia(): void
    {
        $tanggal = CarbonImmutable::parse('2026-12-11 09:00', 'Asia/Makassar');

        $this->assertSame('Jumat, 11 Des 2026', Tanggal::lengkap($tanggal));
    }

    public function test_nama_hari_mengikuti_iso(): void
    {
        $this->assertSame('Senin', Tanggal::namaHari(1));
        $this->assertSame('Rabu', Tanggal::namaHari(3));
        $this->assertSame('Minggu', Tanggal::namaHari(7));
    }
}
