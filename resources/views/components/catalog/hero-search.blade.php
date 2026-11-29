@props([
    'showPopularSearches' => true,
])

@php
    $popularSearches = ['Paracetamol', 'Vitamin C', 'Obat Maag'];
@endphp

<header class="sticky top-0 z-30 overflow-hidden border-b border-line/60 bg-hero-bg">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <img
            src="{{ asset('images/catalog/hero-bg-pattern.png') }}"
            alt=""
            class="absolute inset-0 h-full w-full object-cover opacity-5"
        >
        <img
            src="{{ asset('images/catalog/hero-ellipse-left.svg') }}"
            alt=""
            class="absolute -top-[343px] -left-[279px] h-[761px] w-[782px] max-w-none"
        >
        <img
            src="{{ asset('images/catalog/hero-ellipse-right.svg') }}"
            alt=""
            class="absolute -top-[378px] left-[907px] h-[825px] w-[848px] max-w-none"
        >
    </div>

    <div class="relative z-10 mx-auto flex max-w-[1440px] flex-col items-center gap-4 px-4 py-7 md:px-20 md:py-8">
        <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2.5">
            <img
                src="{{ asset('images/catalog/logo-csf.png') }}"
                alt="Cahaya Sintesa Farma"
                class="h-[33px] w-10 shrink-0 object-contain sm:h-[39px] sm:w-[48px]"
                width="48"
                height="39"
            >
            <span class="text-base font-semibold leading-[1.2] text-ink sm:text-2xl">
                CAHAYA SINTESA FARMA
            </span>
        </a>

        <form
            method="GET"
            action="{{ route('catalog.search') }}"
            x-data="searchForm(@js(request('q', '')))"
            class="flex w-full max-w-[704px] flex-col items-center gap-4"
        >
            <div class="flex w-full items-center gap-2.5 sm:gap-3">
                <label class="flex h-[45px] min-w-0 flex-1 items-center gap-2.5 rounded-[10px] border border-line-input bg-white px-4 shadow-input focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/20 sm:h-[52px] sm:gap-3 sm:rounded-xl sm:px-[18px]">
                    <span class="sr-only">Cari obat</span>
                    <img
                        src="{{ asset('images/catalog/icon-search-warm.svg') }}"
                        alt=""
                        class="size-4 shrink-0 sm:size-[18px]"
                        width="18"
                        height="18"
                        aria-hidden="true"
                    >
                    <input
                        type="search"
                        name="q"
                        x-model="query"
                        @click="openModal()"
                        @focus="$el.blur(); openModal()"
                        placeholder="Cari nama obat, kandungan, atau kegunaan...."
                        autocomplete="off"
                        class="w-full cursor-pointer border-0 bg-transparent p-0 text-xs leading-[1.2] text-ink placeholder:text-placeholder focus:outline-none focus:ring-0 sm:text-sm"
                    >
                </label>

                <button
                    type="submit"
                    aria-label="Cari"
                    class="flex size-[45px] shrink-0 cursor-pointer items-center justify-center rounded-[10px] bg-brand transition hover:bg-brand-strong focus:outline-none focus:ring-2 focus:ring-brand/40 sm:size-[52px] sm:rounded-xl"
                >
                    <img
                        src="{{ asset('images/catalog/icon-search-white.svg') }}"
                        alt=""
                        class="size-[17px] sm:size-5"
                        width="20"
                        height="20"
                        aria-hidden="true"
                    >
                </button>
            </div>

            @if ($showPopularSearches)
                <div class="flex flex-wrap items-center justify-center gap-2">
                    <span class="text-[13px] leading-[1.2] text-ink-soft">
                        Pencarian populer:
                    </span>

                    @foreach ($popularSearches as $keyword)
                        <button
                            type="button"
                            @click="applyKeyword(@js($keyword), $el.form)"
                            class="cursor-pointer rounded-full border border-line-chip bg-white/75 px-3 py-1.5 text-xs font-medium leading-[1.2] text-ink transition hover:border-brand hover:bg-white"
                        >
                            {{ $keyword }}
                        </button>
                    @endforeach
                </div>
            @endif
        </form>
    </div>
</header>
