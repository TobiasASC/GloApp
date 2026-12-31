@extends('layouts.app')

@section('title', 'Perfil — GloApp')

@section('content')
    <section class="flex min-h-dvh flex-col px-5 pt-8 pb-24">
        <header>
            <p class="text-xs font-semibold tracking-widest text-olive-700 uppercase">Sección Perfil</p>
            <h1 class="mt-1 text-2xl font-semibold text-ink-900">Tu cuenta y favoritos</h1>
            <p class="mt-2 text-sm leading-relaxed text-ink-700">
                Desde aquí podrás iniciar sesión, revisar tus palabras favoritas y configurar tus notificaciones diarias.
            </p>
        </header>

        <div class="mt-8 rounded-3xl border border-ink-900/10 bg-cream-50/80 p-5 shadow-xs backdrop-blur-md">
            @auth
                <p class="text-sm font-semibold text-ink-900">{{ auth()->user()->name }}</p>
                <p class="mt-0.5 text-xs text-ink-700">{{ auth()->user()->email }}</p>
            @else
                <p class="text-sm font-semibold text-ink-900">Estás en Modo Invitado</p>
                <p class="mt-1 text-xs leading-relaxed text-ink-700">
                    Las cuentas de usuario (Laravel Breeze) y la lista de Favoritos se habilitan en el Paso 5 del MVP.
                </p>
            @endauth

            <a
                href="{{ route('home') }}"
                class="mt-4 inline-flex min-h-10 items-center justify-center rounded-2xl bg-ink-900 px-4 py-2 text-xs font-semibold text-cream-50 transition hover:bg-ink-700"
            >
                Volver a Inicio
            </a>
        </div>
    </section>
@endsection
