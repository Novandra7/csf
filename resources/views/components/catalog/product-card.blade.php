@props([
    'product',
    'showWishlist' => false,
])

<article class="flex min-w-0 flex-col gap-3.5 rounded-3xl border border-line bg-white p-3.5 shadow-product transition hover:border-brand/30 sm:gap-5 sm:p-[21px]">
    <div class="{{ $product->imageBgClass ?? 'bg-surface-muted' }} relative flex h-[128px] w-full items-center justify-center overflow-hidden rounded-2xl p-2.5 sm:h-[216px] sm:p-3">
        <img
            src="{{ $product->imageUrl }}"
            alt="{{ $product->name }}"
            class="max-h-full max-w-full object-contain"
            loading="lazy"
        >

        @if ($showWishlist)
            {{-- shortcut: state simpan masih client-side Alpine sebelum tabel saved_products aktif --}}
            <button
                type="button"
                x-data="wishlistToggle(@js($product->isSaved))"
                @click.prevent="toggle()"
                :aria-pressed="saved.toString()"
                aria-label="Simpan {{ $product->name }}"
                class="absolute top-2.5 right-2.5 flex size-8 cursor-pointer items-center justify-center rounded-full bg-white shadow-xs transition hover:scale-105 lg:hidden"
            >
                <svg
                    class="size-4 transition"
                    :class="saved ? 'fill-[#e0524c] text-[#e0524c]' : 'fill-none text-ink'"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                </svg>
            </button>
        @endif
    </div>

    <div class="flex min-w-0 flex-1 flex-col gap-2.5 sm:gap-3.5">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            <span class="text-[10px] font-medium uppercase leading-[1.2] tracking-[0.08em] text-brand-strong sm:text-[11px]">
                {{ $product->drugClass->label() }}
            </span>
            <img
                src="{{ asset('images/catalog/dot.svg') }}"
                alt=""
                class="size-1 shrink-0"
                width="4"
                height="4"
                aria-hidden="true"
            >
            <span class="text-[10px] uppercase leading-[1.2] tracking-[0.08em] text-ink-muted sm:text-[11px]">
                {{ $product->dosageForm }}
            </span>
        </div>

        <div class="space-y-1">
            <h3 class="truncate text-base font-semibold leading-[1.2] text-ink sm:text-2xl">
                {{ $product->name }}
            </h3>
            <p class="truncate text-xs leading-[1.4] text-ink-muted sm:text-[13px]">
                {{ $product->composition }}
            </p>
        </div>

        <div class="mt-auto space-y-2 sm:space-y-2.5">
            <div class="flex flex-wrap items-baseline gap-1.5 sm:gap-2">
                <span class="text-base font-semibold leading-[1.2] text-brand-strong sm:text-2xl">
                    {{ $product->formattedPrice() }}
                </span>
                <span class="text-[11px] leading-[1.2] text-brand-subtle">
                    per {{ $product->unit }}
                </span>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-x-2 gap-y-1 text-[10px] font-medium leading-[1.2] sm:text-[11px]">
                @if ($product->isInStock())
                    <span class="inline-flex items-center gap-1.5 text-brand-strong">
                        <img
                            src="{{ asset('images/catalog/status-dot.svg') }}"
                            alt=""
                            class="size-2 shrink-0"
                            width="8"
                            height="8"
                            aria-hidden="true"
                        >
                        Stok tersedia
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-ink-muted">
                        <span class="size-2 shrink-0 rounded-full bg-line-divider" aria-hidden="true"></span>
                        Stok habis
                    </span>
                @endif

                <span class="text-ink-soft">
                    {{ $product->stock }} produk
                </span>
            </div>
        </div>
    </div>
</article>
