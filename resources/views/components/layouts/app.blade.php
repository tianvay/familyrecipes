@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ App\Enums\Theme::current(request())->value }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-screen">
    @php
        $favorites = request()->routeIs('recipes.index') && request()->boolean('favoriten');
        // [Bezeichnung, Kurzname für die Tab-Leiste, URL, aktiv, sichtbar, Icon-Pfad (24er-Raster)]
        $sections = [
            ['Heute', 'Heute', route('home'), request()->routeIs('home'), true,
                'M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z'],
            ['Rezepte', 'Rezepte', route('recipes.index'), request()->routeIs('recipes.*') && ! $favorites, true,
                'M5 4h11a3 3 0 0 1 3 3v14H8a3 3 0 0 1-3-3zM5 18a3 3 0 0 1 3-3h11M9 8h6'],
            ['Favoriten', 'Favoriten', route('recipes.index', ['favoriten' => 1]), $favorites, true, null],
            ['Essensplan', 'Plan', route('meal-plan.show'), request()->routeIs('meal-plan.*'), true,
                'M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zM4 10h16M8 2v4M16 2v4'],
            ['Wünsche', 'Wünsche', route('wishes.index'), request()->routeIs('wishes.*'), true,
                'm12 3 2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z'],
            ['Einkaufsliste', 'Einkauf', route('shopping-list.show'), request()->routeIs('shopping-list.*'), auth()->user()->can('view-shopping-list'),
                'M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L20 8H6.2M10 20.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zm8 0a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0z'],
            ['Familie', 'Familie', route('family.favorites'), request()->routeIs('family.*'), auth()->user()->can('view-family-favorites'), null],
        ];
        $sections = array_filter($sections, fn (array $section) => $section[4]);
        $menuLink = 'flex min-h-11 items-center px-4 hover:bg-paper-deep/70';
    @endphp

    <header class="sticky top-0 z-20 border-b border-line bg-paper/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center gap-4 px-4 py-2.5 sm:gap-6 sm:px-6 lg:py-3.5">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="Startseite">
                <span class="grid size-9 place-items-center rounded-xl bg-accent text-lg" aria-hidden="true">🍳</span>
                <span class="font-display text-xl font-bold">Rezeptbuch</span>
            </a>

            <nav class="hidden items-center gap-0.5 text-sm font-semibold whitespace-nowrap text-ink-soft lg:flex">
                @foreach ($sections as [$label, $short, $url, $active])
                    <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                       @class(['rounded-full px-3 py-1.5 transition-colors hover:text-ink', 'bg-surface text-ink shadow-[inset_0_0_0_1px_var(--color-line)]' => $active])>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="ml-auto flex items-center gap-3 sm:gap-4">
                @can('create', App\Models\Recipe::class)
                    <a href="{{ route('recipes.create') }}" class="btn btn-primary min-h-10 px-4 whitespace-nowrap">
                        <span aria-hidden="true">＋</span> <span class="hidden sm:inline">Neues Rezept</span><span class="sm:hidden">Neu</span>
                    </a>
                @endcan

                {{-- Benutzermenü --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button" @click="open = ! open" :aria-expanded="open"
                            class="grid size-10 place-items-center rounded-full border border-line bg-surface font-display text-sm font-bold text-ink hover:border-ink-soft/60"
                            aria-label="Menü für {{ auth()->user()->name }}">
                        {{ auth()->user()->initials() }}
                    </button>

                    <div x-cloak x-show="open" x-transition.origin.top.right
                         class="absolute right-0 mt-2 w-64 overflow-hidden rounded-2xl border border-line bg-surface py-1.5 text-sm shadow-pop">
                        <div class="border-b border-line px-4 pt-2 pb-3">
                            <p class="font-semibold">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-ink-soft">{{ '@'.auth()->user()->username }}, {{ auth()->user()->role->label() }}</p>
                        </div>

                        {{-- Was unten in der Tab-Leiste keinen Platz hat --}}
                        <div class="border-b border-line py-1 lg:hidden">
                            <a href="{{ route('recipes.index', ['favoriten' => 1]) }}" class="{{ $menuLink }}">Meine Favoriten</a>
                            @can('view-family-favorites')
                                <a href="{{ route('family.favorites') }}" class="{{ $menuLink }}">Familie</a>
                            @endcan
                        </div>

                        <div class="py-1">
                            <a href="{{ route('account.edit') }}" class="{{ $menuLink }}">Mein Konto</a>
                            @can('viewAny', App\Models\User::class)
                                <a href="{{ route('users.index') }}" class="{{ $menuLink }}">Benutzer verwalten</a>
                            @endcan
                            @can('view-revision-log')
                                <a href="{{ route('revisions.index') }}" class="{{ $menuLink }}">Änderungsprotokoll</a>
                            @endcan
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="border-t border-line pt-1">
                            @csrf
                            <button type="submit" class="{{ $menuLink }} w-full text-left font-semibold text-accent-dark">Abmelden</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <x-flash />

    <main class="mx-auto max-w-6xl px-4 pt-6 pb-10 sm:px-6 sm:pt-10 lg:pb-14">
        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-6xl px-4 pb-[calc(6rem+env(safe-area-inset-bottom))] text-center text-xs text-ink-soft sm:px-6 lg:pb-10">
        Mit Liebe gekocht, {{ now()->year }}
    </footer>

    {{-- Tab-Leiste für Handy und Tablet: die wichtigsten Bereiche immer mit dem Daumen erreichbar --}}
    <nav class="fixed inset-x-0 bottom-0 z-20 border-t border-line bg-surface/92 backdrop-blur-md pb-safe lg:hidden" aria-label="Hauptnavigation">
        <div class="mx-auto flex max-w-lg gap-1 px-2 py-1.5">
            @foreach ($sections as [$label, $short, $url, $active, $visible, $icon])
                @if ($icon)
                    <a href="{{ $url }}" class="tabbar-link" @if ($active) aria-current="page" @endif>
                        <span class="tabbar-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="size-[1.375rem]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $icon }}" />
                            </svg>
                        </span>
                        {{ $short }}
                    </a>
                @endif
            @endforeach
        </div>
    </nav>
</body>
</html>
