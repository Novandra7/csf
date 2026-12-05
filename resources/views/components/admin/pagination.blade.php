@props([
    'paginator',
    'itemLabel' => 'produk',
])

@php
    $formatNumber = fn (int $number): string => number_format($number, 0, ',', '.');
    $pageLinkClasses = 'flex h-[33px] min-w-[33px] items-center justify-center rounded-lg border border-admin-line px-2.5 text-[13px] font-medium text-admin-muted';
@endphp

<div class="flex flex-col items-center gap-3 pt-3 sm:flex-row">
    <p class="flex-1 text-[13px] text-admin-muted">
        Menampilkan {{ $formatNumber($paginator->firstItem() ?? 0) }}–{{ $formatNumber($paginator->lastItem() ?? 0) }} dari {{ $formatNumber($paginator->total()) }} {{ $itemLabel }}
    </p>

    @if ($paginator->hasPages())
        <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center gap-1.5">
            @foreach ($paginator->onEachSide(1)->linkCollection() as $link)
                @php
                    $label = match (true) {
                        $loop->first => 'Halaman sebelumnya',
                        $loop->last => 'Halaman berikutnya',
                        default => null,
                    };
                @endphp

                @if ($link['active'])
                    <span aria-current="page" class="{{ $pageLinkClasses }} border-admin-brand bg-admin-brand text-white">
                        {{ $link['label'] }}
                    </span>
                @elseif ($link['url'] === null)
                    <span aria-disabled="true" @if ($label) aria-label="{{ $label }}" @endif class="{{ $pageLinkClasses }} opacity-45">
                        @if ($loop->first)
                            <img src="{{ asset('images/admin/icon-chevron-left.svg') }}" alt="" width="14" height="14">
                        @elseif ($loop->last)
                            <img src="{{ asset('images/admin/icon-chevron-right.svg') }}" alt="" width="14" height="14">
                        @else
                            {{ $link['label'] }}
                        @endif
                    </span>
                @else
                    <a href="{{ $link['url'] }}" @if ($label) aria-label="{{ $label }}" @endif class="{{ $pageLinkClasses }} transition hover:border-admin-brand">
                        @if ($loop->first)
                            <img src="{{ asset('images/admin/icon-chevron-left.svg') }}" alt="" width="14" height="14">
                        @elseif ($loop->last)
                            <img src="{{ asset('images/admin/icon-chevron-right.svg') }}" alt="" width="14" height="14">
                        @else
                            {{ $link['label'] }}
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>
    @endif
</div>
