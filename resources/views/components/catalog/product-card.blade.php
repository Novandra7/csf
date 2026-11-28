@props([
    'product',
])

<article class="flex min-w-0 flex-col gap-3.5 rounded-3xl border border-line bg-white p-3.5 shadow-product transition hover:border-brand/30 sm:gap-5 sm:p-[21px]">
    <div class="{{ $product->imageBgClass ?? 'bg-surface-muted' }} flex h-[128px] w-full items-center justify-center overflow-hidden rounded-2xl p-2.5 sm:h-[216px] sm:p-3">
        <img
            src="{{ $product->imageUrl }}"
            alt="{{ $product->name }}"
            class="max-h-full max-w-full object-contain"
            loading="lazy"
        >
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
