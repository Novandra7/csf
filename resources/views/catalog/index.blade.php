<x-layouts.app title="Katalog Obat">
    <x-catalog.hero-search />

    <main class="mx-auto max-w-[1440px] space-y-10 px-4 py-6 md:px-14 md:py-10">
        {{-- shortcut: halaman daftar pabrik obat belum dibuat --}}
        <section aria-label="Menu katalog" class="grid gap-4 md:grid-cols-2 md:gap-6">
            <x-catalog.menu-card
                title="Semua Katalog"
                description="Lihat seluruh obat dalam satu daftar lengkap, lalu saring sesuai kebutuhan."
                :href="route('catalog.search')"
                tone="coral"
                :icon="asset('images/catalog/menu-catalog-pill.png')"
                :arrow-icon="asset('images/catalog/icon-arrow-right-coral.svg')"
            />

            <x-catalog.menu-card
                title="Berdasarkan Pabrik Obat"
                description="Telusuri obat berdasarkan produsen atau pabrik pembuatnya."
                href="#"
                tone="blue"
                :icon="asset('images/catalog/menu-factory-pharmacy.png')"
                :arrow-icon="asset('images/catalog/icon-arrow-right-blue.svg')"
            />
        </section>

        <section aria-labelledby="catalog-products-heading" class="space-y-6">
            <div class="space-y-2 md:space-y-3">
                <p class="text-xs leading-[1.2] tracking-[0.1em] text-brand uppercase sm:text-base">
                    PRODUK KAMI
                </p>
                <h1
                    id="catalog-products-heading"
                    class="text-2xl font-semibold leading-[1.2] text-black md:text-[32px]"
                >
                    Katalog Produk
                </h1>
            </div>

            <div class="space-y-8 md:space-y-10">
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    @foreach ($products as $product)
                        <x-catalog.product-card :product="$product" />
                    @endforeach
                </div>

                <x-catalog.pagination-bar
                    :paginator="$products"
                    :per-page-options="$perPageOptions"
                    :per-page="$perPage"
                />
            </div>
        </section>

        <section aria-labelledby="health-categories-heading" class="space-y-6">
            <h2
                id="health-categories-heading"
                class="text-2xl font-semibold leading-[1.2] text-black md:text-[32px]"
            >
                Kategori Produk
            </h2>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:gap-5">
                @foreach ($categories as $category)
                    <x-catalog.category-card :category="$category" />
                @endforeach
            </div>
        </section>

        <x-catalog.procurement-notice />
    </main>
</x-layouts.app>
