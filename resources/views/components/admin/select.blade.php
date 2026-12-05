@props(['variant' => 'filter'])

<div class="relative">
    <select {{ $attributes->class([
        'w-full cursor-pointer appearance-none border bg-white py-[11px] pr-10 pl-3.5 text-[13px] text-admin-ink focus:border-admin-brand focus:ring-2 focus:ring-admin-brand/20 focus:outline-none',
        'rounded-xl border-admin-line font-medium' => $variant === 'filter',
        'rounded-[10px] border-admin-input-line' => $variant === 'form',
    ]) }}>
        {{ $slot }}
    </select>
    <img
        src="{{ asset('images/admin/icon-chevron-down.svg') }}"
        alt=""
        width="16"
        height="16"
        class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2"
        aria-hidden="true"
    >
</div>
