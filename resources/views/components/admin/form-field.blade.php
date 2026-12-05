@props([
    'label',
    'for',
    'name',
])

<div {{ $attributes->class('flex min-w-0 flex-1 flex-col gap-1.5') }}>
    <label for="{{ $for }}" class="text-xs font-medium text-admin-ink">{{ $label }}</label>
    {{ $slot }}
    @error($name)
        <p class="text-xs text-stock-empty">{{ $message }}</p>
    @enderror
</div>
