<x-layouts.app :title="'Essensplan ' . $week->label()">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="mb-1 text-sm font-bold text-ink-soft">{{ $week->relativeName() ?? 'Essensplan' }}</p>
            <h1 class="font-display text-[2.25rem] leading-[1.1] font-bold sm:text-5xl">Essensplan</h1>
            <p class="mt-2 text-ink-soft">{{ $week->label() }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @include('meal-plan.partials.week-nav')
            @can('plan-meals', $week)
                <a href="{{ route('meal-plan.edit', $week) }}" class="btn btn-primary">Plan festlegen</a>
            @endcan
        </div>
    </div>

    @if (! $week->isOpen() && $week->start->isPast())
        <p class="mb-6 rounded-2xl bg-paper-deep px-5 py-3 text-sm text-ink-soft">
            Diese Woche ist vorbei – der Plan ist nur noch zum Nachlesen da.
        </p>
    @endif

    <div class="grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)]">
        {{-- Die sieben Tage --}}
        <ol class="divide-y divide-line self-start overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface">
            @foreach ($week->days() as $day => $date)
                @php($entry = $entries->get($day))
                @php($isToday = $date->isToday())
                <li class="day-{{ $day }} flex items-center"
                    @if ($entry?->recipe) style="--recipe: {{ $entry->recipe->accent_color }}" @endif>
                    <div @class(['day-tab', 'day-tab-today' => $isToday])>
                        <span aria-hidden="true">{{ mb_substr(App\Support\Week::dayName($day), 0, 2) }}</span>
                        <span class="sr-only">{{ App\Support\Week::dayName($day) }}</span>
                        <small>{{ $date->format('d.m.') }}</small>
                    </div>

                    <div class="flex min-w-0 flex-1 items-center gap-3 px-3.5 py-3 sm:px-5">
                        @if ($entry)
                            <span @class([
                                'grid size-11 shrink-0 place-items-center rounded-xl text-2xl',
                                'recipe-tint' => $entry->recipe,
                                'bg-paper-deep' => ! $entry->recipe,
                            ]) aria-hidden="true">{{ $entry->recipe?->emoji ?: ($entry->recipe ? '🍽️' : '✏️') }}</span>
                            <div class="min-w-0">
                                @if ($isToday)
                                    <p class="text-xs font-bold text-accent-dark">Heute</p>
                                @endif
                                @if ($entry->recipe)
                                    <a href="{{ route('recipes.show', $entry->recipe) }}" class="font-bold leading-snug decoration-accent decoration-2 underline-offset-4 hover:underline">{{ $entry->displayTitle() }}</a>
                                @else
                                    <p class="font-bold leading-snug">{{ $entry->displayTitle() }}</p>
                                @endif
                                @if ($entry->plannedBy)
                                    <p class="text-xs text-ink-soft">geplant von {{ $entry->plannedBy->name }}</p>
                                @endif
                            </div>
                        @else
                            <p class="text-sm text-ink-soft">
                                @if ($isToday)
                                    <span class="font-bold text-accent-dark">Heute</span> –
                                @endif
                                Noch nichts geplant
                            </p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>

        {{-- Wünsche --}}
        <section id="wuensche" class="scroll-mt-24 space-y-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="mb-1 font-display text-2xl font-bold">Wünsche</h2>
                    <p class="text-sm text-ink-soft">Offen oder in KW {{ $week->number() }} eingeplant.</p>
                </div>
                @if ($week->isOpen() && auth()->user()->can('make-wishes'))
                    <a href="{{ route('wishes.index', ['woche' => $week->iso()]) }}" class="btn btn-ghost">＋ Etwas wünschen</a>
                @endif
            </div>
            @include('wishes.partials.groups', ['groups' => $wishGroups, 'empty' => 'Gerade gibt es keine offenen Wünsche.'])
        </section>
    </div>
</x-layouts.app>
