@props([
    'title',
    'description',
    'href' => '#',
    'tone' => 'coral',
    'icon',
    'arrowIcon',
])

@php
    $tileClasses = match ($tone) {
        'blue' => 'bg-tile-blue border-tile-blue-border',
        'amber' => 'bg-tile-amber border-tile-amber-border',
        'green' => 'bg-tile-green border-tile-green-border',
        default => 'bg-tile-coral border-tile-coral-border',
    };

    $arrowClasses = match ($tone) {
        'blue' => 'bg-tile-blue',
        'amber' => 'bg-tile-amber',
        'green' => 'bg-tile-green',
        default => 'bg-tile-coral',
    };

    $hoverSurfaceClasses = match ($tone) {
        'blue' => 'hover:bg-[#f4f7fb]',
        'amber' => 'hover:bg-[#fffaf0]',
        'green' => 'hover:bg-[#f1faf5]',
        default => 'hover:bg-[#fef5f1]',
    };
@endphp

<a
    href="{{ $href }}"
    class="{{ $hoverSurfaceClasses }} group flex items-center gap-4 rounded-3xl border border-line bg-white p-5 shadow-card transition-colors duration-300 sm:gap-5 sm:p-6"
>
    <div class="{{ $tileClasses }} flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-[20px] border p-2 transition-transform duration-300 group-hover:scale-105 sm:size-20">
        <img
            src="{{ $icon }}"
            alt=""
            class="size-full object-contain"
            width="64"
            height="64"
            aria-hidden="true"
        >
    </div>

    <div class="min-w-0 flex-1 space-y-1.5">
        <h2 class="text-base font-semibold leading-[1.25] text-ink transition-colors duration-300 group-hover:text-brand sm:text-xl">
            {{ $title }}
        </h2>
        <p class="text-[13px] leading-[1.5] text-ink-muted">
            {{ $description }}
        </p>
    </div>

    <div class="{{ $arrowClasses }} flex size-10 shrink-0 items-center justify-center rounded-full transition-transform duration-300 group-hover:translate-x-1 sm:size-11">
        <img
            src="{{ $arrowIcon }}"
            alt=""
            class="size-5"
            width="20"
            height="20"
            aria-hidden="true"
        >
    </div>
</a>
