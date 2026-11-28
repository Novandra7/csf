@props([
    'filter',
    'total',
    'relatedSearches',
    'perPage',
])

<section class="bg-gradient-to-r from-hero-start to-hero-end">
    <div class="mx-auto flex max-w-[1440px] flex-col items-start gap-3.5 px-4 py-6 md:gap-4 md:px-20 md:py-8">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[13px] leading-[1.2]">
            <a href="{{ route('catalog.index') }}" class="text-ink-soft transition hover:text-brand">
                Katalog Obat
            </a>
            <span class="text-placeholder" aria-hidden="true">/</span>
            <span class="font-medium text-ink">Hasil pencarian</span>
        </nav>

        <div id="search-hero-summary" class="space-y-3.5 md:space-y-4">
            <h1 class="text-2xl font-semibold leading-[1.2] text-ink md:text-[28px]">
                @if ($filter->query !== '')
                    Hasil pencarian untuk &ldquo;{{ $filter->query }}&rdquo;
                @else
                    Hasil pencarian katalog obat
                @endif
            </h1>

            <p class="text-sm leading-[1.2] text-ink-soft">
                {{ $total }} produk ditemukan
            </p>
        </div>

        <form
            method="GET"
            action="{{ route('catalog.search') }}"
            x-data="searchForm(@js($filter->query))"
            @submit.prevent="submitForm($el)"
            class="flex w-full flex-col items-start gap-3.5 md:gap-4"
        >
            <div id="search-hero-hidden-filters">
                @foreach ($filter->categories as $categorySlug)
                    <input type="hidden" name="categories[]" value="{{ $categorySlug }}">
                @endforeach

                @foreach ($filter->drugClasses as $drugClassValue)
                    <input type="hidden" name="drug_classes[]" value="{{ $drugClassValue }}">
                @endforeach

                @foreach ($filter->dosageForms as $dosageForm)
                    <input type="hidden" name="dosage_forms[]" value="{{ $dosageForm }}">
                @endforeach

                @if ($filter->inStockOnly)
                    <input type="hidden" name="in_stock" value="1">
                @endif

                @if ($filter->minPrice > 0)
                    <input type="hidden" name="min_price" value="{{ $filter->minPrice }}">
                @endif

                @if ($filter->maxPrice < 50000)
                    <input type="hidden" name="max_price" value="{{ $filter->maxPrice }}">
                @endif

                @if ($filter->sort !== 'relevant')
                    <input type="hidden" name="sort" value="{{ $filter->sort }}">
                @endif

                @if ($perPage !== 6)
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                @endif
            </div>

            <div class="flex w-full max-w-[704px] items-center gap-3">
                <label class="flex h-[46px] min-w-0 flex-1 items-center gap-3 rounded-xl border border-line-input bg-white px-4 shadow-input focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/20 md:h-[52px] md:px-[18px]">
                    <span class="sr-only">Cari obat</span>
                    <img
                        src="{{ asset('images/catalog/icon-search-muted.svg') }}"
                        alt=""
                        class="size-[18px] shrink-0"
                        width="18"
                        height="18"
                        aria-hidden="true"
                    >
                    <input
                        id="search-hero-query-input"
                        type="search"
                        name="q"
                        x-model="query"
                        @click="openModal()"
                        @focus="$el.blur(); openModal()"
                        placeholder="Cari nama obat, kandungan, atau kegunaan...."
                        autocomplete="off"
                        class="w-full cursor-pointer border-0 bg-transparent p-0 text-sm leading-[1.2] text-ink placeholder:text-placeholder focus:outline-none focus:ring-0"
                    >
                </label>

                <button
                    type="submit"
                    aria-label="Cari"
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
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="w-full text-[13px] leading-[1.2] text-ink-soft sm:w-auto">
                    Pencarian terkait:
                </span>

                @foreach ($relatedSearches as $keyword)
                    <button
                        type="button"
                        @click="applyKeyword(@js($keyword), $el.form, (form) => submitForm(form))"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-line-chip bg-white py-2 pr-3.5 pl-2.5 text-[13px] font-medium leading-[1.2] text-[#3d5551] transition hover:border-brand hover:text-ink"
                    >
                        <img
                            src="{{ asset('images/catalog/icon-search-chip.svg') }}"
                            alt=""
                            class="size-3.5 shrink-0"
                            width="14"
                            height="14"
                            aria-hidden="true"
                        >
                        <span>{{ $keyword }}</span>
                    </button>
                @endforeach
            </div>
        </form>
    </div>
</section>
