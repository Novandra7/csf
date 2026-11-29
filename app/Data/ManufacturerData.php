<?php

namespace App\Data;

final readonly class ManufacturerData
{
    public function __construct(
        public string $name,
        public string $slug,
        public string $initials,
        public int $productCount,
        public int $stockUnits,
        public string $tone = 'coral',
    ) {}

    public function firstLetter(): string
    {
        return mb_strtoupper(mb_substr(trim($this->name), 0, 1));
    }
}
