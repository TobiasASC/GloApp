@extends('layouts.app')

@section('title', 'Temas — GloApp')

@section('content')
    <section class="flex min-h-dvh flex-col px-5 pt-8 pb-24">
        <header>
            <p class="text-xs font-semibold tracking-widest text-olive-700 uppercase">Sección Temas</p>
            <h1 class="mt-1 text-2xl font-semibold text-ink-900">Categorías y niveles</h1>
            <p class="mt-2 text-sm leading-relaxed text-ink-700">
                Acá vas a poder elegir categorías temáticas y filtrar palabras por nivel CEFR (A1 a C1).
            </p>
        </header>

        <div class="mt-8 rounded-3xl border border-ink-900/10 bg-cream-50/80 p-5 shadow-xs backdrop-blur-md">
            <p class="text-sm font-semibold text-ink-900">Próximamente en el Paso 3 del MVP</p>
            <p class="mt-1 text-xs leading-relaxed text-ink-700">
                Mientras tanto, podés practicar palabras de todos los temas desde Inicio.
            </p>
            <a
                href="{{ route('home') }}"
                class="mt-4 inline-flex min-h-10 items-center justify-center rounded-2xl bg-ink-900 px-4 py-2 text-xs font-semibold text-cream-50 transition hover:bg-ink-700"
            >
                Volver a Inicio
            </a>
        </div>
    </section>
@endsection
