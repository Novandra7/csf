@php
    $currentSortLabel = $sortOptions[$filter->sort] ?? $sortOptions['products_desc'];
@endphp

<x-layouts.app title="Katalog Berdasarkan Pabrik — Cahaya Sintesa Farma">
    <section class="relative overflow-hidden border-b border-line/60 bg-hero-bg">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
            <img
                src="{{ asset('images/catalog/hero-bg-pattern.png') }}"
                alt=""
                class="absolute inset-0 h-full w-full object-cover opacity-5"
            >
            <img
                src="{{ asset('images/catalog/hero-ellipse-left.svg') }}"
                alt=""
                class="absolute -top-[396px] -left-[350px] h-[761px] w-[782px] max-w-none"
            >
            <img
                src="{{ asset('images/catalog/hero-ellipse-right.svg') }}"
                alt=""
                class="absolute -top-[159px] left-[884px] h-[825px] w-[848px] max-w-none"
            >
        </div>

        <div class="relative z-10 mx-auto flex max-w-[1440px] flex-col items-start gap-3.5 px-4 py-6 md:gap-4 md:px-20 md:py-8">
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

            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[13px] leading-[1.2]">
                <a href="{{ route('catalog.index') }}" class="text-ink-soft transition hover:text-brand">
                    Katalog Obat
                </a>
                <span class="text-placeholder" aria-hidden="true">/</span>
                <span class="font-medium text-ink">Berdasarkan Pabrik</span>
            </nav>

            <h1 class="text-2xl font-semibold leading-[1.2] text-ink md:text-[28px]">
                Katalog Berdasarkan Pabrik
            </h1>

            <p class="text-sm leading-[1.2] text-ink-soft">
                {{ number_format($totals['manufacturers'], 0, ',', '.') }} pabrik · {{ number_format($totals['products'], 0, ',', '.') }} produk
            </p>

            <form
                method="GET"
                action="{{ route('catalog.manufacturers') }}"
                class="flex w-full max-w-[704px] items-center gap-3"
            >
                @if ($filter->letter !== '')
                    <input type="hidden" name="letter" value="{{ $filter->letter }}">
                @endif

                @if ($filter->sort !== 'products_desc')
                    <input type="hidden" name="sort" value="{{ $filter->sort }}">
                @endif

                @if ($perPage !== 12)
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                @endif

                <label class="flex h-[46px] min-w-0 flex-1 items-center gap-3 rounded-xl border border-line-input bg-white px-4 shadow-input focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/20 md:h-[52px] md:px-[18px]">
                    <span class="sr-only">Cari nama pabrik</span>
                    <img
                        src="{{ asset('images/catalog/icon-search-warm.svg') }}"
                        alt=""
                        class="size-[18px] shrink-0"
                        width="18"
                        height="18"
                        aria-hidden="true"
                    >
                    <input
                        type="search"
                        name="q"
                        value="{{ $filter->query }}"
                        placeholder="Cari nama pabrik...."
                        autocomplete="off"
                        class="w-full border-0 bg-transparent p-0 text-sm leading-[1.2] text-ink placeholder:text-placeholder focus:outline-none focus:ring-0"
                    >
                </label>

                <button
                    type="submit"
                    aria-label="Cari pabrik"
                    class="flex size-[46px] shrink-0 cursor-pointer items-center justify-center rounded-xl bg-brand transition hover:bg-brand-strong focus:outline-none focus:ring-2 focus:ring-brand/40 md:size-[52px]"
                >
                    <img
                        src="{{ asset('images/catalog/icon-search-white.svg') }}"
                        alt=""
                        class="size-5"
                        width="20"
                        height="20"
                        aria-hidden="true"
                    >
                </button>
            </form>
        </div>
    </section>

    <main class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 md:px-20 md:py-10 md:pb-20">
        <div class="relative z-30 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <nav aria-label="Indeks huruf pabrik" class="flex flex-wrap items-center gap-1.5">
                <a
                    href="{{ route('catalog.manufacturers', array_filter([
                        'q' => $filter->query !== '' ? $filter->query : null,
                        'sort' => $filter->sort !== 'products_desc' ? $filter->sort : null,
                        'per_page' => $perPage !== 12 ? $perPage : null,
                    ])) }}"
                    @class([
                        'inline-flex h-8 items-center justify-center rounded-[10px] border px-3.5 text-xs leading-[1.2] transition',
                        'border-brand bg-brand font-semibold text-white' => $filter->letter === '',
                        'border-line bg-white font-medium text-ink-soft hover:border-brand hover:text-ink' => $filter->letter !== '',
                    ])
                >
                    Semua
                </a>

                @foreach ($availableLetters as $letter)
                    <a
                        href="{{ route('catalog.manufacturers', array_filter([
                            'q' => $filter->query !== '' ? $filter->query : null,
                            'letter' => $letter,
                            'sort' => $filter->sort !== 'products_desc' ? $filter->sort : null,
                            'per_page' => $perPage !== 12 ? $perPage : null,
                        ])) }}"
                        @class([
                            'inline-flex size-8 items-center justify-center rounded-[10px] border text-xs leading-[1.2] transition',
                            'border-brand bg-brand font-semibold text-white' => $filter->letter === $letter,
                            'border-line bg-white font-medium text-ink-soft hover:border-brand hover:text-ink' => $filter->letter !== $letter,
                        ])
                    >
                        {{ $letter }}
                    </a>
                @endforeach
            </nav>

            <div class="ml-auto flex shrink-0 items-center gap-2.5">
                <span class="text-[13px] leading-[1.2] text-ink-soft">
                    Urutkan:
                </span>

                <div class="relative">
                    <button
                        id="manufacturer-sort-dropdown-button"
                        data-dropdown-toggle="manufacturer-sort-dropdown"
                        data-dropdown-placement="bottom-end"
                        type="button"
                        class="inline-flex cursor-pointer items-center gap-2.5 rounded-[10px] border border-line-input bg-white py-2 pr-3 pl-3.5 text-[13px] font-medium leading-[1.2] text-ink transition hover:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30"
                    >
                        <span>{{ $currentSortLabel }}</span>
                        <img
                            src="{{ asset('images/catalog/icon-chevron-down-warm.svg') }}"
                            alt=""
                            class="size-3.5 shrink-0"
                            width="14"
                            height="14"
                            aria-hidden="true"
                        >
                    </button>

                    <div
                        id="manufacturer-sort-dropdown"
                        class="z-30 hidden w-48 rounded-xl border border-line bg-white py-1 shadow-card"
                    >
                        <ul class="text-[13px] text-ink" aria-labelledby="manufacturer-sort-dropdown-button">
                            @foreach ($sortOptions as $sortKey => $sortLabel)
                                <li>
                                    <a
                                        href="{{ request()->fullUrlWithQuery(['sort' => $sortKey, 'page' => 1]) }}"
                                        @class([
                                            'block px-4 py-2 transition hover:bg-tile-coral',
                                            'bg-tile-coral font-semibold text-brand-strong' => $filter->sort === $sortKey,
                                        ])
                                    >
                                        {{ $sortLabel }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        @if ($manufacturers->isNotEmpty())
            <section aria-label="Daftar pabrik obat" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
                @foreach ($manufacturers as $manufacturer)
                    <x-catalog.manufacturer-card :manufacturer="$manufacturer" />
                @endforeach
            </section>

            <x-catalog.pagination-bar
                :paginator="$manufacturers"
                :per-page-options="$perPageOptions"
                :per-page="$perPage"
                item-label="pabrik"
            />
        @else
            <div class="rounded-3xl border border-line bg-white px-6 py-12 text-center shadow-product">
                <p class="text-base font-semibold text-ink">
                    Pabrik tidak ditemukan
                </p>
                <p class="mt-1.5 text-sm text-ink-muted">
                    Coba ubah kata kunci atau pilih huruf lain pada indeks pabrik.
                </p>
                <a
                    href="{{ route('catalog.manufacturers') }}"
                    class="mt-5 inline-flex items-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-strong"
                >
                    Lihat semua pabrik
                </a>
            </div>
        @endif

        <x-catalog.search-help-banner
            title="Tidak menemukan pabrik yang dicari?"
            description="Lihat seluruh produk dari semua pabrik di Semua Katalog."
            action-label="Semua katalog"
            :action-url="route('catalog.search')"
        />
    </main>
</x-layouts.app>
