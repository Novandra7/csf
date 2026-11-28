@props([
    'title',
    'description',
    'href' => '#',
    'tone' => 'green',
    'icon',
    'arrowIcon',
])

@php
    $tileClasses = $tone === 'amber'
        ? 'bg-tile-amber border-tile-amber-border'
        : 'bg-tile-green border-tile-green-border';

    $arrowClasses = $tone === 'amber'
        ? 'bg-tile-amber'
        : 'bg-tile-green';
@endphp

<a
    href="{{ $href }}"
    class="group flex items-center gap-4 rounded-3xl border border-line bg-white p-5 shadow-card transition hover:border-brand/40 sm:gap-5 sm:p-6"
>
    <div class="{{ $tileClasses }} flex size-16 shrink-0 items-center justify-center rounded-[20px] border sm:size-20">
        <img
            src="{{ $icon }}"
            alt=""
            class="size-8 sm:size-9"
            width="36"
            height="36"
            aria-hidden="true"
        >
    </div>

    <div class="min-w-0 flex-1 space-y-1.5">
        <h2 class="text-base font-semibold leading-[1.25] text-ink sm:text-xl">
            {{ $title }}
        </h2>
        <p class="text-[13px] leading-[1.5] text-ink-muted">
            {{ $description }}
        </p>
    </div>

    <div class="{{ $arrowClasses }} flex size-10 shrink-0 items-center justify-center rounded-full transition group-hover:translate-x-0.5 sm:size-11">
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
