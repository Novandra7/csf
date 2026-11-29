<x-layouts.app :title="$product->name . ' — Cahaya Sintesa Farma'">
    <div class="flex flex-col gap-10 bg-white pb-10">
        <x-catalog.hero-search :show-popular-searches="false" />

        <main class="mx-auto flex w-full max-w-[1440px] flex-col gap-6 px-8 md:px-20">
            <nav aria-label="Breadcrumb" class="overflow-x-auto text-sm leading-normal text-[#6b7280] md:text-md">
                <ol class="flex items-center whitespace-nowrap">
                    <li>
                        <a href="{{ route('catalog.index') }}" class="transition hover:text-brand">
                            Beranda
                        </a>
                    </li>
                    <li aria-hidden="true" class="mx-2 md:mx-3">›</li>
                    <li>
                        <a href="{{ route('catalog.search') }}" class="transition hover:text-brand">
                            Semua Katalog
                        </a>
                    </li>
                    <li aria-hidden="true" class="mx-2 md:mx-3">›</li>
                    <li aria-current="page" class="text-black">
                        {{ $product->name }}
                    </li>
                </ol>
            </nav>

            <section
                aria-labelledby="product-detail-heading"
                class="flex w-full flex-col gap-12 rounded-2xl border border-[#e5e9ef] bg-white p-8 shadow-card lg:flex-row lg:items-center"
            >
                <div class="flex w-full shrink-0 items-center justify-center rounded-2xl bg-white lg:size-[520px]">
                    <div class="flex size-[220px] items-center justify-center overflow-hidden lg:size-[464px]">
                        <img
                            src="{{ $product->imageUrl }}"
                            alt="{{ $product->name }}"
                            width="464"
                            height="464"
                            class="size-full object-contain"
                        >
                    </div>
                </div>

                <div class="flex min-w-0 flex-1 flex-col gap-10">
                    <div class="flex flex-col gap-5">
                        <h1
                            id="product-detail-heading"
                            class="text-2xl font-semibold leading-[1.2] text-ink md:text-[40px]"
                        >
                            {{ $product->name }}
                        </h1>

                        <x-catalog.stock-status :product="$product" size="lg" />

                        <hr class="h-px w-full border-0 bg-[#e5e9ef]">

                        <div class="flex flex-col gap-[18px]">
                            <h2 class="text-xl font-bold leading-normal text-[#111827]">
                                Detail Produk
                            </h2>

                            <dl class="flex flex-col gap-6 text-sm leading-5">
                                <div class="flex items-start gap-4">
                                    <dt class="w-[140px] shrink-0 font-normal text-black">
                                        Kelompok
                                    </dt>
                                    <span aria-hidden="true" class="shrink-0 text-black">:</span>
                                    <dd class="min-w-0 flex-1 font-semibold text-[#111827]">
                                        {{ $product->manufacturer }}
                                    </dd>
                                </div>

                                <div class="flex items-start gap-4">
                                    <dt class="w-[140px] shrink-0 font-normal text-black">
                                        Satuan
                                    </dt>
                                    <span aria-hidden="true" class="shrink-0 text-black">:</span>
                                    <dd class="min-w-0 flex-1 font-semibold text-[#111827]">
                                        {{ $product->unit }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="flex flex-col gap-[18px] text-[#111827]">
                        <h2 class="text-xl font-bold leading-normal">
                            Deskripsi Produk
                        </h2>
                        <p class="text-justify text-sm leading-[22px]">
                            {{ $product->descriptionText() }}
                        </p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</x-layouts.app>
