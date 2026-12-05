@props([
    'title',
    'subtitle',
])

<div class="flex flex-col gap-4 lg:flex-row lg:items-center">
    <div class="flex min-w-0 flex-1 flex-col gap-0.5">
        <h1 class="text-[22px] font-semibold text-admin-ink lg:text-[26px]">{{ $title }}</h1>
        <p class="text-[13px] text-admin-muted">{{ $subtitle }}</p>
    </div>

    {{ $slot }}
</div>
