<x-layouts.app title="Änderungsprotokoll">
    <div class="mx-auto max-w-3xl">
        <p class="mb-2 text-sm font-semibold text-accent">Familie</p>
        <h1 class="font-display text-[2.25rem] leading-[1.1] font-bold">Änderungsprotokoll</h1>
        <p class="mt-3 mb-8 text-ink-soft">Wer hat wann welches Rezept angelegt, geändert oder gelöscht.</p>

        @if ($revisions->isEmpty())
            <p class="rounded-[var(--radius-card)] border border-dashed border-line px-6 py-10 text-center text-ink-soft">
                Bisher wurden keine Änderungen protokolliert.
            </p>
        @else
            <ol class="divide-y divide-line overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface">
                @foreach ($revisions as $revision)
                    @include('revisions.partials.entry', ['revision' => $revision, 'showRecipe' => true])
                @endforeach
            </ol>

            <div class="mt-8">{{ $revisions->links() }}</div>
        @endif
    </div>
</x-layouts.app>
