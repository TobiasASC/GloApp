<!DOCTYPE html>
<html lang="es" class="h-full bg-cream-200 text-ink-900 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F3EDE1">

    <title>@yield('title', 'GloApp — Aprende inglés todos los días')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,500..700;1,400..600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full overflow-x-hidden bg-cream-200 font-sans text-ink-900 selection:bg-olive-700/20 selection:text-ink-900">
    <div class="relative mx-auto flex min-h-dvh w-full max-w-md flex-col overflow-hidden bg-cream-100 md:border-x md:border-ink-900/10 md:shadow-2xl md:shadow-ink-900/15">
        {{-- Imagen de fondo fija dentro del contenedor principal --}}
        <div
            aria-hidden="true"
            class="pointer-events-none fixed inset-y-0 left-1/2 z-0 w-full max-w-md -translate-x-1/2 bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('images/bg-cream.jpg') }}');"
        >
            <div class="size-full bg-cream-50/35"></div>
        </div>

        <main class="relative z-10 flex-1">
            @yield('content')
        </main>

        <x-bottom-nav />
    </div>
</body>
</html>
