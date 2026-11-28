<section aria-labelledby="search-help-heading">
    <div class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-[#dfe8e3] bg-[#eef4f1] px-5 py-5 sm:flex-row sm:items-center sm:px-6">
        <div class="space-y-1">
            <h2
                id="search-help-heading"
                class="text-[15px] font-semibold leading-[1.3] text-ink"
            >
                Tidak menemukan obat yang dicari?
            </h2>
            <p class="text-[13px] leading-[1.4] text-ink-soft">
                Coba kata kunci lain atau telusuri berdasarkan kategori kesehatan.
            </p>
        </div>

        <a
            href="{{ route('catalog.index') }}#health-categories-heading"
            class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-line-chip bg-white px-4 py-2.5 text-[13px] font-semibold leading-[1.2] text-brand transition hover:border-brand"
        >
            <span>Lihat kategori</span>
            <img
                src="{{ asset('images/catalog/icon-arrow-right-teal.svg') }}"
                alt=""
                class="size-4 shrink-0"
                width="16"
                height="16"
                aria-hidden="true"
            >
        </a>
    </div>
</section>
