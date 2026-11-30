@props(['recipe', 'favorite' => false])

<article class="group relative flex flex-col overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface transition-colors hover:border-ink-soft/50 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-accent"
         style="--recipe: {{ $recipe->accent_color }}">
    <div class="recipe-tint relative aspect-[4/3] overflow-hidden">
        @if ($recipe->image_url)
            <img src="{{ $recipe->image_url }}" alt="" class="size-full object-cover" loading="lazy">
        @else
            <span class="absolute inset-0 grid place-items-center text-7xl" aria-hidden="true">
                {{ $recipe->emoji ?: '🍽️' }}
            </span>
        @endif

        @if ($favorite)
            <span class="absolute top-3 right-3 grid size-8 place-items-center rounded-full bg-surface/90 text-accent shadow-sm" title="Favorit">♥</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-2 p-4 sm:p-5">
        <h2 class="font-display text-xl leading-tight font-bold">
            <a href="{{ route('recipes.show', $recipe) }}" class="after:absolute after:inset-0 focus-visible:outline-none">
                {{ $recipe->title }}
            </a>
        </h2>

        @if ($recipe->summary || $recipe->description)
            <p class="line-clamp-2 text-sm text-ink-soft">{{ $recipe->summary ?: $recipe->description }}</p>
        @endif

        <div class="mt-auto flex flex-wrap items-center gap-x-4 gap-y-1 pt-2 text-xs font-medium text-ink-soft">
            @if ($recipe->total_minutes)
                <span>⏱ {{ $recipe->total_minutes }} Min.</span>
            @endif
            @if ($recipe->servings)
                <span>🍽 {{ $recipe->servings }} {{ $recipe->servings === 1 ? 'Portion' : 'Portionen' }}</span>
            @endif
            @if ($recipe->difficulty)
                <span>{{ $recipe->difficulty->label() }}</span>
            @endif
        </div>
    </div>
</article>
