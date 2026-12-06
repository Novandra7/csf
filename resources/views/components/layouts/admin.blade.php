@props([
    'title',
    'active',
])

@php
    $navigationItems = [
        'dashboard' => [
            'label' => 'Dashboard',
            'url' => route('admin.dashboard'),
            'icon' => 'icon-dashboard',
        ],
        'products' => [
            'label' => 'Data Produk',
            'url' => route('admin.products.index'),
            'icon' => 'icon-pill',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CSF | {{ $title }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    x-data="{ isSidebarOpen: false }"
    @keydown.escape.window="isSidebarOpen = false"
    class="min-h-screen bg-admin-surface font-sans text-admin-ink antialiased"
>
    <header class="sticky top-0 z-30 flex items-center gap-3 border-b border-admin-line bg-white px-4 py-3 lg:hidden">
        <button
            type="button"
            class="flex size-9 cursor-pointer items-center justify-center rounded-lg text-admin-ink transition hover:bg-admin-surface"
            aria-label="Buka menu"
            :aria-expanded="isSidebarOpen.toString()"
            @click="isSidebarOpen = true"
        >
            <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" d="M3.5 5.5h13M3.5 10h13M3.5 14.5h13" />
            </svg>
        </button>

        <x-admin.brand class="flex-1" />

        <span class="flex size-[30px] items-center justify-center rounded-full bg-admin-brand-subtle text-[13px] font-semibold text-admin-brand">
            A
        </span>
    </header>

    <div
        x-cloak
        x-show="isSidebarOpen"
        x-transition.opacity
        class="fixed inset-0 z-40 bg-[rgba(26,18,18,0.5)] lg:hidden"
        @click="isSidebarOpen = false"
        aria-hidden="true"
    ></div>

    <div class="flex min-h-screen">
        <aside
            :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-[248px] -translate-x-full flex-col gap-7 border-r border-admin-line bg-white px-4 py-6 transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            aria-label="Navigasi admin"
        >
            <x-admin.brand />

            <nav class="flex flex-col gap-1.5">
                <p class="text-[11px] font-semibold text-admin-muted">MENU</p>

                @foreach ($navigationItems as $key => $item)
                    @php($isActive = $key === $active)
                    <a
                        href="{{ $item['url'] }}"
                        @if ($isActive) aria-current="page" @endif
                        @class([
                            'flex items-center gap-3 rounded-xl px-3.5 py-[11px] text-sm transition',
                            'bg-admin-brand-subtle font-semibold text-admin-brand' => $isActive,
                            'font-medium text-admin-muted hover:bg-admin-surface' => ! $isActive,
                        ])
                    >
                        <img
                            src="{{ asset('images/admin/'.$item['icon'].($isActive ? '-active' : '').'.svg') }}"
                            alt=""
                            width="20"
                            height="20"
                            aria-hidden="true"
                        >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto flex flex-col gap-7">
                <a
                    href="{{ route('catalog.index') }}"
                    class="flex items-center gap-2.5 rounded-xl border border-admin-line px-3.5 py-3 text-[13px] font-medium text-admin-ink transition hover:border-admin-brand"
                >
                    <img src="{{ asset('images/admin/icon-eye.svg') }}" alt="" width="18" height="18" aria-hidden="true">
                    Lihat katalog user
                </a>

                <div class="flex items-center gap-2.5 px-1.5 py-1">
                    <span class="flex size-[30px] shrink-0 items-center justify-center rounded-full bg-admin-brand-subtle text-[13px] font-semibold text-admin-brand">
                        A
                    </span>
                    <span class="flex min-w-0 flex-col">
                        <span class="truncate text-[13px] font-semibold text-admin-ink">Admin Apotek</span>
                        <span class="truncate text-[11px] text-admin-muted">admin@csf.co.id</span>
                    </span>
                </div>
            </div>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col gap-5 p-4 sm:p-6 lg:gap-6 lg:p-8">
            @if (session('status'))
                <div role="status" class="rounded-xl border border-stock-safe/20 bg-stock-safe-bg px-4 py-3 text-[13px] font-medium text-stock-safe">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
