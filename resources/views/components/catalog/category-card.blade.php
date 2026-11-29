@props(['category'])

@php
    $hoverSurfaceClasses = match ($category->slug) {
        'pencernaan' => 'hover:bg-[#fff6ed]',
        'obat-herbal' => 'hover:bg-[#f1faf5]',
        'alergi' => 'hover:bg-[#fffaf0]',
        'vitamin' => 'hover:bg-[#f4f7fb]',
        default => 'hover:bg-[#fef5f1]',
    };
@endphp

<a
    href="{{ $category->slug === 'semua' ? route('catalog.search') : route('catalog.search', ['categories' => [$category->slug]]) }}"
    class="{{ $hoverSurfaceClasses }} group flex h-[100px] items-center gap-3.5 rounded-[25px] bg-white px-3.5 py-3 shadow-[0px_0px_10px_rgba(0,0,0,0.05)] transition-colors duration-300"
>
    @if ($category->tileClass === null)
        <img
            src="{{ $category->iconPath }}"
            alt=""
            class="size-[65px] shrink-0 transition-transform duration-300 group-hover:scale-105"
            width="65"
            height="65"
            aria-hidden="true"
        >
    @else
        <div class="{{ $category->tileClass }} flex size-[65px] shrink-0 items-center justify-center rounded-[15px] transition-transform duration-300 group-hover:scale-105">
            <img
                src="{{ $category->iconPath }}"
                alt=""
                class="{{ $category->iconSizeClass }}"
                width="35"
                height="35"
                aria-hidden="true"
            >
        </div>
    @endif

    <span class="min-w-0 flex-1 text-base font-semibold leading-[1.2] text-ink-category">
        {{ $category->name }}
    </span>

    @if ($category->arrowIconPath !== null)
        <img
            src="{{ $category->arrowIconPath }}"
            alt=""
            class="size-5 shrink-0 transition-transform duration-300 group-hover:translate-x-1"
            width="20"
            height="20"
            aria-hidden="true"
        >
    @else
        <svg class="size-5 shrink-0 text-ink-soft transition-transform duration-300 group-hover:translate-x-1" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 5 5 5-5 5" />
        </svg>
    @endif
</a>
