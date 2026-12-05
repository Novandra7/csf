@props([
    'title',
    'subtitle',
])

<div class="flex items-center gap-3">
    <div class="flex min-w-0 flex-1 flex-col gap-0.5">
        <h2 class="text-base font-semibold text-admin-ink">{{ $title }}</h2>
        <p class="text-xs text-admin-muted">{{ $subtitle }}</p>
    </div>

    {{ $slot }}
</div>
