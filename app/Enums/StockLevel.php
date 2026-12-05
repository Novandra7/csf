<?php

namespace App\Enums;

enum StockLevel: string
{
    case Safe = 'safe';
    case Low = 'low';
    case Empty = 'empty';

    /**
     * Stock at or below this many units counts as running low.
     */
    public const int LOW_THRESHOLD = 10;

    public static function fromStock(int $stock): self
    {
        return match (true) {
            $stock > self::LOW_THRESHOLD => self::Safe,
            $stock > 0 => self::Low,
            default => self::Empty,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Safe => 'Stok tersedia',
            self::Low => 'Stok menipis',
            self::Empty => 'Stok habis',
        };
    }
}
