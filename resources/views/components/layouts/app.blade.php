@props(['title' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CSF | {{ $title ?? 'Cahaya Sintesa Farma' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface-page font-sans text-ink antialiased">
    <div class="flex-1">
        {{ $slot }}
    </div>

    <x-site.footer />
    <x-catalog.search-modal />
</body>
</html>
