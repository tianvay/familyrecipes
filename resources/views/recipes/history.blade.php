<x-layouts.app :title="'Verlauf: ' . $recipe->title">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('recipes.show', $recipe) }}" class="mb-6 inline-flex items-center gap-1 text-sm font-medium text-ink-soft hover:text-ink">
            ← Zurück zum Rezept
        </a>

        <p class="mb-2 text-sm font-semibold text-accent">Verlauf</p>
        <h1 class="mb-8 font-display text-[2.25rem] leading-[1.1] font-bold">{{ $recipe->title }}</h1>

        @if ($revisions->isEmpty())
            <p class="rounded-[var(--radius-card)] border border-dashed border-line px-6 py-10 text-center text-ink-soft">
                Für dieses Rezept wurden noch keine Änderungen protokolliert.
            </p>
        @else
            <ol class="divide-y divide-line overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface">
                @foreach ($revisions as $revision)
                    @include('revisions.partials.entry', ['revision' => $revision])
                @endforeach
            </ol>

            <div class="mt-8">{{ $revisions->links() }}</div>
        @endif
    </div>
</x-layouts.app>
