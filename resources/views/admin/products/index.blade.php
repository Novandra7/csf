@php
    use App\Enums\StockLevel;

    $formatNumber = fn (int $number): string => number_format($number, 0, ',', '.');
    $managerConfig = [
        'storeUrl' => route('admin.products.store'),
        'oldInput' => session()->hasOldInput('_form_action') ? session()->getOldInput() : null,
        'openCreateForm' => $shouldOpenCreateForm,
        'openImportForm' => $errors->has('spreadsheet'),
    ];
    $secondaryButtonClasses = 'cursor-pointer rounded-xl border border-admin-line bg-white px-[18px] py-[11px] text-sm font-semibold text-admin-ink transition hover:border-admin-brand';
    $inputClasses = 'w-full rounded-[10px] border border-admin-input-line bg-white px-3.5 py-[11px] text-[13px] text-admin-ink placeholder:text-admin-placeholder focus:border-admin-brand focus:ring-2 focus:ring-admin-brand/20 focus:outline-none';
    $editorButtonClasses = 'cursor-pointer rounded-[10px] border border-admin-input-line bg-white px-3 py-2 text-[13px] font-medium text-admin-ink transition hover:border-admin-brand';
@endphp

<x-layouts.admin title="Data Produk" active="products">
    <div x-data="adminProductManager(@js($managerConfig))" class="flex flex-col gap-5">
        <x-admin.page-header
            title="Data Produk"
            :subtitle="'Kelola katalog produk yang tampil di halaman user · '.$formatNumber($totalProducts).' produk'"
        >
            <div class="flex flex-wrap gap-3 lg:flex-nowrap">
                <button type="button" class="{{ $secondaryButtonClasses }} inline-flex whitespace-nowrap flex-1 items-center justify-center gap-2 lg:flex-none" @click="openImportForm()">
                    <img src="{{ asset('images/admin/icon-upload.svg') }}" alt="" width="18" height="18" aria-hidden="true">
                    Import Excel
                </button>
                <a href="{{ route('admin.products.export') }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-admin-brand bg-admin-brand-subtle px-[18px] py-[11px] text-sm font-semibold whitespace-nowrap text-admin-brand transition hover:bg-admin-brand/15 lg:flex-none">
                    <img src="{{ asset('images/admin/icon-download.svg') }}" alt="" width="18" height="18" aria-hidden="true">
                    Export Excel
                </a>
                <x-admin.primary-button class="basis-full whitespace-nowrap lg:basis-auto" @click="openCreateForm()">
                    <img src="{{ asset('images/admin/icon-plus.svg') }}" alt="" width="18" height="18" aria-hidden="true">
                    Tambah Produk
                </x-admin.primary-button>
            </div>
        </x-admin.page-header>

        <section class="flex flex-col gap-2 rounded-2xl border border-admin-line bg-white p-4 lg:p-5" aria-label="Tabel produk">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col gap-3 lg:flex-row">
                <label class="flex flex-1 items-center gap-2.5 rounded-xl border border-admin-line bg-admin-surface px-3.5 py-[11px] focus-within:border-admin-brand">
                    <img src="{{ asset('images/admin/icon-search.svg') }}" alt="" width="18" height="18" aria-hidden="true">
                    <span class="sr-only">Cari produk</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        maxlength="100"
                        placeholder="Cari nama obat, kode, atau kelompok..."
                        class="w-full border-0 bg-transparent p-0 text-[13px] text-admin-ink placeholder:text-admin-placeholder focus:ring-0 focus:outline-none"
                    >
                </label>

                <div class="grid grid-cols-2 gap-3 lg:flex [&>:last-child]:col-span-2">
                    <x-admin.select name="manufacturer" aria-label="Filter kelompok" class="lg:w-[200px]" @change="$el.form.requestSubmit()">
                        <option value="">Semua kelompok</option>
                        @foreach ($manufacturers as $manufacturer)
                            <option value="{{ $manufacturer->id }}" @selected($manufacturer->id === $selectedManufacturerId)>{{ $manufacturer->name }}</option>
                        @endforeach
                    </x-admin.select>

                    <x-admin.select name="status" aria-label="Filter status stok" class="lg:w-[170px]" @change="$el.form.requestSubmit()">
                        <option value="">Semua status</option>
                        @foreach (StockLevel::cases() as $level)
                            <option value="{{ $level->value }}" @selected($level === $selectedStockLevel)>{{ $level->label() }}</option>
                        @endforeach
                    </x-admin.select>

                    <x-admin.select name="jenis" aria-label="Filter jenis obat" class="lg:w-[150px]" @change="$el.form.requestSubmit()">
                        <option value="">Semua jenis</option>
                        <option value="dot" @selected($selectedJenis === 'dot')>Dot</option>
                        <option value="non-dot" @selected($selectedJenis === 'non-dot')>Non dot</option>
                    </x-admin.select>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] border-separate border-spacing-0 text-left text-[13px]">
                    <thead class="text-xs font-semibold text-admin-muted">
                        <tr>
                            <th scope="col" class="w-[76px] rounded-l-lg bg-admin-surface px-3 py-[11px]">Kode</th>
                            <th scope="col" class="bg-admin-surface px-3 py-[11px]">Nama Produk</th>
                            <th scope="col" class="w-[162px] bg-admin-surface px-3 py-[11px]">Kelompok</th>
                            <th scope="col" class="w-[76px] bg-admin-surface px-3 py-[11px]">Stok</th>
                            <th scope="col" class="w-[88px] bg-admin-surface px-3 py-[11px]">Satuan</th>
                            <th scope="col" class="w-[140px] bg-admin-surface px-3 py-[11px]">Status</th>
                            <th scope="col" class="w-[88px] rounded-r-lg bg-admin-surface px-3 py-[11px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            @php
                                $productForm = [
                                    'code' => $product->code ?? '',
                                    'unit' => $product->unit,
                                    'name' => $product->name,
                                    'manufacturer_id' => (string) $product->manufacturer_id,
                                    'stock' => (string) $product->stock,
                                ];
                            @endphp
                            <tr class="text-admin-muted">
                                <td class="border-b border-admin-line px-3 py-[13px]">{{ $product->code ?? '—' }}</td>
                                <td class="border-b border-admin-line px-3 py-[13px] font-medium text-admin-ink">{{ $product->name }}</td>
                                <td class="border-b border-admin-line px-3 py-[13px]">{{ $product->manufacturer->name }}</td>
                                <td class="border-b border-admin-line px-3 py-[13px]">{{ $formatNumber($product->stock) }}</td>
                                <td class="border-b border-admin-line px-3 py-[13px]">{{ $product->unit }}</td>
                                <td class="border-b border-admin-line px-3 py-[13px]">
                                    <x-admin.stock-badge :level="$product->stockLevel()" />
                                </td>
                                <td class="border-b border-admin-line px-3 py-[13px]">
                                    <div class="flex gap-2">
                                        <button
                                            type="button"
                                            class="flex cursor-pointer items-center justify-center rounded-lg bg-admin-brand-subtle p-[7px] transition hover:brightness-95"
                                            aria-label="Edit {{ $product->name }}"
                                            @click="openEditForm(@js($productForm), @js(route('admin.products.update', $product)))"
                                        >
                                            <img src="{{ asset('images/admin/icon-edit.svg') }}" alt="" width="16" height="16">
                                        </button>
                                        <button
                                            type="button"
                                            class="flex cursor-pointer items-center justify-center rounded-lg bg-stock-empty-bg p-[7px] transition hover:brightness-95"
                                            aria-label="Hapus {{ $product->name }}"
                                            @click="confirmDelete(@js(['name' => $product->name, 'code' => $product->code]), @js(route('admin.products.destroy', $product)))"
                                        >
                                            <img src="{{ asset('images/admin/icon-trash.svg') }}" alt="" width="16" height="16">
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-3 py-10 text-center text-admin-muted">Tidak ada produk yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.pagination :paginator="$products" />
        </section>

        <x-admin.modal show="isFormOpen" close="closeForm()" labelledby="product-form-title" class="max-w-[640px]">
            <form method="POST" :action="formAction" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf
                <input type="hidden" name="_method" value="PUT" :disabled="! isEditing">
                <input type="hidden" name="_form_action" :value="formAction">

                <div class="flex items-start gap-3">
                    <div class="flex flex-1 flex-col gap-0.5">
                        <h2 id="product-form-title" class="text-xl font-semibold text-admin-ink" x-text="isEditing ? 'Edit Obat' : 'Tambah Obat'">Tambah Obat</h2>
                        <p class="text-[13px] text-admin-muted" x-text="isEditing ? 'Perbarui data obat di katalog user' : 'Isi data obat baru untuk katalog user'">Isi data obat baru untuk katalog user</p>
                    </div>
                    <button type="button" class="cursor-pointer rounded-lg p-0.5 transition hover:bg-admin-surface" aria-label="Tutup" @click="closeForm()">
                        <img src="{{ asset('images/admin/icon-close.svg') }}" alt="" width="22" height="22">
                    </button>
                </div>

                <x-admin.form-field label="Foto Produk" for="product-image" name="image">
                    <div x-data="productImageEditor()" x-init="$watch('isFormOpen', (isOpen) => isOpen || resetImage())" class="flex flex-col gap-3">
                        <div
                            x-show="! isEditorOpen && ! editedPreviewUrl"
                            class="relative flex flex-col items-center gap-2.5 rounded-[14px] border border-dashed border-admin-input-line bg-admin-surface p-6 text-center focus-within:border-admin-brand"
                        >
                            <input
                                id="product-image"
                                x-ref="fileInput"
                                type="file"
                                name="image"
                                accept="image/png,image/jpeg"
                                class="absolute inset-0 cursor-pointer opacity-0"
                                @change="imageName = $event.target.files[0]?.name ?? ''; selectImage($event)"
                            >
                            <span class="flex rounded-full bg-admin-brand-subtle p-3">
                                <img src="{{ asset('images/admin/icon-upload.svg') }}" alt="" width="24" height="24" aria-hidden="true">
                            </span>
                            <p class="text-[13px] font-medium text-admin-ink">
                                <span class="font-semibold text-admin-brand">Klik untuk upload</span> atau seret file ke sini
                            </p>
                            <p class="text-xs text-admin-muted" x-text="imageName || 'PNG atau JPG, maks. 2 MB · Bisa dipotong, diperbesar, dan diputar'">
                                PNG atau JPG, maks. 2 MB · Bisa dipotong, diperbesar, dan diputar
                            </p>
                            <span class="rounded-[10px] border border-admin-input-line bg-white px-4 py-[9px] text-[13px] font-semibold text-admin-ink">Pilih File</span>
                        </div>

                        <div x-show="isEditorOpen" x-cloak class="flex flex-col gap-3">
                            <div class="h-[300px] overflow-hidden rounded-[14px] bg-admin-surface">
                                <img x-ref="editorImage" :src="sourceUrl" alt="Foto yang sedang diedit" class="block max-w-full">
                            </div>

                            <div class="flex flex-wrap gap-2" role="toolbar" aria-label="Edit foto">
                                <button type="button" class="{{ $editorButtonClasses }}" @click="rotate(-90)">↺ Putar kiri</button>
                                <button type="button" class="{{ $editorButtonClasses }}" @click="rotate(90)">↻ Putar kanan</button>
                                <button type="button" class="{{ $editorButtonClasses }}" @click="zoom(0.1)" aria-label="Perbesar">＋ Perbesar</button>
                                <button type="button" class="{{ $editorButtonClasses }}" @click="zoom(-0.1)" aria-label="Perkecil">－ Perkecil</button>
                                <button type="button" class="{{ $editorButtonClasses }}" @click="resetEdits()">Reset</button>
                            </div>

                            <p class="text-xs text-admin-muted">Geser kotak untuk memotong, tarik sudutnya untuk mengubah ukuran. Foto disimpan maksimal 1200 px.</p>

                            <div class="flex justify-end gap-2">
                                <button type="button" class="{{ $editorButtonClasses }}" @click="closeEditor()">Lewati edit</button>
                                <x-admin.primary-button @click="applyEdits()" ::disabled="isApplying">Gunakan foto</x-admin.primary-button>
                            </div>
                        </div>

                        <div x-show="! isEditorOpen && editedPreviewUrl" x-cloak class="flex items-center gap-4 rounded-[14px] border border-admin-input-line bg-admin-surface p-3">
                            <img :src="editedPreviewUrl" alt="Hasil edit foto produk" class="size-20 shrink-0 rounded-[10px] bg-white object-contain">
                            <div class="flex min-w-0 flex-1 flex-col gap-2">
                                <p class="truncate text-[13px] font-medium text-admin-ink" x-text="imageName"></p>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" class="{{ $editorButtonClasses }}" @click="reopenEditor()">Edit lagi</button>
                                    <button type="button" class="{{ $editorButtonClasses }}" @click="resetImage(); imageName = ''">Ganti foto</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-admin.form-field>

                <div class="flex flex-col gap-4 sm:flex-row">
                    <x-admin.form-field label="Kode Obat" for="product-code" name="code">
                        <input id="product-code" type="text" name="code" maxlength="20" placeholder="Contoh: 2733" x-model="form.code" class="{{ $inputClasses }}">
                    </x-admin.form-field>

                    <x-admin.form-field label="Satuan" for="product-unit" name="unit">
                        <x-admin.select id="product-unit" name="unit" required x-model="form.unit" variant="form">
                            <option value="" disabled>Pilih satuan</option>
                            @foreach ($unitOptions as $unitOption)
                                <option value="{{ $unitOption }}">{{ $unitOption }}</option>
                            @endforeach
                        </x-admin.select>
                    </x-admin.form-field>
                </div>

                <x-admin.form-field label="Nama Produk" for="product-name" name="name">
                    <input id="product-name" type="text" name="name" required maxlength="255" placeholder="Nama produk" x-model="form.name" class="{{ $inputClasses }}">
                </x-admin.form-field>

                <div class="flex flex-col gap-4 sm:flex-row">
                    <x-admin.form-field label="Kelompok / Pabrik" for="product-manufacturer" name="manufacturer_id">
                        <x-admin.select id="product-manufacturer" name="manufacturer_id" required x-model="form.manufacturer_id" variant="form">
                            <option value="" disabled>Pilih kelompok</option>
                            @foreach ($manufacturers as $manufacturer)
                                <option value="{{ $manufacturer->id }}">{{ $manufacturer->name }}</option>
                            @endforeach
                        </x-admin.select>
                    </x-admin.form-field>

                    <x-admin.form-field label="Stok" for="product-stock" name="stock">
                        <input id="product-stock" type="number" name="stock" required min="0" max="1000000" placeholder="0" x-model="form.stock" class="{{ $inputClasses }}">
                    </x-admin.form-field>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" class="{{ $secondaryButtonClasses }}" @click="closeForm()">
                        Batal
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-admin-brand px-[18px] py-[11px] text-sm font-semibold text-white transition hover:bg-brand-strong" x-text="isEditing ? 'Simpan Perubahan' : 'Simpan Obat'">
                        Simpan Obat
                    </button>
                </div>
            </form>
        </x-admin.modal>

        <x-admin.modal show="isImportOpen" close="closeImportForm()" labelledby="import-product-title" class="max-w-[520px]">
            <form method="POST" action="{{ route('admin.products.import') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf

                <div class="flex items-start gap-3">
                    <div class="flex flex-1 flex-col gap-0.5">
                        <h2 id="import-product-title" class="text-xl font-semibold text-admin-ink">Import dari Excel</h2>
                        <p class="text-[13px] text-admin-muted">Produk baru ditambahkan, produk yang sudah ada (kode atau nama sama) dilewati.</p>
                    </div>
                    <button type="button" class="cursor-pointer rounded-lg p-0.5 transition hover:bg-admin-surface" aria-label="Tutup" @click="closeImportForm()">
                        <img src="{{ asset('images/admin/icon-close.svg') }}" alt="" width="22" height="22">
                    </button>
                </div>

                <x-admin.form-field label="File Excel" for="product-spreadsheet" name="spreadsheet">
                    <div class="relative flex flex-col items-center gap-2.5 rounded-[14px] border border-dashed border-admin-input-line bg-admin-surface p-6 text-center focus-within:border-admin-brand">
                        <input
                            id="product-spreadsheet"
                            type="file"
                            name="spreadsheet"
                            required
                            accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                            class="absolute inset-0 cursor-pointer opacity-0"
                            @change="selectSpreadsheet($event)"
                        >
                        <span class="flex rounded-full bg-admin-brand-subtle p-3">
                            <img src="{{ asset('images/admin/icon-upload.svg') }}" alt="" width="24" height="24" aria-hidden="true">
                        </span>
                        <p class="text-[13px] font-medium text-admin-ink">
                            <span class="font-semibold text-admin-brand">Klik untuk upload</span> atau seret file ke sini
                        </p>
                        <p class="text-xs text-admin-muted" x-text="spreadsheetName || 'XLSX, maks. 5 MB'">XLSX, maks. 5 MB</p>
                    </div>
                </x-admin.form-field>

                <p class="rounded-xl bg-admin-surface p-3.5 text-xs text-admin-muted">
                    Kolom wajib: <span class="font-semibold text-admin-ink">Nama Produk, Kelompok, Stock, Satuan</span>. Kolom <span class="font-semibold text-admin-ink">Kode</span> opsional dan kolom harga diabaikan. Produk di sheet bernama <span class="font-semibold text-admin-ink">non dot</span> ditandai sebagai non-resep.
                </p>

                <div class="flex justify-end gap-3">
                    <button type="button" class="{{ $secondaryButtonClasses }}" @click="closeImportForm()">
                        Batal
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-admin-brand px-[18px] py-[11px] text-sm font-semibold text-white transition hover:bg-brand-strong">
                        Import
                    </button>
                </div>
            </form>
        </x-admin.modal>

        <x-admin.modal show="deleteTarget !== null" close="closeDelete()" labelledby="delete-product-title" class="max-w-[440px] text-center">
            <form method="POST" :action="deleteTarget?.url" class="flex flex-col items-center gap-4">
                @csrf
                @method('DELETE')

                <span class="flex size-14 items-center justify-center rounded-full bg-stock-empty-bg">
                    <img src="{{ asset('images/admin/icon-trash.svg') }}" alt="" width="16" height="16" aria-hidden="true">
                </span>

                <div class="flex flex-col gap-2">
                    <h2 id="delete-product-title" class="text-xl font-semibold text-admin-ink">Hapus obat ini?</h2>
                    <p class="text-[13px] text-admin-muted">
                        <span x-text="deleteTarget?.name"></span><span x-show="deleteTarget?.code" x-text="` (kode ${deleteTarget?.code})`"></span>
                        akan dihapus dari katalog user. Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>

                <div class="grid w-full grid-cols-2 gap-3">
                    <button type="button" class="{{ $secondaryButtonClasses }}" @click="closeDelete()">
                        Batal
                    </button>
                    <button type="submit" class="cursor-pointer rounded-xl bg-stock-empty px-[18px] py-[11px] text-sm font-semibold text-white transition hover:brightness-95">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </x-admin.modal>
    </div>
</x-layouts.admin>
