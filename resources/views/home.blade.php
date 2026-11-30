<x-layouts.app title="Heute">
    @php
        $todayEntry = $upcoming->get($today->toDateString());
        $tomorrow = $today->addDay();
        $tomorrowEntry = $upcoming->get($tomorrow->toDateString());
        $laterDays = collect(range(2, 6))->map(fn (int $offset) => $today->addDays($offset));
        $dayName = fn ($date) => App\Support\Week::dayName($date->dayOfWeekIso);
        $dayShort = fn ($date) => mb_substr($dayName($date), 0, 2);
        $tiles = array_filter([
            ['📖', 'Alle Rezepte', route('recipes.index'), true],
            ['♥', 'Meine Favoriten', route('recipes.index', ['favoriten' => 1]), true],
            ['📅', 'Essensplan', route('meal-plan.show'), true],
            ['🛒', 'Einkaufsliste', route('shopping-list.show'), auth()->user()->can('view-shopping-list')],
        ], fn (array $tile) => $tile[3]);
    @endphp

    <header class="mb-6 sm:mb-8">
        <h1 class="font-display text-[2.25rem] leading-[1.1] font-bold sm:text-5xl">{{ $greeting }}, {{ auth()->user()->name }}!</h1>
        <p class="mt-1.5 text-ink-soft">{{ $dayName($today) }}, {{ $today->format('d.m.') }}</p>
    </header>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)] lg:gap-6">
        {{-- Heute --}}
        <section aria-labelledby="heute" class="day-{{ $today->dayOfWeekIso }}">
            @if ($todayEntry)
                @php($recipe = $todayEntry->recipe)
                <article class="day-stripe overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface"
                         @if ($recipe) style="--recipe: {{ $recipe->accent_color }}" @endif>
                    @if ($recipe?->image_url)
                        <img src="{{ $recipe->image_url }}" alt="" class="aspect-[16/9] w-full object-cover">
                    @endif
                    <div class="flex items-center gap-4 p-5 sm:p-7">
                        @unless ($recipe?->image_url)
                            <span @class(['grid size-20 shrink-0 place-items-center rounded-xl text-5xl', 'recipe-tint' => $recipe, 'bg-paper-deep' => ! $recipe]) aria-hidden="true">{{ $recipe?->emoji ?: ($recipe ? '🍽️' : '✏️') }}</span>
                        @endunless
                        <div class="min-w-0">
                            <h2 id="heute" class="text-sm font-bold text-ink-soft">Heute gibt's</h2>
                            <p class="mt-1 font-display text-3xl leading-[1.1] font-bold sm:text-4xl">{{ $todayEntry->displayTitle() }}</p>
                            @if ($recipe?->total_minutes)
                                <p class="mt-2 text-sm text-ink-soft">⏱ ca. {{ $recipe->total_minutes }} Min.</p>
                            @endif
                        </div>
                    </div>
                    @if ($recipe)
                        <div class="px-5 pb-5 sm:px-7 sm:pb-7">
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-primary w-full sm:w-auto">Zum Rezept</a>
                        </div>
                    @endif
                </article>
            @else
                <article class="day-stripe flex flex-col items-start gap-3 rounded-[var(--radius-card)] border border-line bg-surface p-5 sm:p-7">
                    <h2 id="heute" class="text-sm font-bold text-ink-soft">Heute gibt's</h2>
                    <p class="font-display text-2xl font-bold">Noch nichts geplant</p>
                    @can('plan-meals', App\Support\Week::current())
                        <a href="{{ route('meal-plan.edit', App\Support\Week::current()) }}" class="btn btn-primary">Plan festlegen</a>
                    @else
                        <a href="{{ route('wishes.index') }}" class="btn btn-primary">⭐ Etwas wünschen</a>
                    @endcan
                </article>
            @endif
        </section>

        <div class="flex flex-col gap-5 lg:gap-6">
            {{-- Morgen --}}
            <section class="day-{{ $tomorrow->dayOfWeekIso }} flex items-center overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface" aria-labelledby="morgen">
                <div class="day-tab">
                    <span aria-hidden="true">{{ $dayShort($tomorrow) }}</span>
                    <small>{{ $tomorrow->format('d.m.') }}</small>
                </div>
                <div class="min-w-0 flex-1 px-4 py-3">
                    <h2 id="morgen" class="mb-1.5 text-sm font-bold text-ink-soft">Morgen · {{ $dayName($tomorrow) }}</h2>
                    @include('home.partials.entry', ['entry' => $tomorrowEntry, 'large' => true])
                </div>
            </section>

            {{-- Wunschliste --}}
            <section class="rounded-[var(--radius-card)] border border-line bg-surface p-5" aria-labelledby="wunschliste">
                <h2 id="wunschliste" class="font-display text-xl font-bold">Wunschliste</h2>
                <p class="mt-1 text-sm">
                    {{ $openWishes }} {{ $openWishes === 1 ? 'offener Wunsch' : 'offene Wünsche' }}
                    @if ($ownOpenWishes > 0)
                        <span class="text-ink-soft">(davon {{ $ownOpenWishes }} von dir)</span>
                    @endif
                </p>
                <p class="mt-0.5 mb-4 text-sm text-ink-soft">Nächste Woche: {{ $nextWeekPlanned }} von 7 Tagen geplant</p>
                <div class="flex flex-wrap gap-2">
                    @can('make-wishes')
                        <a href="{{ route('wishes.index') }}" class="btn btn-primary">⭐ Etwas wünschen</a>
                    @else
                        <a href="{{ route('wishes.index') }}" class="btn btn-ghost">Wunschliste ansehen</a>
                    @endcan
                    @can('plan-meals', $nextWeek)
                        <a href="{{ route('meal-plan.edit', $nextWeek) }}" class="btn btn-ghost">Nächste Woche planen</a>
                    @endcan
                </div>
            </section>
        </div>
    </div>

    {{-- Rest der Woche --}}
    <section class="mt-8 sm:mt-10" aria-labelledby="demnaechst">
        <div class="mb-3 flex items-baseline justify-between gap-4">
            <h2 id="demnaechst" class="font-display text-2xl font-bold">Demnächst</h2>
            <a href="{{ route('meal-plan.show') }}" class="text-sm font-bold text-ink-soft underline decoration-line decoration-2 underline-offset-4 hover:text-ink">Ganzer Essensplan</a>
        </div>
        <ol class="divide-y divide-line overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface">
            @foreach ($laterDays as $date)
                <li class="day-{{ $date->dayOfWeekIso }} flex items-center">
                    <div class="day-tab min-h-14!">
                        <span aria-hidden="true">{{ $dayShort($date) }}</span>
                        <span class="sr-only">{{ $dayName($date) }}</span>
                        <small>{{ $date->format('d.m.') }}</small>
                    </div>
                    <div class="min-w-0 flex-1 px-4 py-2.5">
                        @include('home.partials.entry', ['entry' => $upcoming->get($date->toDateString()), 'large' => false])
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- Schnellzugriffe --}}
    <nav class="mt-8 grid grid-cols-2 gap-2.5 sm:mt-10 sm:grid-cols-4" aria-label="Schnellzugriff">
        @foreach ($tiles as [$icon, $label, $url])
            <a href="{{ $url }}" class="flex min-h-14 items-center gap-2.5 rounded-[var(--radius-card)] border border-line bg-surface px-3.5 text-sm font-bold transition-colors hover:bg-paper-deep">
                <span class="text-xl" aria-hidden="true">{{ $icon }}</span>
                {{ $label }}
            </a>
        @endforeach
    </nav>
</x-layouts.app>
