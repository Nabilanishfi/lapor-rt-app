<?php

declare(strict_types=1);

namespace App\Enums;

enum KondisiBarang: string
{
    case Baik = 'baik';
    case RusakRingan = 'rusak_ringan';
    case RusakBerat = 'rusak_berat';

    public function label(): string
    {
        return match ($this) {
            self::Baik => 'Baik',
            self::RusakRingan => 'Rusak Ringan',
            self::RusakBerat => 'Rusak Berat',
        };
    }

    public function keterangan(): string
    {
        return match ($this) {
            self::Baik => 'Bisa dipakai',
            self::RusakRingan => 'Perlu diperbaiki',
            self::RusakBerat => 'Tidak bisa dipakai',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Baik => 'bg-baik-lembut text-baik',
            self::RusakRingan => 'bg-ringan-lembut text-ringan',
            self::RusakBerat => 'bg-berat-lembut text-berat',
        };
    }

    public function warnaIsi(): string
    {
        return match ($this) {
            self::Baik => 'bg-baik',
            self::RusakRingan => 'bg-ringan-isi',
            self::RusakBerat => 'bg-berat',
        };
    }
}
