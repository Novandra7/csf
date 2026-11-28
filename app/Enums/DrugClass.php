<?php

namespace App\Enums;

enum DrugClass: string
{
    case ObatBebas = 'obat_bebas';
    case ObatBebasTerbatas = 'obat_bebas_terbatas';
    case ObatKeras = 'obat_keras';
    case Suplemen = 'suplemen';

    public function label(): string
    {
        return match ($this) {
            self::ObatBebas => 'Obat Bebas',
            self::ObatBebasTerbatas => 'Obat Bebas Terbatas',
            self::ObatKeras => 'Obat Keras',
            self::Suplemen => 'Suplemen',
        };
    }
}
