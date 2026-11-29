@props([
    'product',
    'size' => 'sm',
    'invertCountOnGroupHover' => false,
])

@php
    $stockLevel = $product->stockLevel();

    $badgeToneClasses = match ($stockLevel) {
        'safe' => 'bg-[#e3f4ea] text-[#157a45]',
        'low' => 'bg-[#fff1dc] text-[#b96a00]',
        default => 'bg-[#fde8e6] text-[#c0392b]',
    };

    $dotIcon = match ($stockLevel) {
        'safe' => asset('images/catalog/status-dot-safe.svg'),
        'low' => asset('images/catalog/status-dot-low.svg'),
        default => asset('images/catalog/status-dot-empty.svg'),
    };

    $badgeTextClasses = $size === 'lg'
        ? 'text-base'
        : 'text-[10px] sm:text-[11px]';

    $countTextClasses = $size === 'lg'
        ? 'text-base text-ink-soft'
        : 'text-[10px] text-ink-soft sm:text-[11px]';

    if ($invertCountOnGroupHover) {
        $countTextClasses .= ' transition-colors delay-150 duration-300 group-hover:text-white/90';
    }
@endphp

<div class="flex flex-wrap items-center justify-between gap-2">
    <span class="{{ $badgeToneClasses }} {{ $badgeTextClasses }} inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-semibold leading-[1.2]">
        <img
            src="{{ $dotIcon }}"
            alt=""
            class="size-[7px] shrink-0"
            width="7"
            height="7"
            aria-hidden="true"
        >
        {{ $product->stockBadgeLabel() }}
    </span>

    <span class="{{ $countTextClasses }} font-medium leading-[1.2]">
        {{ $product->stockCountLabel() }}
    </span>
</div>
