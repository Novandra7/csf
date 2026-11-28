<x-layouts.app title="Hasil Pencarian — Cahaya Sintesa Farma">
    <x-site.navbar />

    <div
        x-data="catalogSearchPage()"
        @click="handleLinkClick($event)"
        @keydown.escape.window="mobileFilterOpen = false"
    >
        <x-catalog.search-hero
            :filter="$filter"
            :total="$products->total()"
            :related-searches="$relatedSearches"
            :per-page="$perPage"
        />

        <main class="mx-auto max-w-[1440px] px-4 py-6 md:px-20 md:py-10">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:gap-8">
                {{-- Desktop filter sidebar --}}
                <aside
                    id="desktop-filter-sidebar"
                    aria-label="Filter pencarian"
                    class="hidden w-[280px] shrink-0 rounded-[20px] border border-line bg-white p-6 shadow-product lg:block"
                >
                    <x-catalog.search-filter-sidebar
                        :filter="$filter"
                        :facets="$facets"
                        :category-options="$categoryOptions"
                        :drug-class-options="$drugClassOptions"
                        :dosage-forms="$dosageForms"
                        :clear-all-url="$clearAllUrl"
                        :per-page="$perPage"
                        mode="desktop"
                    />
                </aside>

                {{-- Mobile filter slide-over drawer --}}
                <div
                    x-show="mobileFilterOpen"
                    x-cloak
                    class="fixed inset-0 z-50 lg:hidden"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Filter pencarian"
                >
                    <div
                        x-show="mobileFilterOpen"
                        x-transition.opacity
                        @click="mobileFilterOpen = false"
                        class="fixed inset-0 bg-ink/40 backdrop-blur-[1px]"
                    ></div>

                    <div
                        id="mobile-filter-sidebar"
                        x-show="mobileFilterOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="translate-y-full"
                        x-transition:enter-end="translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="translate-y-0"
                        x-transition:leave-end="translate-y-full"
                        class="fixed inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto rounded-t-3xl border-t border-line bg-white p-6 shadow-card"
                    >
                        <x-catalog.search-filter-sidebar
                            :filter="$filter"
                            :facets="$facets"
                            :category-options="$categoryOptions"
                            :drug-class-options="$drugClassOptions"
                            :dosage-forms="$dosageForms"
                            :clear-all-url="$clearAllUrl"
                            :per-page="$perPage"
                            mode="mobile"
                        />
                    </div>
                </div>

                {{-- Results column --}}
                <div class="min-w-0 flex-1 space-y-6">
                    <div
                        id="search-results-region"
                        :class="{ 'pointer-events-none opacity-60 transition-opacity': isLoading }"
                        class="space-y-6"
                    >
                        <x-catalog.search-toolbar
                            :filter="$filter"
                            :active-chips="$activeChips"
                            :clear-all-url="$clearAllUrl"
                            :sort-options="$sortOptions"
                        />

                        @if ($products->isNotEmpty())
                            <div class="grid grid-cols-2 gap-3 md:gap-4 xl:grid-cols-3">
                                @foreach ($products as $product)
                                    <x-catalog.product-card :product="$product" :show-wishlist="true" />
                                @endforeach
                            </div>

                            <x-catalog.pagination-bar
                                :paginator="$products"
                                :per-page-options="$perPageOptions"
                                :per-page="$perPage"
                            />
                        @else
                            <div class="rounded-3xl border border-line bg-white px-6 py-12 text-center shadow-product">
                                <p class="text-base font-semibold text-ink">
                                    Produk tidak ditemukan
                                </p>
                                <p class="mt-1.5 text-sm text-ink-muted">
                                    Coba ubah kata kunci atau reset filter yang sedang aktif.
                                </p>
                                <a
                                    href="{{ route('catalog.search') }}"
                                    data-search-nav
                                    class="mt-5 inline-flex items-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-strong"
                                >
                                    Reset semua filter
                                </a>
                            </div>
                        @endif
                    </div>

                    <x-catalog.search-help-banner />
                </div>
            </div>
        </main>
    </div>
</x-layouts.app>
