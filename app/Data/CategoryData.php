<?php

namespace App\Data;

final readonly class CategoryData
{
    public function __construct(
        public string $name,
        public string $slug,
        public string $iconPath,
        public ?string $tileClass,
        public ?string $arrowIconPath = null,
        public string $iconSizeClass = 'size-[35px]',
    ) {}
}
