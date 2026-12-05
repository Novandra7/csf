@props([
    'show',
    'close',
    'labelledby',
])

<div
    x-cloak
    x-show="{{ $show }}"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[rgba(26,18,18,0.5)] p-4 sm:items-center"
    @keydown.escape.window="{{ $close }}"
>
    <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $labelledby }}"
        x-effect="if ({{ $show }}) $nextTick(() => $el.querySelector('[autofocus], input:not([type=hidden]), select, button')?.focus())"
        @click.outside="{{ $close }}"
        {{ $attributes->class('w-full rounded-[20px] bg-white p-5 sm:p-7') }}
    >
        {{ $slot }}
    </div>
</div>
