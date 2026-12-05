<a href="{{ route('admin.dashboard') }}" {{ $attributes->class('flex items-center gap-2.5') }}>
    <img
        src="{{ asset('images/catalog/logo-csf.png') }}"
        alt=""
        class="h-[34px] w-[42px] shrink-0 object-contain"
        width="42"
        height="34"
    >
    <span class="flex flex-col">
        <span class="text-[13px] font-semibold text-admin-ink">Cahaya Sintesa Farma</span>
        <span class="text-[11px] text-admin-muted">Admin Panel</span>
    </span>
</a>
