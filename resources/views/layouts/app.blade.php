<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-950 text-slate-100 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#020617">

    <title>@yield('title', 'GloApp — Aprendé inglés todos los días')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full overflow-x-hidden bg-slate-950 font-sans text-slate-100 selection:bg-indigo-500/40 selection:text-white">
    <div class="relative mx-auto flex min-h-dvh w-full max-w-md flex-col bg-slate-950 md:border-x md:border-white/10 md:shadow-2xl md:shadow-black/60">
        <main class="flex-1">
            @yield('content')
        </main>

        <x-bottom-nav />
    </div>
</body>
</html>
