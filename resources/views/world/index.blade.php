@extends('layouts.app')

@section('title', 'Mundo — GloApp')

@section('content')
    <section class="flex min-h-dvh flex-col px-5 pt-8 pb-24">
        <header>
            <p class="text-xs font-semibold tracking-widest text-amber-300 uppercase">Sección Mundo</p>
            <h1 class="mt-1 text-2xl font-semibold text-white">Inglés por país y gentilicios</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                Acá vas a explorar dialectos y slang de 🇺🇸 🇬🇧 🇦🇺 🇮🇪 🇨🇦 y el mazo de países con gentilicios y pronunciación.
            </p>
        </header>

        <div class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm font-medium text-slate-200">Próximamente en el Paso 4 del MVP</p>
            <p class="mt-1 text-xs leading-relaxed text-slate-400">
                Ya cargamos los 5 dialectos y 10 países en los seeders, así que ya aparecen mezclados en Inicio.
            </p>
            <a
                href="{{ route('home') }}"
                class="mt-4 inline-flex min-h-10 items-center justify-center rounded-2xl bg-indigo-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-400"
            >
                Volver a Inicio
            </a>
        </div>
    </section>
@endsection
