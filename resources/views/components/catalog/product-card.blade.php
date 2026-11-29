@props([
    'product',
])

@php
    $stockLevel = $product->stockLevel();

    $badgeClasses = match ($stockLevel) {
        'safe' => 'bg-[#e3f4ea] text-[#157a45]',
        'low' => 'bg-[#fff1dc] text-[#b96a00]',
        default => 'bg-[#fde8e6] text-[#c0392b]',
    };

    $dotIcon = match ($stockLevel) {
        'safe' => asset('images/catalog/status-dot-safe.svg'),
        'low' => asset('images/catalog/status-dot-low.svg'),
        default => asset('images/catalog/status-dot-empty.svg'),
    };
@endphp

<article class="group relative z-20 flex min-w-0 flex-col gap-3.5 overflow-hidden rounded-3xl border border-line bg-white p-3.5 shadow-product transition-all duration-300 sm:gap-5 sm:p-[21px] after:pointer-events-none after:absolute after:inset-0 after:-z-20 after:h-full after:w-full after:rounded-3xl after:-translate-y-full after:bg-brand after:transition-all after:duration-700 hover:after:translate-y-0">
    <div class="{{ $product->imageBgClass ?? 'bg-white' }} flex h-[136px] w-full items-center justify-center overflow-hidden rounded-2xl p-2 sm:h-[216px]">
        <img
            src="{{ $product->imageUrl }}"
            alt="{{ $product->name }}"
            class="max-h-full max-w-full object-contain"
            loading="lazy"
        >
    </div>

    <div class="flex min-w-0 flex-1 flex-col gap-2.5 sm:gap-3.5">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            <span class="text-[10px] font-medium uppercase leading-[1.2] tracking-[0.88px] text-brand-strong transition-colors delay-150 duration-300 group-hover:text-white sm:text-[11px]">
                {{ $product->manufacturer }}
            </span>
            <img
                src="{{ asset('images/catalog/dot-warm.svg') }}"
                alt=""
                class="size-1 shrink-0 transition delay-150 duration-300 group-hover:brightness-0 group-hover:invert"
                width="4"
                height="4"
                aria-hidden="true"
            >
            <span class="text-[10px] uppercase leading-[1.2] tracking-[0.88px] text-ink-muted transition-colors delay-150 duration-300 group-hover:text-white/85 sm:text-[11px]">
                {{ $product->unit }}
            </span>
        </div>

        <div class="space-y-1">
            <h3 class="truncate text-base font-semibold leading-[1.2] text-[#292121] transition-colors delay-150 duration-300 group-hover:text-white sm:text-2xl">
                {{ $product->name }}
            </h3>
            <span class="sr-only">{{ $product->composition }}</span>
        </div>

        <div class="mt-auto pt-0.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="{{ $badgeClasses }} inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold leading-[1.2] sm:text-[11px]">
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

                <span class="text-[10px] font-medium leading-[1.2] text-ink-soft transition-colors delay-150 duration-300 group-hover:text-white/90 sm:text-[11px]">
                    {{ $product->stockCountLabel() }}
                </span>
            </div>
        </div>
    </div>
</article>
