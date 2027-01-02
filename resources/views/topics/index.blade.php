@extends('layouts.app')

@section('title', 'Temas — GloApp')

@php
    $cefrLevels = [
        [
            'code' => 'A1',
            'name' => 'Principiante',
            'description' => 'Bases y expresiones esenciales',
            'tier' => 'Básico',
            'badge_classes' => 'border-emerald-900/15 bg-emerald-900/10 text-emerald-900',
            'bars' => 1,
        ],
        [
            'code' => 'A2',
            'name' => 'Elemental',
            'description' => 'Rutinas, compras y viajes',
            'tier' => 'Básico',
            'badge_classes' => 'border-emerald-900/15 bg-emerald-900/10 text-emerald-900',
            'bars' => 2,
        ],
        [
            'code' => 'B1',
            'name' => 'Intermedio',
            'description' => 'Conversación cotidiana',
            'tier' => 'Intermedio',
            'badge_classes' => 'border-amber-900/15 bg-amber-900/10 text-amber-900',
            'bars' => 3,
        ],
        [
            'code' => 'B2',
            'name' => 'Intermedio alto',
            'description' => 'Fluidez y matices naturales',
            'tier' => 'Intermedio',
            'badge_classes' => 'border-amber-900/15 bg-amber-900/10 text-amber-900',
            'bars' => 4,
        ],
        [
            'code' => 'C1',
            'name' => 'Avanzado',
            'description' => 'Precisión, tono y estilo',
            'tier' => 'Avanzado',
            'badge_classes' => 'border-rose-900/15 bg-rose-900/10 text-rose-900',
            'bars' => 5,
        ],
        [
            'code' => 'C2',
            'name' => 'Maestría',
            'description' => 'Dominio rico y sutil',
            'tier' => 'Avanzado',
            'badge_classes' => 'border-rose-900/15 bg-rose-900/10 text-rose-900',
            'bars' => 6,
        ],
    ];

    $generalTopics = [
        [
            'slug' => 'human-body',
            'name' => 'Cuerpo humano',
            'description' => 'Partes del cuerpo, sentidos y salud',
            'icon' => 'human-body',
            'icon_classes' => 'border-rose-900/15 bg-rose-900/10 text-rose-900',
        ],
        [
            'slug' => 'emotions',
            'name' => 'Emociones',
            'description' => 'Sentimientos y estados de ánimo',
            'icon' => 'emotions',
            'icon_classes' => 'border-amber-900/15 bg-amber-900/10 text-amber-900',
        ],
        [
            'slug' => 'people',
            'name' => 'Personas',
            'description' => 'Familia, personalidad y vínculos',
            'icon' => 'people',
            'icon_classes' => 'border-olive-700/20 bg-olive-700/10 text-olive-700',
        ],
        [
            'slug' => 'general-culture',
            'name' => 'Cultura general',
            'description' => 'Arte, ciencia, historia y saber',
            'icon' => 'general-culture',
            'icon_classes' => 'border-ink-900/15 bg-ink-900/10 text-ink-900',
        ],
        [
            'slug' => 'animals',
            'name' => 'Animales',
            'description' => 'Fauna, mascotas y naturaleza',
            'icon' => 'animals',
            'icon_classes' => 'border-emerald-900/15 bg-emerald-900/10 text-emerald-900',
        ],
        [
            'slug' => 'objects',
            'name' => 'Objetos',
            'description' => 'Cosas cotidianas y herramientas',
            'icon' => 'objects',
            'icon_classes' => 'border-amber-900/15 bg-amber-900/10 text-amber-900',
        ],
        [
            'slug' => 'weather',
            'name' => 'Clima',
            'description' => 'Tiempo, estaciones y fenómenos',
            'icon' => 'weather',
            'icon_classes' => 'border-sky-900/15 bg-sky-900/10 text-sky-900',
        ],
        [
            'slug' => 'places',
            'name' => 'Lugares',
            'description' => 'Ciudad, espacios y destinos',
            'icon' => 'places',
            'icon_classes' => 'border-rose-900/15 bg-rose-900/10 text-rose-900',
        ],
        [
            'slug' => 'expressions',
            'name' => 'Expresiones',
            'description' => 'Frases hechas y modismos',
            'icon' => 'expressions',
            'icon_classes' => 'border-olive-700/20 bg-olive-700/10 text-olive-700',
        ],
        [
            'slug' => 'daily-life',
            'name' => 'Vida cotidiana',
            'description' => 'Casa, compras y rutinas',
            'icon' => 'daily-life',
            'icon_classes' => 'border-amber-900/15 bg-amber-900/10 text-amber-900',
        ],
        [
            'slug' => 'work-tech',
            'name' => 'Trabajo y Tech',
            'description' => 'Oficina, software y negocios',
            'icon' => 'work-tech',
            'icon_classes' => 'border-ink-900/15 bg-ink-900/10 text-ink-900',
        ],
        [
            'slug' => 'travel',
            'name' => 'Viajes',
            'description' => 'Aeropuertos, hoteles y rutas',
            'icon' => 'travel',
            'icon_classes' => 'border-sky-900/15 bg-sky-900/10 text-sky-900',
        ],
    ];
@endphp

@section('content')
    <div class="flex min-h-dvh flex-col px-5 pt-8 pb-24">
        {{-- Encabezado principal --}}
        <header>
            <p class="text-xs font-semibold tracking-widest text-olive-700 uppercase">Explorar</p>
            <h1 class="mt-1 font-serif text-4xl font-medium tracking-tight text-ink-900">Temas</h1>
            <p class="mt-1.5 text-sm leading-relaxed text-ink-700">
                Elige un nivel CEFR o una categoría para enfocar tu práctica diaria.
            </p>
        </header>

        {{-- Sección CEFR Level --}}
        <section aria-labelledby="cefr-levels-heading" class="mt-7">
            <div class="flex items-baseline justify-between gap-2">
                <div>
                    <h2 id="cefr-levels-heading" class="text-base font-semibold tracking-tight text-ink-900">
                        Nivel CEFR
                    </h2>
                    <p class="mt-0.5 text-xs text-ink-500">Progreso de A1 a C2</p>
                </div>
                <span class="rounded-full border border-ink-900/10 bg-cream-50/75 px-2.5 py-0.5 text-[11px] font-medium text-ink-700 backdrop-blur-sm">
                    {{ count($cefrLevels) }} niveles
                </span>
            </div>

            <div class="mt-3.5 grid grid-cols-2 gap-3">
                @foreach ($cefrLevels as $level)
                    <button
                        type="button"
                        data-cefr-card="{{ $level['code'] }}"
                        class="group flex min-h-32 flex-col justify-between rounded-3xl border border-ink-900/10 bg-cream-50/85 p-4 text-left shadow-xs backdrop-blur-md transition duration-150 hover:border-ink-900/20 hover:bg-cream-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-900 active:scale-[0.98]"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <span class="font-serif text-3xl leading-none font-semibold tracking-tight text-ink-900">
                                {{ $level['code'] }}
                            </span>

                            <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold tracking-wide {{ $level['badge_classes'] }}">
                                {{ $level['tier'] }}
                            </span>
                        </div>

                        <div class="mt-3.5 flex-1">
                            <p class="text-sm font-semibold leading-snug text-ink-900">
                                {{ $level['name'] }}
                            </p>
                            <p class="mt-0.5 text-xs leading-snug text-ink-500">
                                {{ $level['description'] }}
                            </p>
                        </div>

                        {{-- Indicador visual de nivel --}}
                        <div class="mt-3 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1" aria-hidden="true">
                                @for ($i = 1; $i <= 6; $i++)
                                    <span @class([
                                        'h-1 w-2.5 rounded-full transition-colors',
                                        'bg-ink-900/75' => $i <= $level['bars'],
                                        'bg-ink-900/15' => $i > $level['bars'],
                                    ])></span>
                                @endfor
                            </div>

                            <svg
                                class="size-4 shrink-0 text-ink-500 transition-transform duration-150 group-hover:translate-x-0.5 group-hover:text-ink-900"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
                            </svg>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>

        {{-- Sección General --}}
        <section aria-labelledby="general-topics-heading" class="mt-8">
            <div class="flex items-baseline justify-between gap-2">
                <div>
                    <h2 id="general-topics-heading" class="text-base font-semibold tracking-tight text-ink-900">
                        General
                    </h2>
                    <p class="mt-0.5 text-xs text-ink-500">Vocabulario esencial por categoría</p>
                </div>
                <span class="rounded-full border border-ink-900/10 bg-cream-50/75 px-2.5 py-0.5 text-[11px] font-medium text-ink-700 backdrop-blur-sm">
                    {{ count($generalTopics) }} temas
                </span>
            </div>

            <div class="mt-3.5 grid grid-cols-2 gap-3">
                @foreach ($generalTopics as $topic)
                    <button
                        type="button"
                        data-topic-card="{{ $topic['slug'] }}"
                        class="group flex min-h-36 flex-col rounded-3xl border border-ink-900/10 bg-cream-50/85 p-4 text-left shadow-xs backdrop-blur-md transition duration-150 hover:border-ink-900/20 hover:bg-cream-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-900 active:scale-[0.98]"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-2xl border {{ $topic['icon_classes'] }}">
                                @switch($topic['icon'])
                                    @case('human-body')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="12" cy="5" r="2.25" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 10.25c2.2-.75 4.35-1.15 6.5-1.15s4.3.4 6.5 1.15M12 9.1v5.15m0 0-2.75 6.25M12 14.25l2.75 6.25" />
                                        </svg>
                                        @break

                                    @case('emotions')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.75 14.5a3.75 3.75 0 0 0 6.5 0" />
                                            <circle cx="9.25" cy="10" r="1" fill="currentColor" stroke="none" />
                                            <circle cx="14.75" cy="10" r="1" fill="currentColor" stroke="none" />
                                        </svg>
                                        @break

                                    @case('people')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="9.5" cy="7.5" r="3" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 19.25a6 6 0 0 1 12 0M15.5 5.25a2.5 2.5 0 1 1 0 5M16.25 13.75c2.35.35 4.25 2.25 4.25 5.5" />
                                        </svg>
                                        @break

                                    @case('general-culture')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25c-1.85-1.2-4.35-1.65-7-1.25v12.5c2.65-.4 5.15.05 7 1.25m0-12.5c1.85-1.2 4.35-1.65 7-1.25v12.5c-2.65-.4-5.15.05-7 1.25m0-12.5v12.5" />
                                        </svg>
                                        @break

                                    @case('animals')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="6.5" cy="11.5" r="1.5" />
                                            <circle cx="10" cy="8.25" r="1.5" />
                                            <circle cx="14" cy="8.25" r="1.5" />
                                            <circle cx="17.5" cy="11.5" r="1.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 16.5c0-1.9 1.7-3.5 3.75-3.5s3.75 1.6 3.75 3.5c0 1.45-1.05 2.25-2.3 2.25-.65 0-1.05-.25-1.45-.25s-.8.25-1.45.25c-1.25 0-2.3-.8-2.3-2.25Z" />
                                        </svg>
                                        @break

                                    @case('objects')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 7.5-7.5-4-7.5 4m15 0-7.5 4m7.5-4v9l-7.5 4m-7.5-13 7.5 4m-7.5-4v9l7.5 4m0-9v9" />
                                        </svg>
                                        @break

                                    @case('weather')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.8 7.5a2.75 2.75 0 0 1 5.05 2.45M16.25 4.25v-1M19.25 5.5l.7-.7M20.5 8.5h1" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 19h8.75a3 3 0 0 0 .45-5.97 4.25 4.25 0 0 0-8.18-.95A3.5 3.5 0 0 0 6.5 19Z" />
                                        </svg>
                                        @break

                                    @case('places')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25s6-5.1 6-10.25a6 6 0 1 0-12 0c0 5.15 6 10.25 6 10.25Z" />
                                            <circle cx="12" cy="10" r="2.25" />
                                        </svg>
                                        @break

                                    @case('expressions')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5c4.56 0 8.25 3.13 8.25 7s-3.69 7-8.25 7a9.4 9.4 0 0 1-3.1-.52L4.5 19.5l1.35-3.2A6.53 6.53 0 0 1 3.75 11.5c0-3.87 3.69-7 8.25-7Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10.25h7m-7 3h4.5" />
                                        </svg>
                                        @break

                                    @case('daily-life')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10.25h10.5v4.5a4.5 4.5 0 0 1-4.5 4.5H9.5a4.5 4.5 0 0 1-4.5-4.5v-4.5Zm10.5 1h1.75a2.25 2.25 0 0 1 0 4.5H15.5M8.25 7.5c0-1 .75-1.5.75-2.5m3.25 2.5c0-1 .75-1.5.75-2.5" />
                                        </svg>
                                        @break

                                    @case('work-tech')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <rect x="4.5" y="5.5" width="15" height="10.5" rx="1.75" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.75 18.5h18.5M9.75 9.5 8 10.75 9.75 12m4.5-2.5L16 10.75 14.25 12" />
                                        </svg>
                                        @break

                                    @case('travel')
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.8 19.2 16 11l3.5-3.5a2.12 2.12 0 1 0-3-3L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2Z" />
                                        </svg>
                                        @break
                                @endswitch
                            </span>

                            <svg
                                class="mt-1 size-4 shrink-0 text-ink-500 transition-transform duration-150 group-hover:translate-x-0.5 group-hover:text-ink-900"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
                            </svg>
                        </div>

                        <div class="mt-4">
                            <p class="text-sm font-semibold leading-snug text-ink-900">
                                {{ $topic['name'] }}
                            </p>
                            <p class="mt-0.5 text-xs leading-snug text-ink-500">
                                {{ $topic['description'] }}
                            </p>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>
    </div>
@endsection
