@props(['level'])

@php
    $toneClasses = match ($level) {
        \App\Enums\StockLevel::Safe => 'bg-stock-safe-bg text-stock-safe',
        \App\Enums\StockLevel::Low => 'bg-stock-low-bg text-stock-low',
        \App\Enums\StockLevel::Empty => 'bg-stock-empty-bg text-stock-empty',
    };
@endphp

<span {{ $attributes->class([$toneClasses, 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2 py-1 text-[11px] font-medium']) }}>
    <span class="size-1.5 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
    {{ $level->label() }}
</span>
