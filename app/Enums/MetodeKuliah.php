<?php

namespace App\Enums;

enum MetodeKuliah: string
{
    case TatapMuka = 'tatap-muka';
    case Online = 'online';

    public function label(): string
    {
        return match ($this) {
            self::TatapMuka => 'Tatap muka',
            self::Online => 'Online',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::TatapMuka => 'bg-indigo-100 text-indigo-700',
            self::Online => 'bg-emerald-100 text-emerald-700',
        };
    }
}
