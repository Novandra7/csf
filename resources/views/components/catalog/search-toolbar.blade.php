@props([
    'filter',
    'activeChips',
    'clearAllUrl',
    'sortOptions',
])

@php
    $currentSortLabel = $sortOptions[$filter->sort] ?? $sortOptions['relevant'];
    $activeCount = $filter->activeFilterCount();
@endphp

<div class="relative z-30 space-y-3">
    {{-- Mobile toolbar: Filter drawer trigger + Sort dropdown --}}
    <div class="flex items-center justify-between gap-3 lg:hidden">
        <button
            type="button"
            @click="mobileFilterOpen = true"
            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line-input bg-white px-3 py-2 text-xs font-medium text-ink transition hover:border-brand"
        >
            <img
                src="{{ asset('images/catalog/icon-filter-warm.svg') }}"
                alt=""
                class="size-4 shrink-0"
                width="16"
                height="16"
                aria-hidden="true"
            >
            <span>Filter</span>
            @if ($activeCount > 0)
                <span class="flex size-[18px] items-center justify-center rounded-full bg-brand text-[10px] font-semibold leading-none text-white">
                    {{ $activeCount }}
                </span>
            @endif
        </button>

        <div class="relative">
            <button
                id="mobile-sort-dropdown-button"
                data-dropdown-toggle="mobile-sort-dropdown"
                data-dropdown-placement="bottom-end"
                type="button"
                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line-input bg-white px-3 py-2 text-xs font-medium text-ink transition hover:border-brand"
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
                id="mobile-sort-dropdown"
                class="z-30 hidden w-44 rounded-xl border border-line bg-white py-1 shadow-card"
            >
                <ul class="text-xs text-ink" aria-labelledby="mobile-sort-dropdown-button">
                    @foreach ($sortOptions as $sortKey => $sortLabel)
                        <li>
                            <a
                                href="{{ request()->fullUrlWithQuery(['sort' => $sortKey, 'page' => 1]) }}"
                                data-search-nav
                                @class([
                                    'block px-3.5 py-2 transition hover:bg-tile-coral',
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

    {{-- Desktop toolbar & shared active filter chips --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @if ($activeChips !== [])
                <span class="hidden text-[13px] leading-[1.2] text-ink-soft lg:inline">
                    Filter aktif:
                </span>

                @foreach ($activeChips as $chip)
                    <a
                        href="{{ $chip['remove_url'] }}"
                        data-search-nav
                        class="inline-flex items-center gap-2 rounded-full border border-[#ede3de] bg-[#f6eeea] py-1.5 pr-2.5 pl-3.5 text-[13px] font-medium leading-[1.2] text-ink-soft transition hover:border-brand hover:text-ink"
                    >
                        <span>{{ $chip['label'] }}</span>
                        <img
                            src="{{ asset('images/catalog/icon-x-warm.svg') }}"
                            alt="Hapus filter {{ $chip['label'] }}"
                            class="size-3 shrink-0"
                            width="12"
                            height="12"
                        >
                    </a>
                @endforeach

                <a
                    href="{{ $clearAllUrl }}"
                    data-search-nav
                    class="px-1 text-xs font-medium leading-[1.2] text-brand hover:underline"
                >
                    Hapus semua
                </a>
            @endif
        </div>

        <div class="ml-auto hidden items-center gap-2.5 lg:flex">
            <span class="text-[13px] leading-[1.2] text-ink-soft">
                Urutkan:
            </span>

            <div class="relative">
                <button
                    id="desktop-sort-dropdown-button"
                    data-dropdown-toggle="desktop-sort-dropdown"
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
                    id="desktop-sort-dropdown"
                    class="z-30 hidden w-48 rounded-xl border border-line bg-white py-1 shadow-card"
                >
                    <ul class="text-[13px] text-ink" aria-labelledby="desktop-sort-dropdown-button">
                        @foreach ($sortOptions as $sortKey => $sortLabel)
                            <li>
                                <a
                                    href="{{ request()->fullUrlWithQuery(['sort' => $sortKey, 'page' => 1]) }}"
                                    data-search-nav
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
</div>
