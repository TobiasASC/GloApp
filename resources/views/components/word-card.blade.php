@props([
    'word',
    'index' => 0,
    'total' => 0,
])

@php
    $category = $word->category;
    $metadata = $word->metadata ?? [];
    $categoryType = $category?->type ?? 'topic';

    $gradientClass = match ($categoryType) {
        'dialect' => 'from-amber-950/60 via-slate-950 to-slate-950',
        'country' => 'from-emerald-950/60 via-slate-950 to-slate-950',
        default => 'from-indigo-950/70 via-slate-950 to-slate-950',
    };

    $badgeAccentClass = match ($categoryType) {
        'dialect' => 'border-amber-400/20 bg-amber-400/10 text-amber-200',
        'country' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200',
        default => 'border-indigo-400/20 bg-indigo-400/10 text-indigo-200',
    };

    $wordPayload = [
        'id' => $word->id,
        'term_en' => $word->term_en,
        'translation_es' => $word->translation_es,
        'phonetic' => $word->phonetic,
        'cefr_level' => $word->cefr_level,
        'country_code' => $word->country_code,
        'accent_code' => $word->accent_code,
        'example_en' => $word->example_en,
        'example_es' => $word->example_es,
        'category_name' => $category?->name,
        'category_icon' => $category?->icon,
        'category_type' => $categoryType,
        'metadata' => $metadata,
        'favorite_url' => route('words.favorite', $word),
    ];
@endphp

<article
    data-word-card="{{ $word->id }}"
    class="relative flex h-dvh w-full shrink-0 snap-start snap-always flex-col justify-between bg-gradient-to-b {{ $gradientClass }} px-5 pt-20 pb-24"
>
    {{-- Encabezado de metadatos de la tarjeta --}}
    <header class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-2">
            @if ($category)
                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-medium {{ $badgeAccentClass }}">
                    @if ($category->icon)
                        <span aria-hidden="true">{{ $category->icon }}</span>
                    @endif
                    <span>{{ $category->name }}</span>
                </span>
            @endif

            @if ($word->cefr_level)
                <span class="inline-flex items-center rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-xs font-semibold tracking-wide text-slate-300">
                    {{ $word->cefr_level }}
                </span>
            @endif
        </div>

        <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[11px] text-slate-300">
            {{ $word->accent_code }}
        </span>
    </header>

    {{-- Contenido principal de la flashcard --}}
    <div class="my-auto flex flex-col items-center py-4 text-center">
        @if (! empty($metadata['part_of_speech']))
            <p class="mb-2 text-xs font-medium tracking-widest text-slate-400 uppercase">
                {{ $metadata['part_of_speech'] }}
            </p>
        @endif

        <h1 class="max-w-full break-words text-4xl font-semibold tracking-tight text-white sm:text-5xl">
            {{ $word->term_en }}
        </h1>

        <div class="mt-3 flex flex-wrap items-center justify-center gap-2.5">
            @if ($word->phonetic)
                <span class="font-mono text-sm text-slate-300">
                    {{ $word->phonetic }}
                </span>
            @endif

            <button
                type="button"
                @click="speak(@js($word->term_en), @js($word->accent_code), 'term-{{ $word->id }}')"
                :class="speakingKey === 'term-{{ $word->id }}'
                    ? 'border-indigo-400/50 bg-indigo-500/25 text-indigo-200'
                    : 'border-white/15 bg-white/10 text-slate-100 hover:bg-white/15'"
                class="inline-flex min-h-10 items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-medium transition"
                aria-label="Escuchar pronunciación de {{ $word->term_en }}"
            >
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5 6 9H3v6h3l5 4V5Zm4.5 3.5a5 5 0 0 1 0 7m2.8-9.8a9 9 0 0 1 0 12.6" />
                </svg>
                <span x-text="speakingKey === 'term-{{ $word->id }}' ? 'Escuchando...' : 'Pronunciar'"></span>
            </button>
        </div>

        {{-- Significado configurable (siempre visible o tocar para revelar) --}}
        <div class="mt-7 w-full">
            <div x-show="isMeaningVisible({{ $word->id }})" x-transition.opacity.duration.150ms>
                <p class="text-xl font-medium text-indigo-200 sm:text-2xl">
                    {{ $word->translation_es }}
                </p>

                @if (! empty($metadata['demonym']))
                    <div class="mx-auto mt-4 inline-flex flex-wrap items-center justify-center gap-2 rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-2 text-sm text-emerald-100">
                        <span class="text-xs font-medium tracking-wide text-emerald-300 uppercase">Gentilicio:</span>
                        <span class="font-semibold">{{ $metadata['demonym'] }}</span>
                        @if (! empty($metadata['demonym_phonetic']))
                            <span class="font-mono text-xs text-emerald-200/80">{{ $metadata['demonym_phonetic'] }}</span>
                        @endif
                        <button
                            type="button"
                            @click="speak(@js($metadata['demonym']), @js($word->accent_code), 'demonym-{{ $word->id }}')"
                            class="inline-flex size-7 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-100 transition hover:bg-emerald-400/30"
                            aria-label="Escuchar gentilicio {{ $metadata['demonym'] }}"
                        >
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5 6 9H3v6h3l5 4V5Zm4.5 3.5a5 5 0 0 1 0 7" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            <div x-cloak x-show="! isMeaningVisible({{ $word->id }})">
                <button
                    type="button"
                    @click="revealMeaning({{ $word->id }})"
                    class="inline-flex min-h-11 items-center gap-2 rounded-2xl border border-dashed border-indigo-400/40 bg-indigo-500/10 px-5 py-2.5 text-sm font-medium text-indigo-200 transition hover:bg-indigo-500/20"
                >
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="2.75" />
                    </svg>
                    <span>Tocá para revelar el significado</span>
                </button>
            </div>
        </div>

        {{-- Ejemplo en contexto --}}
        @if ($word->example_en)
            <div class="mt-6 w-full rounded-3xl border border-white/10 bg-white/5 p-4 text-left backdrop-blur-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm leading-relaxed text-slate-100">
                        “{{ $word->example_en }}”
                    </p>

                    <button
                        type="button"
                        @click="speak(@js($word->example_en), @js($word->accent_code), 'example-{{ $word->id }}')"
                        class="inline-flex size-8 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-300 transition hover:bg-white/15 hover:text-white"
                        aria-label="Escuchar oración de ejemplo"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5 6 9H3v6h3l5 4V5Zm4.5 3.5a5 5 0 0 1 0 7" />
                        </svg>
                    </button>
                </div>

                @if ($word->example_es)
                    <p
                        x-show="isMeaningVisible({{ $word->id }})"
                        x-transition.opacity.duration.150ms
                        class="mt-2 border-t border-white/10 pt-2 text-xs leading-relaxed text-slate-400"
                    >
                        {{ $word->example_es }}
                    </p>
                @endif
            </div>
        @endif
    </div>

    {{-- Acciones rápidas de la tarjeta --}}
    <footer class="flex flex-col items-center gap-3">
        <div class="grid w-full grid-cols-3 gap-2.5">
            <button
                type="button"
                @click="toggleFavorite(@js($wordPayload))"
                :disabled="pendingFavoriteId === {{ $word->id }}"
                :class="isFavorite({{ $word->id }})
                    ? 'border-rose-400/40 bg-rose-500/20 text-rose-200'
                    : 'border-white/10 bg-white/5 text-slate-200 hover:bg-white/10'"
                class="flex min-h-12 items-center justify-center gap-2 rounded-2xl border px-3 py-2.5 text-xs font-medium transition disabled:opacity-60"
                :aria-pressed="isFavorite({{ $word->id }}).toString()"
            >
                <svg
                    class="size-5 shrink-0"
                    viewBox="0 0 24 24"
                    :fill="isFavorite({{ $word->id }}) ? 'currentColor' : 'none'"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c-4.5-2.7-8.25-6.15-8.25-10.5A4.75 4.75 0 0 1 12 6.45a4.75 4.75 0 0 1 8.25 3.3c0 4.35-3.75 7.8-8.25 10.5Z" />
                </svg>
                <span x-text="isFavorite({{ $word->id }}) ? 'Favorita' : 'Favorito'"></span>
            </button>

            <button
                type="button"
                @click="openInfo(@js($wordPayload))"
                class="flex min-h-12 items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-medium text-slate-200 transition hover:bg-white/10"
            >
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01" />
                </svg>
                <span>Info extra</span>
            </button>

            <button
                type="button"
                @click="shareWord(@js($wordPayload))"
                class="flex min-h-12 items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-medium text-slate-200 transition hover:bg-white/10"
            >
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 12a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm13.5-6a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm0 12a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0ZM7.2 10.9l9.6-4.8m-9.6 7 9.6 4.8" />
                </svg>
                <span>Compartir</span>
            </button>
        </div>

        <div class="flex items-center gap-2 text-[11px] text-slate-500">
            @if ($index === 0 && $total > 1)
                <span>Deslizá hacia arriba para la próxima</span>
                <span aria-hidden="true">↑</span>
            @else
                <span>{{ $index + 1 }} / {{ $total }}</span>
            @endif
        </div>
    </footer>
</article>
