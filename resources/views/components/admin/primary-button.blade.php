<button
    type="button"
    {{ $attributes->class('inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-admin-brand px-[18px] py-[11px] text-sm font-semibold text-white transition hover:bg-brand-strong focus:outline-none focus-visible:ring-2 focus-visible:ring-admin-brand/40') }}
>
    {{ $slot }}
</button>
