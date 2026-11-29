@props([
    'manufacturer',
])

@php
    $initialsClasses = $manufacturer->tone === 'amber'
        ? 'bg-[#fff1dc] text-[#d9801a]'
        : 'bg-[#fdece8] text-brand-strong';
@endphp

<a
    href="{{ route('catalog.search', ['q' => $manufacturer->name]) }}"
    class="group relative isolate flex h-full min-w-0 flex-col gap-4 overflow-hidden rounded-[20px] border border-line bg-white px-[22px] pt-[22px] pb-5 shadow-[0px_8px_20px_0px_rgba(41,33,33,0.06)] transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 after:pointer-events-none after:absolute after:inset-0 after:-z-10 after:h-full after:w-full after:rounded-[20px] after:-translate-y-[102%] after:bg-brand after:transition-all after:duration-700 hover:after:translate-y-0"
>
    <div class="flex items-center gap-3.5">
        <div class="{{ $initialsClasses }} flex size-[52px] shrink-0 items-center justify-center rounded-2xl text-[17px] font-semibold leading-none">
            {{ $manufacturer->initials }}
        </div>

        <h2 class="min-w-0 flex-1 truncate text-[17px] font-semibold leading-[1.25] text-ink transition-colors delay-150 duration-300 group-hover:text-white">
            {{ $manufacturer->name }}
        </h2>
    </div>

    <div class="flex items-start gap-6 leading-[1.2]">
        <div class="flex flex-col gap-0.5">
            <span class="text-xl font-semibold text-ink transition-colors delay-150 duration-300 group-hover:text-white">
                {{ number_format($manufacturer->productCount, 0, ',', '.') }}
            </span>
            <span class="text-[10px] font-medium tracking-[1px] text-placeholder uppercase transition-colors delay-150 duration-300 group-hover:text-white/85">
                PRODUK
            </span>
        </div>

        <div class="flex flex-col gap-0.5">
            <span class="text-xl font-semibold text-ink transition-colors delay-150 duration-300 group-hover:text-white">
                {{ number_format($manufacturer->stockUnits, 0, ',', '.') }}
            </span>
            <span class="text-[10px] font-medium tracking-[1px] text-placeholder uppercase transition-colors delay-150 duration-300 group-hover:text-white/85">
                UNIT STOK
            </span>
        </div>
    </div>

    <div class="h-px w-full bg-line transition-colors delay-150 duration-300 group-hover:bg-white/25"></div>

    <div class="mt-auto flex items-center justify-between gap-2">
        <span class="text-sm font-semibold leading-[1.2] text-brand transition-colors delay-150 duration-300 group-hover:text-white">
            Lihat produk
        </span>

        <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#fdece8] transition duration-300 group-hover:translate-x-0.5 group-hover:bg-white">
            <img
                src="{{ asset('images/catalog/icon-arrow-right-coral-sm.svg') }}"
                alt=""
                class="size-3.5"
                width="14"
                height="14"
                aria-hidden="true"
            >
        </span>
    </div>
</a>
