<div
    x-cloak
    x-show="guestModalOpen"
    x-transition.opacity.duration.200ms
    @keydown.escape.window="guestModalOpen = false"
    class="fixed inset-0 z-50 flex items-end justify-center bg-ink-900/45 p-4 backdrop-blur-sm sm:items-center"
    role="dialog"
    aria-modal="true"
    aria-labelledby="guest-modal-title"
>
    <div
        @click.outside="guestModalOpen = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-6 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        class="w-full max-w-sm rounded-3xl border border-ink-900/10 bg-cream-50 p-6 shadow-2xl"
    >
        <div class="mb-4 flex items-center justify-between gap-3">
            <span class="inline-flex size-11 items-center justify-center rounded-2xl bg-rose-100 text-rose-700">
                <svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M11.645 20.91a.75.75 0 0 0 .71 0C15.17 19.372 21 15.654 21 9.75A5.25 5.25 0 0 0 12 6.06 5.25 5.25 0 0 0 3 9.75c0 5.904 5.83 9.622 8.645 11.16Z" />
                </svg>
            </span>

            <button
                type="button"
                @click="guestModalOpen = false"
                class="inline-flex size-9 items-center justify-center rounded-full text-ink-500 transition hover:bg-ink-900/10 hover:text-ink-900"
                aria-label="Cerrar aviso"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <h2 id="guest-modal-title" class="text-lg font-semibold text-ink-900">
            Guarda tus palabras favoritas
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-ink-700">
            Estás navegando en <strong>Modo Invitado</strong>. Puedes explorar Inicio, Temas y Mundo libremente, pero necesitas iniciar sesión para guardar favoritos y activar notificaciones.
        </p>

        <div class="mt-6 flex flex-col gap-2.5">
            <a
                href="{{ route('profile.index') }}"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-2xl bg-ink-900 px-4 py-2.5 text-sm font-semibold text-cream-50 transition hover:bg-ink-700"
            >
                Ir a Perfil
            </a>

            <button
                type="button"
                @click="guestModalOpen = false"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-2xl border border-ink-900/10 bg-cream-100 px-4 py-2.5 text-sm font-medium text-ink-900 transition hover:bg-cream-200"
            >
                Seguir explorando
            </button>
        </div>
    </div>
</div>
