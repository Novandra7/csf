<footer class="relative overflow-hidden bg-footer-bg">
    <img src="{{ asset('images/catalog/footer-glow-right.svg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute top-[-290px] right-[-90px] w-[640px] max-w-none">
    <img src="{{ asset('images/catalog/footer-glow-left.svg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute top-[-42px] left-[-262px] w-[520px] max-w-none">

    <div class="relative mx-auto flex max-w-[1440px] flex-col gap-10 px-4 pt-10 pb-8 md:px-14 md:pt-16 md:pb-11 lg:flex-row lg:items-start lg:justify-between lg:gap-8">
        <a href="{{ route('catalog.index') }}" class="flex shrink-0 flex-col items-start gap-4 lg:w-[310px]">
            <img
                src="{{ asset('images/catalog/logo-csf.png') }}"
                alt=""
                class="h-20 w-[104px] object-contain md:h-[106px] md:w-[138px]"
                width="138"
                height="106"
            >
            <span class="text-lg font-bold leading-[1.25] text-black md:text-xl">PT. Cahaya Sintesa Farma</span>
        </a>

        <nav aria-label="Tautan cepat" class="flex shrink-0 flex-col gap-3 lg:w-[170px]">
            <p class="text-[11px] font-semibold leading-[1.2] tracking-[1.54px] text-footer-heading uppercase">Tautan cepat</p>
            @foreach (['Semua Katalog' => route('catalog.search'), 'Berdasarkan Pabrik' => route('catalog.manufacturers')] as $label => $url)
                <a href="{{ $url }}" class="inline-flex items-center gap-1.5 text-[13px] leading-[1.3] text-ink transition hover:text-brand">
                    {{ $label }}
                    <img src="{{ asset('images/catalog/icon-arrow-right-footer.svg') }}" alt="" aria-hidden="true" class="size-3" width="12" height="12">
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 flex-col gap-3">
            <div class="flex items-center gap-2.5">
                <span class="flex size-8 items-center justify-center rounded-[10px] bg-footer-accent/18">
                    <img src="{{ asset('images/catalog/icon-shield-footer.svg') }}" alt="" aria-hidden="true" class="size-4" width="16" height="16">
                </span>
                <p class="text-[11px] font-semibold leading-[1.2] tracking-[1.54px] text-footer-heading uppercase">Perizinan</p>
            </div>
            @foreach (['Izin PBF' => '91202132400670001', 'Izin PBAK' => '000000000000000'] as $label => $number)
                <div class="flex w-[200px] flex-col gap-0.5 rounded-xl border border-white/12 bg-brand/25 px-3.5 py-2.5 text-ink">
                    <p class="text-[11px] leading-[1.2]">{{ $label }}</p>
                    <p class="text-[15px] font-semibold leading-[1.3]">{{ $number }}</p>
                </div>
            @endforeach
        </div>

        <div class="flex min-w-0 flex-col gap-3.5 lg:w-[290px]">
            <div class="flex items-center gap-2.5">
                <span class="flex size-8 items-center justify-center rounded-[10px] bg-brand/18">
                    <img src="{{ asset('images/catalog/icon-pin-footer.svg') }}" alt="" aria-hidden="true" class="size-4" width="16" height="16">
                </span>
                <p class="text-[11px] font-semibold leading-[1.2] tracking-[1.54px] text-footer-heading uppercase">Alamat</p>
            </div>
            <p class="text-[13px] leading-[1.7] text-ink">
                JL. KS. Tubun, Nomor 36, Desa/Kelurahan Dadi Mulya, Kec. Samarinda Ulu, Kota Samarinda, Provinsi Kalimantan Timur.
            </p>
        </div>
    </div>

    <div class="relative border-t border-brand">
        <div class="mx-auto flex max-w-[1440px] flex-col-reverse gap-4 px-4 pt-[18px] pb-[22px] sm:flex-row sm:items-center sm:justify-between md:px-14">
            <p class="text-xs leading-[1.3] text-ink">© {{ date('Y') }} PT. Cahaya Sintesa Farma. Seluruh hak dilindungi.</p>
            <a
                href="https://wa.me/6281234567890"
                target="_blank"
                rel="noopener"
                aria-label="WhatsApp PT. Cahaya Sintesa Farma"
                class="self-start rounded-[5px] bg-brand/25 p-3 transition hover:bg-brand/35 sm:self-auto"
            >
                <img src="{{ asset('images/catalog/icon-whatsapp.svg') }}" alt="" aria-hidden="true" class="size-5" width="20" height="20">
            </a>
        </div>
    </div>
</footer>
