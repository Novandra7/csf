@props([
    'filter',
    'facets',
    'categoryOptions',
    'drugClassOptions',
    'dosageForms',
    'clearAllUrl',
    'perPage',
    'mode' => 'desktop',
])

@php
    $autoSubmit = $mode === 'desktop';
@endphp

<form
    method="GET"
    action="{{ route('catalog.search') }}"
    @submit.prevent="submitForm($el)"
    class="flex flex-col gap-5"
>
    @if ($filter->query !== '')
        <input type="hidden" name="q" value="{{ $filter->query }}">
    @endif

    @if ($filter->sort !== 'relevant')
        <input type="hidden" name="sort" value="{{ $filter->sort }}">
    @endif

    @if ($perPage !== 6)
        <input type="hidden" name="per_page" value="{{ $perPage }}">
    @endif

    <div class="flex items-center justify-between">
        <h2 class="text-base font-semibold leading-[1.2] text-ink">
            Filter
        </h2>
        <div class="flex items-center gap-3">
            <a
                href="{{ $clearAllUrl }}"
                data-search-nav
                class="text-xs font-medium leading-[1.2] text-brand hover:underline"
            >
                Reset
            </a>
            @if ($mode === 'mobile')
                <button
                    type="button"
                    @click="mobileFilterOpen = false"
                    aria-label="Tutup filter"
                    class="flex size-7 cursor-pointer items-center justify-center rounded-lg bg-surface-pager text-ink-soft hover:text-ink"
                >
                    <img
                        src="{{ asset('images/catalog/icon-x-warm.svg') }}"
                        alt=""
                        class="size-3"
                        width="12"
                        height="12"
                        aria-hidden="true"
                    >
                </button>
            @endif
        </div>
    </div>

    <div class="h-px w-full bg-[#ede3de]"></div>

    <fieldset class="space-y-3">
        <legend class="text-[13px] font-semibold leading-[1.2] text-ink">
            Kategori
        </legend>

        <div class="space-y-2.5">
            @foreach ($categoryOptions as $slug => $label)
                @php
                    $checked = in_array($slug, $filter->categories, true);
                @endphp
                <label class="flex cursor-pointer items-center gap-2.5">
                    <span class="relative flex size-[18px] shrink-0 items-center justify-center">
                        <input
                            type="checkbox"
                            name="categories[]"
                            value="{{ $slug }}"
                            @checked($checked)
                            @if ($autoSubmit) @change="submitForm($el.form)" @endif
                            class="peer sr-only"
                        >
                        <span class="flex size-[18px] items-center justify-center rounded-[5px] border border-[#e5d5cf] bg-white transition peer-checked:border-brand peer-checked:bg-brand peer-focus-visible:ring-2 peer-focus-visible:ring-brand/40">
                            <img
                                src="{{ asset('images/catalog/icon-check.svg') }}"
                                alt=""
                                @class([
                                    'size-3 transition',
                                    'opacity-100' => $checked,
                                    'opacity-0 peer-checked:opacity-100' => ! $checked,
                                ])
                                width="12"
                                height="12"
                                aria-hidden="true"
                            >
                        </span>
                    </span>
                    <span @class([
                        'min-w-0 flex-1 text-[13px] leading-[1.2] text-ink-soft',
                        'font-medium' => $checked,
                    ])>
                        {{ $label }}
                    </span>
                    <span class="text-xs leading-[1.2] text-placeholder">
                        {{ $facets['categories'][$slug] ?? 0 }}
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <div class="h-px w-full bg-[#ede3de]"></div>

    <fieldset class="space-y-3">
        <legend class="text-[13px] font-semibold leading-[1.2] text-ink">
            Jenis obat
        </legend>

        <div class="space-y-2.5">
            @foreach ($drugClassOptions as $value => $label)
                @php
                    $checked = in_array($value, $filter->drugClasses, true);
                @endphp
                <label class="flex cursor-pointer items-center gap-2.5">
                    <span class="relative flex size-[18px] shrink-0 items-center justify-center">
                        <input
                            type="checkbox"
                            name="drug_classes[]"
                            value="{{ $value }}"
                            @checked($checked)
                            @if ($autoSubmit) @change="submitForm($el.form)" @endif
                            class="peer sr-only"
                        >
                        <span class="flex size-[18px] items-center justify-center rounded-[5px] border border-[#e5d5cf] bg-white transition peer-checked:border-brand peer-checked:bg-brand peer-focus-visible:ring-2 peer-focus-visible:ring-brand/40">
                            <img
                                src="{{ asset('images/catalog/icon-check.svg') }}"
                                alt=""
                                @class([
                                    'size-3 transition',
                                    'opacity-100' => $checked,
                                    'opacity-0 peer-checked:opacity-100' => ! $checked,
                                ])
                                width="12"
                                height="12"
                                aria-hidden="true"
                            >
                        </span>
                    </span>
                    <span @class([
                        'min-w-0 flex-1 text-[13px] leading-[1.2] text-ink-soft',
                        'font-medium' => $checked,
                    ])>
                        {{ $label }}
                    </span>
                    <span class="text-xs leading-[1.2] text-placeholder">
                        {{ $facets['drug_classes'][$value] ?? 0 }}
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <div class="h-px w-full bg-[#ede3de]"></div>

    <fieldset class="space-y-3">
        <legend class="text-[13px] font-semibold leading-[1.2] text-ink">
            Bentuk sediaan
        </legend>

        <div class="flex flex-wrap gap-2">
            @foreach ($dosageForms as $form)
                @php
                    $selected = in_array($form, $filter->dosageForms, true);
                @endphp
                <label class="cursor-pointer">
                    <input
                        type="checkbox"
                        name="dosage_forms[]"
                        value="{{ $form }}"
                        @checked($selected)
                        @if ($autoSubmit) @change="submitForm($el.form)" @endif
                        class="peer sr-only"
                    >
                    <span class="inline-flex items-center rounded-full border border-line-chip bg-white px-3.5 py-2 text-[13px] font-medium leading-[1.2] text-ink-soft transition hover:border-brand peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white">
                        {{ $form }}
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <div class="h-px w-full bg-[#ede3de]"></div>

    <label class="flex cursor-pointer items-center justify-between gap-3">
        <span class="text-[13px] font-semibold leading-[1.2] text-ink">
            Hanya stok tersedia
        </span>
        <span class="relative inline-flex items-center">
            <input
                type="checkbox"
                name="in_stock"
                value="1"
                @checked($filter->inStockOnly)
                @if ($autoSubmit) @change="submitForm($el.form)" @endif
                class="peer sr-only"
            >
            <span class="h-[22px] w-[40px] rounded-full bg-line-input transition peer-checked:bg-brand peer-focus-visible:ring-2 peer-focus-visible:ring-brand/40 after:absolute after:top-[2px] after:left-[2px] after:size-[18px] after:rounded-full after:bg-white after:shadow-xs after:transition-all peer-checked:after:translate-x-[18px]"></span>
        </span>
    </label>

    @if ($mode === 'mobile')
        <div class="flex items-center gap-3 border-t border-[#ede3de] pt-4">
            <a
                href="{{ $clearAllUrl }}"
                data-search-nav
                class="flex-1 rounded-xl border border-line-chip bg-white px-4 py-2.5 text-center text-sm font-medium text-ink"
            >
                Reset
            </a>
            <button
                type="submit"
                class="flex-1 cursor-pointer rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-strong"
            >
                Terapkan Filter
            </button>
        </div>
    @endif
</form>
