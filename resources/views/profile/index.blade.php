@extends('layouts.app')

@section('title', 'Perfil — GloApp')

@section('content')
    <section class="flex min-h-dvh flex-col px-5 pt-8 pb-24">
        <header>
            <p class="text-xs font-semibold tracking-widest text-emerald-300 uppercase">Sección Perfil</p>
            <h1 class="mt-1 text-2xl font-semibold text-white">Tu cuenta y favoritos</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                Desde acá vas a iniciar sesión, revisar tus palabras favoritas y configurar tus notificaciones diarias.
            </p>
        </header>

        <div class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-5">
            @auth
                <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                <p class="mt-0.5 text-xs text-slate-400">{{ auth()->user()->email }}</p>
            @else
                <p class="text-sm font-medium text-slate-200">Estás en Modo Invitado</p>
                <p class="mt-1 text-xs leading-relaxed text-slate-400">
                    Las cuentas de usuario (Laravel Breeze) y la lista de Favoritos se habilitan en el Paso 5 del MVP.
                </p>
            @endauth

            <a
                href="{{ route('home') }}"
                class="mt-4 inline-flex min-h-10 items-center justify-center rounded-2xl bg-indigo-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-400"
            >
                Volver a Inicio
            </a>
        </div>
    </section>
@endsection
