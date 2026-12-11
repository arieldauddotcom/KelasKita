<?php

namespace App\Enums;

enum StatusTugas: string
{
    case Belum = 'belum';
    case Proses = 'proses';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Belum => 'Belum dikerjakan',
            self::Proses => 'Sedang dikerjakan',
            self::Selesai => 'Selesai',
        };
    }

    public function labelSingkat(): string
    {
        return match ($this) {
            self::Belum => 'Belum',
            self::Proses => 'Proses',
            self::Selesai => 'Selesai',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Belum => 'bg-rose-100 text-rose-700',
            self::Proses => 'bg-amber-100 text-amber-700',
            self::Selesai => 'bg-emerald-100 text-emerald-700',
        };
    }
}
