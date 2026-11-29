<div
    x-data="searchModal(@js([
        'defaultRecent' => $defaultRecentSearches,
        'relatedKeywords' => $relatedKeywords,
        'searchUrl' => $searchUrl,
        'suggestionsUrl' => $suggestionsUrl,
    ]))"
    @keydown.escape.window="close()"
    @keydown.arrow-down.prevent="if (isOpen && isTyping) moveSelection(1)"
    @keydown.arrow-up.prevent="if (isOpen && isTyping) moveSelection(-1)"
>
    <div
        x-show="isOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="Pencarian obat"
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto px-4 pt-[72px] pb-6 md:pt-[88px]"
    >
        <div
            x-show="isOpen"
            x-transition.opacity
            @click="close()"
            class="fixed inset-0 bg-[#1f1918]/50 backdrop-blur-[3px]"
        ></div>

        <div
            x-show="isOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative z-10 w-full max-w-[358px] overflow-hidden rounded-[20px] border border-line bg-white shadow-[0px_12px_32px_0px_rgba(31,25,24,0.22)] md:max-w-[720px] md:rounded-[24px] md:shadow-[0px_24px_60px_0px_rgba(21,62,59,0.18)]"
        >
            {{-- Modal search bar --}}
            <div class="flex items-center gap-2.5 px-4 py-3.5 md:gap-3.5 md:px-6 md:py-[18px]">
                <img
                    src="{{ asset('images/catalog/icon-search-coral.svg') }}"
                    alt=""
                    class="size-[22px] shrink-0"
                    width="22"
                    height="22"
                    aria-hidden="true"
                >

                <form @submit.prevent="submitModal()" class="flex min-w-0 flex-1 items-center">
                    <label for="search-modal-input" class="sr-only">Cari nama obat, kandungan, atau kegunaan</label>
                    <input
                        id="search-modal-input"
                        x-ref="modalSearchInput"
                        type="text"
                        x-model="query"
                        placeholder="Cari nama obat, kandungan, atau kegunaan..."
                        autocomplete="off"
                        class="w-full border-0 bg-transparent p-0 text-[15px] leading-[1.2] text-ink placeholder:text-placeholder focus:outline-none focus:ring-0 md:text-base"
                    >
                </form>

                {{-- Desktop clear button (visible only while typing) --}}
                <button
                    type="button"
                    x-show="query.length > 0"
                    @click="clearQuery()"
                    aria-label="Hapus kata kunci"
                    class="hidden size-6 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#f6eeea] transition hover:bg-tile-coral md:flex"
                >
                    <img
                        src="{{ asset('images/catalog/icon-x-warm.svg') }}"
                        alt=""
                        class="size-3"
                        width="12"
                        height="12"
                        aria-hidden="true"
                    >
                </button>

                {{-- Mobile clear / close button --}}
                <button
                    type="button"
                    @click="clearOrClose()"
                    aria-label="Hapus atau tutup pencarian"
                    class="flex size-[22px] shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#f6eeea] transition hover:bg-tile-coral md:hidden"
                >
                    <img
                        src="{{ asset('images/catalog/icon-x-warm.svg') }}"
                        alt=""
                        class="size-3"
                        width="12"
                        height="12"
                        aria-hidden="true"
                    >
                </button>

                {{-- Desktop Esc keycap --}}
                <button
                    type="button"
                    @click="close()"
                    class="hidden shrink-0 cursor-pointer items-center justify-center rounded-[6px] border border-[#ede3de] bg-white px-[7px] py-1 text-[11px] font-medium leading-[1.2] text-ink-soft transition hover:border-brand hover:text-ink md:inline-flex"
                >
                    Esc
                </button>
            </div>

            <div class="h-px w-full bg-[#ede3de]"></div>

            {{-- State 1: Awal (query < 2 chars) --}}
            <div x-show="!isTyping">
                <div class="flex flex-col gap-5 p-4 md:gap-6 md:p-6">
                    <div x-show="recentSearches.length > 0" class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-medium leading-[1.2] tracking-[1.4px] text-[#d9604f] uppercase">
                                PENCARIAN TERAKHIR
                            </span>
                            <button
                                type="button"
                                @click="clearRecent()"
                                class="cursor-pointer text-xs font-medium leading-[1.2] text-brand hover:underline"
                            >
                                Hapus riwayat
                            </button>
                        </div>

                        <div class="flex flex-col gap-1">
                            <template x-for="item in recentSearches" :key="item">
                                <div class="flex items-center gap-3 rounded-xl px-0 py-1.5 transition hover:bg-surface-page md:px-3 md:py-2">
                                    <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[10px] bg-[#f6eeea] md:size-9">
                                        <img
                                            src="{{ asset('images/catalog/icon-clock-warm.svg') }}"
                                            alt=""
                                            class="size-[18px]"
                                            width="18"
                                            height="18"
                                            aria-hidden="true"
                                        >
                                    </div>
                                    <button
                                        type="button"
                                        @click="goToSearch(item)"
                                        x-text="item"
                                        class="min-w-0 flex-1 cursor-pointer truncate text-left text-sm font-medium leading-[1.2] text-ink"
                                    ></button>
                                    <button
                                        type="button"
                                        @click.stop="removeRecent(item)"
                                        :aria-label="'Hapus riwayat ' + item"
                                        class="flex size-6 shrink-0 cursor-pointer items-center justify-center rounded-md text-ink-soft transition hover:bg-surface-pager hover:text-ink"
                                    >
                                        <img
                                            src="{{ asset('images/catalog/icon-x-warm.svg') }}"
                                            alt=""
                                            class="size-3.5"
                                            width="14"
                                            height="14"
                                            aria-hidden="true"
                                        >
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <span class="text-[10px] font-medium leading-[1.2] tracking-[1.4px] text-[#d9604f] uppercase">
                            PENCARIAN POPULER
                        </span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($popularSearches as $popular)
                                <button
                                    type="button"
                                    @click="goToSearch(@js($popular))"
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-line-chip bg-white py-2 pr-3.5 pl-2.5 text-[13px] font-medium leading-[1.2] text-ink-soft transition hover:border-brand hover:text-ink"
                                >
                                    <img
                                        src="{{ asset('images/catalog/icon-trend-coral.svg') }}"
                                        alt=""
                                        class="size-3.5 shrink-0"
                                        width="14"
                                        height="14"
                                        aria-hidden="true"
                                    >
                                    <span>{{ $popular }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <span class="text-[10px] font-medium leading-[1.2] tracking-[1.4px] text-[#d9604f] uppercase">
                            TELUSURI KATEGORI
                        </span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($categoryChips as $categoryChip)
                                <a
                                    href="{{ $categoryChip['url'] }}"
                                    class="inline-flex items-center rounded-full border border-[#ede3de] bg-[#f6eeea] px-3.5 py-2 text-[13px] font-medium leading-[1.2] text-ink-soft transition hover:border-brand hover:text-ink"
                                >
                                    {{ $categoryChip['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="h-px w-full bg-[#ede3de]"></div>

                <div class="flex items-center justify-between bg-[#fbf8f6] px-4 py-3 md:px-6">
                    <div class="hidden items-center gap-5 md:flex">
                        <div class="flex items-center gap-1.5">
                            <span class="rounded-[6px] border border-[#ede3de] bg-white px-[7px] py-1 text-[11px] font-medium leading-[1.2] text-ink-soft">
                                Esc
                            </span>
                            <span class="text-xs leading-[1.2] text-ink-soft">Tutup</span>
                        </div>
                    </div>

                    <span class="text-xs leading-[1.2] text-placeholder">
                        Ketik minimal 2 huruf
                    </span>
                </div>
            </div>

            {{-- State 2: Mengetik (query >= 2 chars) --}}
            <div x-show="isTyping">
                <div class="max-h-[480px] space-y-4 overflow-y-auto p-4 md:max-h-none md:p-4">
                    <div class="flex items-center justify-between md:px-2">
                        <span class="text-[10px] font-medium leading-[1.2] tracking-[1.4px] text-[#d9604f] uppercase">
                            PRODUK
                        </span>
                        <span
                            class="text-xs leading-[1.2] text-placeholder"
                            x-text="displayedProducts.length + ' hasil'"
                        ></span>
                    </div>

                    <div x-show="displayedProducts.length > 0" class="grid grid-cols-1 gap-2.5 md:grid-cols-2 md:gap-3">
                        <template x-for="(product, index) in displayedProducts" :key="product.slug">
                            <div
                                @click="goToProduct(product)"
                                @mouseenter="selectedIndex = index"
                                :class="selectedIndex === index
                                    ? 'border-brand shadow-[0px_6px_8px_rgba(21,62,59,0.1)]'
                                    : 'border-line shadow-[0px_6px_8px_rgba(21,62,59,0.05)]'"
                                class="group relative isolate flex cursor-pointer items-center gap-3.5 overflow-hidden rounded-2xl border bg-white p-3 transition-all duration-300 after:pointer-events-none after:absolute after:inset-0 after:-z-10 after:h-full after:w-full after:rounded-2xl after:-translate-y-[102%] after:bg-brand after:transition-all after:duration-700 hover:after:translate-y-0"
                            >
                                <div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#f6eeea] p-1.5 md:size-20">
                                    <img
                                        :src="product.imageUrl"
                                        :alt="product.name"
                                        class="max-h-full max-w-full object-contain"
                                    >
                                </div>

                                <div class="flex min-w-0 flex-1 flex-col gap-1.5">
                                    <div class="flex items-center gap-1.5">
                                        <span
                                            class="truncate text-[10px] font-medium leading-[1.2] tracking-[0.88px] text-brand-strong uppercase transition-colors delay-150 duration-300 group-hover:text-white md:text-[11px]"
                                            x-text="product.manufacturer"
                                        ></span>
                                        <img
                                            src="{{ asset('images/catalog/dot-warm.svg') }}"
                                            alt=""
                                            class="size-1 shrink-0 transition delay-150 duration-300 group-hover:brightness-0 group-hover:invert"
                                            width="4"
                                            height="4"
                                            aria-hidden="true"
                                        >
                                        <span
                                            class="truncate text-[10px] leading-[1.2] tracking-[0.88px] text-ink-muted uppercase transition-colors delay-150 duration-300 group-hover:text-white/85 md:text-[11px]"
                                            x-text="product.unit"
                                        ></span>
                                    </div>

                                    <p class="truncate text-[15px] font-semibold leading-[1.2] text-ink transition-colors delay-150 duration-300 group-hover:text-white md:text-base">
                                        <span x-text="highlightParts(product.name).before"></span><span class="text-brand transition-colors delay-150 duration-300 group-hover:text-white" x-text="highlightParts(product.name).match"></span><span x-text="highlightParts(product.name).after"></span>
                                    </p>

                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-0.5">
                                        <span
                                            :class="product.stockLevel === 'safe'
                                                ? 'bg-[#e3f4ea] text-[#157a45]'
                                                : (product.stockLevel === 'low' ? 'bg-[#fff1dc] text-[#b96a00]' : 'bg-[#fde8e6] text-[#c0392b]')"
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold leading-[1.2]"
                                        >
                                            <span
                                                :class="product.stockLevel === 'safe'
                                                    ? 'bg-[#157a45]'
                                                    : (product.stockLevel === 'low' ? 'bg-[#b96a00]' : 'bg-[#c0392b]')"
                                                class="size-[7px] shrink-0 rounded-full"
                                                aria-hidden="true"
                                            ></span>
                                            <span x-text="product.stockBadgeLabel"></span>
                                        </span>

                                        <span
                                            class="text-[10px] font-medium leading-[1.2] text-ink-soft transition-colors delay-150 duration-300 group-hover:text-white/90"
                                            x-text="product.stockCountLabel"
                                        ></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div
                        x-show="!isLoading && displayedProducts.length === 0"
                        class="rounded-2xl border border-line bg-surface-page px-4 py-6 text-center"
                    >
                        <p class="text-sm font-medium text-ink">
                            Tidak ada obat yang cocok dengan kata kunci tersebut.
                        </p>
                        <p class="mt-1 text-xs text-ink-muted">
                            Coba kata kunci lain atau tekan tombol di bawah untuk melihat semua katalog.
                        </p>
                    </div>

                    <div class="space-y-3 md:px-2 md:py-1">
                        <span class="block text-[10px] font-medium leading-[1.2] tracking-[1.4px] text-[#d9604f] uppercase">
                            KATA KUNCI TERKAIT
                        </span>

                        <div class="flex flex-wrap gap-2">
                            @foreach ($relatedKeywords as $keyword)
                                <button
                                    type="button"
                                    @click="goToSearch(@js($keyword))"
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-line-chip bg-white py-2 pr-3.5 pl-2.5 text-[13px] font-medium leading-[1.2] text-ink-soft transition hover:border-brand hover:text-ink"
                                >
                                    <img
                                        src="{{ asset('images/catalog/icon-search-chip-coral.svg') }}"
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
                    </div>
                </div>

                <div class="h-px w-full bg-[#ede3de]"></div>

                <div class="flex items-center justify-between bg-[#fbf8f6] px-4 py-3 md:px-6">
                    <div class="hidden items-center gap-5 md:flex">
                        <div class="flex items-center gap-1.5">
                            <span class="rounded-[6px] border border-[#ede3de] bg-white px-[7px] py-1 text-[11px] font-medium leading-[1.2] text-ink-soft">
                                Esc
                            </span>
                            <span class="text-xs leading-[1.2] text-ink-soft">Tutup</span>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="goToSearch(query)"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand px-4 py-3 text-[13px] font-semibold leading-[1.2] text-white shadow-[0px_8px_10px_rgba(226,87,76,0.25)] transition hover:bg-brand-strong md:w-auto md:py-2.5"
                    >
                        <span x-text="'Lihat semua hasil untuk \u201C' + query.trim() + '\u201D'"></span>
                        <img
                            src="{{ asset('images/catalog/icon-arrow-right-white.svg') }}"
                            alt=""
                            class="size-4 shrink-0"
                            width="16"
                            height="16"
                            aria-hidden="true"
                        >
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
