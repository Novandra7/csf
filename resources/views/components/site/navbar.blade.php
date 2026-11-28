@props([
    'savedCount' => 1,
])

<header class="sticky top-0 z-30 border-b border-line bg-white">
    <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-4 py-3.5 md:px-14 md:py-5">
        <a href="{{ route('catalog.index') }}" class="inline-flex min-w-0 items-center gap-2.5">
            <img
                src="{{ asset('images/catalog/brand-logo.svg') }}"
                alt="Cahaya Sintesa Farma"
                class="size-6 shrink-0 md:size-7"
                width="28"
                height="28"
            >
            <span class="truncate text-base font-semibold leading-[1.2] text-black sm:text-xl md:text-2xl">
                CAHAYA SINTESA FARMA
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-10 md:flex">
            <a
                href="{{ route('catalog.index') }}"
                class="border-b-2 border-brand pb-1 text-base font-medium leading-[1.2] text-ink"
            >
                Katalog Obat
            </a>
            <a
                href="{{ route('catalog.index') }}#health-categories-heading"
                class="border-b-2 border-transparent pb-1 text-base font-normal leading-[1.2] text-ink-muted transition hover:text-ink"
            >
                Kategori
            </a>
        </nav>

        {{-- shortcut: halaman Tersimpan belum dibuat --}}
        <a
            href="#"
            aria-label="Tersimpan ({{ $savedCount }})"
            class="inline-flex shrink-0 items-center gap-2 rounded-full border border-line bg-white px-3 py-1.5 transition hover:border-brand/40 md:gap-3 md:rounded-[15px] md:px-3.5 md:py-2.5"
        >
            <svg class="size-[18px] text-ink md:size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
            </svg>
            <span class="hidden text-base font-medium leading-[1.2] text-black md:inline">
                Tersimpan
            </span>
            <span class="flex size-5 items-center justify-center rounded-full bg-[#d27470] text-xs font-semibold leading-none text-[#fff0ed]">
                {{ $savedCount }}
            </span>
        </a>
    </div>

    <nav aria-label="Navigasi mobile" class="flex items-center gap-6 border-t border-line/60 px-4 md:hidden">
        <a
            href="{{ route('catalog.index') }}"
            class="border-b-2 border-brand py-2.5 text-sm font-semibold leading-[1.2] text-ink"
        >
            Katalog Obat
        </a>
        <a
            href="{{ route('catalog.index') }}#health-categories-heading"
            class="border-b-2 border-transparent py-2.5 text-sm font-normal leading-[1.2] text-ink-muted"
        >
            Kategori
        </a>
    </nav>
</header>
