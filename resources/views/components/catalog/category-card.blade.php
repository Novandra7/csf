@props(['category'])

<a
    href="{{ $category->slug === 'semua' ? route('catalog.search') : route('catalog.search', ['categories' => [$category->slug]]) }}"
    class="group flex h-[100px] items-center gap-3 rounded-[25px] bg-white p-3 shadow-card transition hover:ring-1 hover:ring-brand/30"
>
    @if ($category->tileClass === null)
        <img
            src="{{ $category->iconPath }}"
            alt=""
            class="size-[65px] shrink-0"
            width="65"
            height="65"
            aria-hidden="true"
        >
    @else
        <div class="{{ $category->tileClass }} flex size-[65px] shrink-0 items-center justify-center rounded-[15px]">
            <img
                src="{{ $category->iconPath }}"
                alt=""
                class="size-[35px]"
                width="35"
                height="35"
                aria-hidden="true"
            >
        </div>
    @endif

    <span class="min-w-0 flex-1 text-base font-semibold leading-[1.2] text-ink-category">
        {{ $category->name }}
    </span>

    <svg class="size-5 shrink-0 text-ink-soft transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 5 5 5-5 5" />
    </svg>
</a>
