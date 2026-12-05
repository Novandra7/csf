@props([
    'icon',
    'iconBackground',
    'value',
    'label',
    'note',
    'noteClass',
])

<div class="flex min-w-0 flex-col gap-3.5 rounded-2xl border border-admin-line bg-white p-4 lg:p-5">
    <span class="{{ $iconBackground }} flex size-11 items-center justify-center rounded-xl">
        <img src="{{ asset('images/admin/'.$icon.'.svg') }}" alt="" width="22" height="22" aria-hidden="true">
    </span>

    <div class="flex flex-col gap-0.5">
        <p class="text-[22px] font-bold text-admin-ink lg:text-[28px]">{{ $value }}</p>
        <p class="text-[13px] font-medium text-admin-muted">{{ $label }}</p>
    </div>

    <p class="{{ $noteClass }} text-xs">{{ $note }}</p>
</div>
