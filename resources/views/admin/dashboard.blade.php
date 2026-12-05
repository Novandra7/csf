@php
    use App\Enums\StockLevel;

    $formatNumber = fn (int $number): string => number_format($number, 0, ',', '.');
    $formatPercent = fn (int $count): string => $totalProducts === 0
        ? '0%'
        : str_replace('.', ',', (string) round($count / $totalProducts * 100, 1)).'%';
    $largestManufacturerCount = max(1, $topManufacturers->max('products_count') ?? 0);
    $stockLegend = [
        StockLevel::Safe->value => ['label' => 'Tersedia', 'dot' => 'dot-green', 'barClass' => 'bg-stock-safe'],
        StockLevel::Low->value => ['label' => 'Menipis', 'dot' => 'dot-amber', 'barClass' => 'bg-stock-low'],
        StockLevel::Empty->value => ['label' => 'Habis', 'dot' => 'dot-red', 'barClass' => 'bg-stock-empty'],
    ];
@endphp

<x-layouts.admin title="Dashboard" active="dashboard">
    <x-admin.page-header title="Dashboard" subtitle="Ringkasan katalog obat PT. Cahaya Sintesa Farma">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            @if ($stockDate)
                <span class="inline-flex items-center gap-2 rounded-xl border border-admin-line bg-white px-3.5 py-2.5 text-[13px] font-medium text-admin-muted">
                    <img src="{{ asset('images/admin/icon-calendar.svg') }}" alt="" width="16" height="16" aria-hidden="true">
                    Terakhir diperbarui {{ $stockDate->translatedFormat('j F Y') }}
                </span>
            @endif

            <a
                href="{{ route('admin.products.index', ['tambah' => 1]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-admin-brand px-[18px] py-[11px] text-sm font-semibold text-white transition hover:bg-brand-strong"
            >
                <img src="{{ asset('images/admin/icon-plus.svg') }}" alt="" width="18" height="18" aria-hidden="true">
                Tambah Produk
            </a>
        </div>
    </x-admin.page-header>

    <section class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3" aria-label="Ringkasan stok">
        <x-admin.stat-card
            icon="icon-package"
            icon-background="bg-admin-brand-subtle"
            :value="$formatNumber($totalProducts)"
            label="Total Produk"
            :note="$formatNumber($manufacturerCount).' kelompok / pabrik'"
            note-class="text-admin-brand"
        />
        <x-admin.stat-card
            icon="icon-warning"
            icon-background="bg-stock-low-bg"
            :value="$formatNumber($stockCounts[StockLevel::Low->value])"
            label="Stok Menipis"
            :note="'Stok '.StockLevel::LOW_THRESHOLD.' unit atau kurang'"
            note-class="text-stock-low"
        />
        <x-admin.stat-card
            icon="icon-x-circle"
            icon-background="bg-stock-empty-bg"
            :value="$formatNumber($stockCounts[StockLevel::Empty->value])"
            label="Stok Habis"
            :note="$stockCounts[StockLevel::Empty->value] === 0 ? 'Semua produk masih ada stok' : 'Perlu segera direstok'"
            note-class="text-stock-empty"
        />
    </section>

    <div class="flex flex-col gap-5 lg:flex-row lg:items-start">
        <section class="flex min-w-0 flex-1 flex-col gap-[18px] rounded-2xl border border-admin-line bg-white p-4 lg:p-6">
            <x-admin.card-header
                title="Produk per Kelompok"
                :subtitle="$topManufacturers->count().' kelompok dengan produk terbanyak dari '.$formatNumber($manufacturerCount).' kelompok'"
            />

            <ul class="flex flex-col gap-3 lg:gap-[18px]">
                @forelse ($topManufacturers as $manufacturer)
                    <li class="grid grid-cols-[1fr_auto] items-center gap-x-3 gap-y-1.5 lg:grid-cols-[110px_1fr_auto]">
                        <span class="truncate text-[13px] font-medium text-admin-ink">{{ $manufacturer->name }}</span>
                        <span class="order-last col-span-2 h-3 overflow-hidden rounded-md bg-admin-track lg:order-none lg:col-span-1">
                            <span
                                class="block h-full rounded-md bg-admin-brand"
                                style="width: {{ round($manufacturer->products_count / $largestManufacturerCount * 100, 2) }}%"
                            ></span>
                        </span>
                        <span class="text-right text-[13px] font-semibold text-admin-ink">{{ $formatNumber($manufacturer->products_count) }}</span>
                    </li>
                @empty
                    <li class="text-[13px] text-admin-muted">Belum ada data kelompok.</li>
                @endforelse
            </ul>
        </section>

        <section class="flex flex-col gap-[18px] rounded-2xl border border-admin-line bg-white p-4 lg:w-[380px] lg:shrink-0 lg:p-6">
            <x-admin.card-header title="Status Stok" :subtitle="'Batas menipis: '.StockLevel::LOW_THRESHOLD.' unit'" />

            <div class="flex h-3.5 overflow-hidden rounded-lg bg-stock-empty-bg" aria-hidden="true">
                @foreach ($stockLegend as $level => $legend)
                    @if ($totalProducts > 0)
                        <span class="{{ $legend['barClass'] }} h-full" style="width: {{ round($stockCounts[$level] / $totalProducts * 100, 2) }}%"></span>
                    @endif
                @endforeach
            </div>

            <dl class="flex flex-col gap-[18px]">
                @foreach ($stockLegend as $level => $legend)
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/admin/'.$legend['dot'].'.svg') }}" alt="" width="10" height="10" aria-hidden="true">
                        <dt class="flex-1 text-[13px] font-medium text-admin-ink">{{ $legend['label'] }}</dt>
                        <dd class="text-[13px] font-semibold text-admin-ink">{{ $formatNumber($stockCounts[$level]) }}</dd>
                        <dd class="text-xs text-admin-muted">{{ $formatPercent($stockCounts[$level]) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>

    <section class="flex flex-col gap-1.5 rounded-2xl border border-admin-line bg-white p-4 lg:p-6">
        <x-admin.card-header title="Perlu Restok" subtitle="Produk dengan stok paling sedikit">
            <a
                href="{{ route('admin.products.index', ['status' => StockLevel::Low->value]) }}"
                class="hidden text-[13px] font-semibold text-admin-brand hover:underline lg:inline"
            >
                Lihat semua di Data Produk
            </a>
        </x-admin.card-header>

        <div class="hidden gap-3 rounded-lg bg-admin-surface p-3 text-xs font-semibold text-admin-muted lg:flex" aria-hidden="true">
            <span class="flex-1">Nama Produk</span>
            <span class="w-[170px]">Kelompok</span>
            <span class="w-[90px]">Stok</span>
            <span class="w-[100px]">Satuan</span>
            <span class="w-[100px]">Status</span>
        </div>

        <ul>
            @forelse ($restockProducts as $product)
                <li class="flex items-center gap-3 border-b border-admin-line py-3 text-[13px] lg:p-3">
                    <div class="flex min-w-0 flex-1 flex-col gap-0.5">
                        <span class="font-medium text-admin-ink">{{ $product->name }}</span>
                        <span class="text-xs text-admin-muted lg:hidden">{{ $product->manufacturer->name }} · {{ $product->unit }}</span>
                    </div>
                    <span class="hidden w-[170px] text-admin-muted lg:block">{{ $product->manufacturer->name }}</span>
                    <span class="hidden w-[90px] text-admin-muted lg:block">{{ $formatNumber($product->stock) }}</span>
                    <span class="hidden w-[100px] text-admin-muted lg:block">{{ $product->unit }}</span>
                    <div class="flex flex-col items-end gap-1 lg:w-[100px] lg:items-start">
                        <span class="font-semibold text-admin-ink lg:hidden">{{ $formatNumber($product->stock) }} {{ mb_strtolower($product->unit) }}</span>
                        <x-admin.stock-badge :level="$product->stockLevel()" />
                    </div>
                </li>
            @empty
                <li class="py-6 text-center text-[13px] text-admin-muted">Semua produk stoknya aman.</li>
            @endforelse
        </ul>

        <a
            href="{{ route('admin.products.index', ['status' => StockLevel::Low->value]) }}"
            class="pt-3 text-center text-[13px] font-semibold text-admin-brand hover:underline lg:hidden"
        >
            Lihat semua di Data Produk
        </a>
    </section>
</x-layouts.admin>
