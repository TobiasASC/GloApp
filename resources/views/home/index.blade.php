@extends('layouts.app')

@section('title', 'Inicio — GloApp')

@section('content')
    <div
        x-data="wordFeed({
            isAuthenticated: @js(auth()->check()),
            initialFavorites: @js($favoriteWordIds),
            csrfToken: @js(csrf_token()),
        })"
        @keydown.arrow-down.window.prevent="scrollStep(1)"
        @keydown.arrow-up.window.prevent="scrollStep(-1)"
        class="relative h-dvh w-full overflow-hidden"
    >
        {{-- Barra superior flotante --}}
        <div class="pointer-events-none fixed inset-x-0 top-0 z-20 mx-auto flex w-full max-w-md items-center justify-between gap-2 px-4 pt-3 pb-2">
            <div class="pointer-events-auto inline-flex items-center gap-2 rounded-full border border-ink-900/10 bg-cream-50/80 px-3.5 py-1.5 shadow-xs backdrop-blur-md">
                <span class="size-2 rounded-full bg-olive-700" aria-hidden="true"></span>
                <span class="text-sm font-semibold tracking-tight text-ink-900">GloApp</span>
            </div>

            <div class="pointer-events-auto flex items-center gap-2">
                <button
                    type="button"
                    @click="toggleMeaningMode()"
                    :class="showMeaning
                        ? 'border-ink-900/10 bg-cream-50/80 text-ink-900 hover:bg-cream-50'
                        : 'border-ink-900 bg-ink-900 text-cream-50 hover:bg-ink-700'"
                    class="inline-flex min-h-9 items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium shadow-xs backdrop-blur-md transition"
                    title="Alternar visibilidad del significado en español"
                >
                    <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="2.75" />
                    </svg>
                    <span x-text="showMeaning ? 'Español: sí' : 'Modo estudio'"></span>
                </button>

                <a
                    href="{{ route('home') }}"
                    class="inline-flex size-9 items-center justify-center rounded-full border border-ink-900/10 bg-cream-50/80 text-ink-900 shadow-xs backdrop-blur-md transition hover:bg-cream-50"
                    aria-label="Mezclar palabras"
                    title="Mezclar palabras"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 3h5v5M4 20 21 3M21 16v5h-5M15 15l6 6M4 4l5 5" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Feed vertical a pantalla completa con CSS Scroll Snap --}}
        <section
            x-ref="feed"
            aria-label="Tarjetas de vocabulario"
            class="no-scrollbar h-dvh w-full snap-y snap-mandatory overflow-y-auto scroll-smooth"
        >
            @forelse ($words as $word)
                <x-word-card
                    :word="$word"
                    :index="$loop->index"
                    :total="$words->count()"
                />
            @empty
                <div class="flex h-dvh snap-start flex-col items-center justify-center px-6 pb-20 text-center">
                    <span class="mb-4 inline-flex size-14 items-center justify-center rounded-3xl border border-ink-900/10 bg-cream-50/80 text-2xl shadow-xs backdrop-blur-md">
                        📚
                    </span>
                    <h1 class="text-xl font-semibold text-ink-900">Todavía no hay palabras cargadas</h1>
                    <p class="mt-2 max-w-xs text-sm text-ink-700">
                        Ejecuta los seeders iniciales para empezar a explorar el feed de vocabulario.
                    </p>
                </div>
            @endforelse

            @if ($words->isNotEmpty())
                <div class="flex h-dvh snap-start snap-always flex-col items-center justify-center px-6 pb-24 text-center">
                    <div class="w-full max-w-xs rounded-3xl border border-ink-900/10 bg-cream-50/80 p-6 shadow-sm backdrop-blur-md">
                        <span class="mx-auto mb-4 inline-flex size-14 items-center justify-center rounded-3xl border border-ink-900/10 bg-cream-100 text-2xl">
                            ✨
                        </span>
                        <h2 class="text-2xl font-semibold text-ink-900">¡Buen repaso!</h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink-700">
                            Recorriste las {{ $words->count() }} palabras de esta tanda. Puedes mezclar otra tanda o explorar por categoría.
                        </p>

                        <div class="mt-6 flex w-full flex-col gap-2.5">
                            <a
                                href="{{ route('home') }}"
                                class="inline-flex min-h-11 w-full items-center justify-center rounded-2xl bg-ink-900 px-5 py-2.5 text-sm font-semibold text-cream-50 transition hover:bg-ink-700"
                            >
                                Mezclar otra tanda
                            </a>

                            <a
                                href="{{ route('world.index') }}"
                                class="inline-flex min-h-11 w-full items-center justify-center rounded-2xl border border-ink-900/10 bg-cream-100 px-5 py-2.5 text-sm font-medium text-ink-900 transition hover:bg-cream-200"
                            >
                                Explorar Mundo
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        {{-- Sheet de Info extra --}}
        <div
            x-cloak
            x-show="activeInfo !== null"
            x-transition.opacity.duration.200ms
            @keydown.escape.window="closeInfo()"
            class="fixed inset-0 z-40 flex items-end justify-center bg-ink-900/45 p-4 backdrop-blur-sm sm:items-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="word-info-title"
        >
            <div
                @click.outside="closeInfo()"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-6 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                class="w-full max-w-sm rounded-3xl border border-ink-900/10 bg-cream-50 p-6 shadow-2xl"
            >
                <template x-if="activeInfo">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-olive-700" x-text="(activeInfo.category_icon ? activeInfo.category_icon + ' ' : '') + (activeInfo.category_name ?? 'Vocabulario')"></p>
                                <h2 id="word-info-title" class="mt-1 font-serif text-3xl font-medium text-ink-900" x-text="activeInfo.term_en"></h2>
                                <p class="mt-0.5 text-sm text-ink-700" x-text="activeInfo.translation_es"></p>
                            </div>

                            <button
                                type="button"
                                @click="closeInfo()"
                                class="inline-flex size-9 shrink-0 items-center justify-center rounded-full text-ink-500 transition hover:bg-ink-900/10 hover:text-ink-900"
                                aria-label="Cerrar información"
                            >
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-full border border-ink-900/10 bg-cream-100 px-2.5 py-1 font-mono text-xs text-ink-700" x-text="'Acento: ' + activeInfo.accent_code"></span>
                            <template x-if="activeInfo.cefr_level">
                                <span class="rounded-full border border-ink-900/10 bg-cream-100 px-2.5 py-1 text-xs font-medium text-ink-700" x-text="'Nivel: ' + activeInfo.cefr_level"></span>
                            </template>
                            <template x-if="activeInfo.country_code">
                                <span class="rounded-full border border-ink-900/10 bg-cream-100 px-2.5 py-1 font-mono text-xs text-ink-700" x-text="'País: ' + activeInfo.country_code"></span>
                            </template>
                        </div>

                        <div class="mt-5 flex flex-col gap-3 text-sm">
                            <template x-if="activeInfo.metadata?.us_equivalent">
                                <div class="rounded-2xl border border-amber-900/10 bg-amber-50/80 p-3.5">
                                    <p class="text-[11px] font-semibold tracking-wide text-amber-900 uppercase">Equivalente en EE. UU.</p>
                                    <p class="mt-1 font-medium text-ink-900" x-text="activeInfo.metadata.us_equivalent"></p>
                                </div>
                            </template>

                            <template x-if="activeInfo.metadata?.uk_equivalent">
                                <div class="rounded-2xl border border-amber-900/10 bg-amber-50/80 p-3.5">
                                    <p class="text-[11px] font-semibold tracking-wide text-amber-900 uppercase">Equivalente en Reino Unido</p>
                                    <p class="mt-1 font-medium text-ink-900" x-text="activeInfo.metadata.uk_equivalent"></p>
                                </div>
                            </template>

                            <template x-if="activeInfo.metadata?.demonym">
                                <div class="rounded-2xl border border-emerald-900/15 bg-emerald-50/80 p-3.5">
                                    <p class="text-[11px] font-semibold tracking-wide text-emerald-900 uppercase">Gentilicio y capital</p>
                                    <p class="mt-1 font-medium text-ink-900">
                                        <span x-text="activeInfo.metadata.demonym"></span>
                                        <template x-if="activeInfo.metadata.demonym_phonetic">
                                            <span class="ml-1 font-mono text-xs text-emerald-800" x-text="activeInfo.metadata.demonym_phonetic"></span>
                                        </template>
                                    </p>
                                    <template x-if="activeInfo.metadata.demonym_es">
                                        <p class="mt-0.5 text-xs text-ink-700" x-text="'En español: ' + activeInfo.metadata.demonym_es"></p>
                                    </template>
                                    <template x-if="activeInfo.metadata.capital">
                                        <p class="mt-1 text-xs text-ink-700" x-text="'Capital: ' + activeInfo.metadata.capital"></p>
                                    </template>
                                </div>
                            </template>

                            <template x-if="activeInfo.metadata?.fun_fact">
                                <div class="rounded-2xl border border-ink-900/10 bg-cream-100/90 p-3.5">
                                    <p class="text-[11px] font-semibold tracking-wide text-olive-700 uppercase">Dato curioso</p>
                                    <p class="mt-1 leading-relaxed text-ink-900" x-text="activeInfo.metadata.fun_fact"></p>
                                </div>
                            </template>
                        </div>

                        <button
                            type="button"
                            @click="closeInfo()"
                            class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-2xl bg-ink-900 px-4 py-2.5 text-sm font-semibold text-cream-50 transition hover:bg-ink-700"
                        >
                            Entendido
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- Modal de Modo Invitado --}}
        <x-guest-modal />

        {{-- Toast de feedback rápido --}}
        <div
            x-cloak
            x-show="toastMessage !== ''"
            x-transition.opacity.duration.150ms
            role="status"
            aria-live="polite"
            class="pointer-events-none fixed inset-x-0 bottom-20 z-50 mx-auto flex w-full max-w-md justify-center px-4"
        >
            <div class="rounded-full bg-ink-900/95 px-4 py-2 text-xs font-medium text-cream-50 shadow-lg backdrop-blur-md">
                <span x-text="toastMessage"></span>
            </div>
        </div>
    </div>
@endsection
