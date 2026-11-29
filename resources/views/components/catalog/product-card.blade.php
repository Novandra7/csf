@props([
    'product',
])

<a
    href="{{ route('catalog.show', $product->slug) }}"
    class="group relative isolate flex h-full min-w-0 flex-col gap-3.5 overflow-hidden rounded-3xl border border-line bg-white p-3.5 shadow-product transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 sm:gap-5 sm:p-[21px] after:pointer-events-none after:absolute after:inset-0 after:-z-10 after:h-full after:w-full after:rounded-3xl after:-translate-y-[102%] after:bg-brand after:transition-all after:duration-700 hover:after:translate-y-0"
>
    <div class="{{ $product->imageBgClass ?? 'bg-white' }} flex h-[136px] w-full items-center justify-center overflow-hidden rounded-2xl p-2 sm:h-[216px]">
        <img
            src="{{ $product->imageUrl }}"
            alt="{{ $product->name }}"
            class="max-h-full max-w-full object-contain"
            loading="lazy"
        >
    </div>

    <div class="flex min-w-0 flex-1 flex-col gap-2.5 sm:gap-3.5">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            <span class="text-[10px] font-medium uppercase leading-[1.2] tracking-[0.88px] text-brand-strong transition-colors delay-150 duration-300 group-hover:text-white sm:text-[11px]">
                {{ $product->manufacturer }}
            </span>
            <img
                src="{{ asset('images/catalog/dot-warm.svg') }}"
                alt=""
                class="size-1 shrink-0 transition delay-150 duration-300 group-hover:brightness-0 group-hover:invert"
                width="4"
                height="4"
                aria-hidden="true"
            >
            <span class="text-[10px] uppercase leading-[1.2] tracking-[0.88px] text-ink-muted transition-colors delay-150 duration-300 group-hover:text-white/85 sm:text-[11px]">
                {{ $product->unit }}
            </span>
        </div>

        <div class="space-y-1">
            <h3 class="truncate text-base font-semibold leading-[1.2] text-[#292121] transition-colors delay-150 duration-300 group-hover:text-white sm:text-2xl">
                {{ $product->name }}
            </h3>
            <span class="sr-only">{{ $product->composition }}</span>
        </div>

        <div class="mt-auto pt-0.5">
            <x-catalog.stock-status :product="$product" :invert-count-on-group-hover="true" />
        </div>
    </div>
</a>
