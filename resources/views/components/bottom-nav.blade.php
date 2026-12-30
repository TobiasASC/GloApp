@php
    $tabs = [
        [
            'label' => 'Inicio',
            'route' => 'home',
            'active' => request()->routeIs('home'),
            'icon' => 'home',
        ],
        [
            'label' => 'Temas',
            'route' => 'topics.index',
            'active' => request()->routeIs('topics.*'),
            'icon' => 'topics',
        ],
        [
            'label' => 'Mundo',
            'route' => 'world.index',
            'active' => request()->routeIs('world.*'),
            'icon' => 'world',
        ],
        [
            'label' => 'Perfil',
            'route' => 'profile.index',
            'active' => request()->routeIs('profile.*'),
            'icon' => 'profile',
        ],
    ];
@endphp

<nav
    aria-label="Navegación principal"
    class="fixed inset-x-0 bottom-0 z-30 mx-auto w-full max-w-md border-t border-ink-900/10 bg-cream-50/80 backdrop-blur-xl pb-[env(safe-area-inset-bottom)]"
>
    <div class="grid h-16 grid-cols-4 items-center px-2">
        @foreach ($tabs as $tab)
            <a
                href="{{ route($tab['route']) }}"
                @if ($tab['active']) aria-current="page" @endif
                @class([
                    'group relative flex min-h-12 flex-col items-center justify-center gap-1 rounded-xl px-2 py-1.5 text-xs font-medium transition-colors',
                    'text-ink-900 font-semibold' => $tab['active'],
                    'text-ink-500 hover:text-ink-900' => ! $tab['active'],
                ])
            >
                @if ($tab['active'])
                    <span class="absolute top-0 h-0.5 w-8 rounded-full bg-ink-900" aria-hidden="true"></span>
                @endif

                @switch($tab['icon'])
                    @case('home')
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v10.5A1.5 1.5 0 0 0 6.75 21h3.75v-6h3v6h3.75a1.5 1.5 0 0 0 1.5-1.5V9" />
                        </svg>
                        @break

                    @case('topics')
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25h6v6h-6v-6Zm9 0h6v6h-6v-6Zm-9 9h6v6h-6v-6Zm9 0h6v6h-6v-6Z" />
                        </svg>
                        @break

                    @case('world')
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a13.5 13.5 0 0 1 3.6 9A13.5 13.5 0 0 1 12 21a13.5 13.5 0 0 1-3.6-9A13.5 13.5 0 0 1 12 3Z" />
                        </svg>
                        @break

                    @case('profile')
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 19.5a7.5 7.5 0 0 1 15 0" />
                        </svg>
                        @break
                @endswitch

                <span>{{ $tab['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
