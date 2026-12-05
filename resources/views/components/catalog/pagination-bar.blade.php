@props([
    'paginator',
    'perPageOptions',
    'perPage',
    'itemLabel' => 'produk',
])

<div class="border-t border-line-divider pt-6">
    <div class="flex flex-col items-center gap-4 lg:flex-row lg:justify-between">
        <p class="text-sm leading-[1.2] text-ink-pagination sm:text-base">
            Menampilkan {{ number_format($paginator->firstItem() ?? 0, 0, ',', '.') }}-{{ number_format($paginator->lastItem() ?? 0, 0, ',', '.') }} dari {{ number_format($paginator->total(), 0, ',', '.') }} {{ $itemLabel }}
        </p>

        <div class="flex items-center gap-3.5">
            <span class="text-sm leading-[1.2] text-ink-pagination sm:text-base">
                Produk per halaman
            </span>

            <div class="relative">
                <button
                    id="per-page-dropdown-button"
                    data-dropdown-toggle="per-page-dropdown"
                    type="button"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-line-divider bg-white px-3.5 py-2 text-sm font-medium text-ink-pagination transition hover:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30"
                >
                    <span>{{ $perPage }} Produk</span>
                    <svg class="size-4 text-ink-soft" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4" />
                    </svg>
                </button>

                <div
                    id="per-page-dropdown"
                    class="z-30 hidden w-36 rounded-xl border border-line bg-white py-1 shadow-card"
                >
                    <ul class="text-sm text-ink-pagination" aria-labelledby="per-page-dropdown-button">
                        @foreach ($perPageOptions as $option)
                            <li>
                                <a
                                    href="{{ request()->fullUrlWithQuery(['per_page' => $option, 'page' => 1]) }}"
                                    data-search-nav
                                    @class([
                                        'block px-4 py-2 transition hover:bg-tile-coral',
                                        'bg-tile-coral font-semibold text-brand-strong' => $option === $perPage,
                                    ])
                                >
                                    {{ $option }} Produk
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <nav aria-label="Navigasi halaman katalog" class="flex items-center gap-4 sm:gap-6">
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    aria-label="Halaman sebelumnya"
                    class="flex size-[34px] cursor-not-allowed items-center justify-center rounded-[7px] bg-surface-pager text-ink-soft opacity-45"
                >
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12.5 5 7.5 10l5 5" />
                    </svg>
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    data-search-nav
                    aria-label="Halaman sebelumnya"
                    class="flex size-[34px] items-center justify-center rounded-[7px] bg-surface-pager text-ink-pagination transition hover:bg-tile-coral"
                >
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12.5 5 7.5 10l5 5" />
                    </svg>
                </a>
            @endif

            <span class="text-sm text-ink-pagination sm:hidden">
                Halaman <span class="font-semibold">{{ number_format($paginator->currentPage(), 0, ',', '.') }}</span> dari {{ number_format($paginator->lastPage(), 0, ',', '.') }}
            </span>

            <div class="hidden items-center gap-1.5 sm:flex">
                {{-- Middle links only: the first and last entries are the previous/next arrows rendered above and below. --}}
                @foreach ($paginator->onEachSide(1)->linkCollection()->slice(1, -1) as $link)
                    @if ($link['active'])
                        <span
                            aria-current="page"
                            class="flex size-[34px] items-center justify-center rounded-[7px] bg-brand text-sm font-medium text-white"
                        >
                            {{ $link['label'] }}
                        </span>
                    @elseif ($link['url'] === null)
                        <span class="flex size-[34px] items-center justify-center text-sm text-ink-soft" aria-hidden="true">
                            {{ $link['label'] }}
                        </span>
                    @else
                        <a
                            href="{{ $link['url'] }}"
                            data-search-nav
                            class="flex size-[34px] items-center justify-center rounded-[7px] bg-surface-pager text-sm text-ink-pagination transition hover:bg-tile-coral"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    data-search-nav
                    aria-label="Halaman berikutnya"
                    class="flex size-[34px] items-center justify-center rounded-[7px] bg-surface-pager text-ink-pagination transition hover:bg-tile-coral"
                >
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 5 5 5-5 5" />
                    </svg>
                </a>
            @else
                <span
                    aria-disabled="true"
                    aria-label="Halaman berikutnya"
                    class="flex size-[34px] cursor-not-allowed items-center justify-center rounded-[7px] bg-surface-pager text-ink-soft opacity-45"
                >
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 5 5 5-5 5" />
                    </svg>
                </span>
            @endif
        </nav>
    </div>
</div>
