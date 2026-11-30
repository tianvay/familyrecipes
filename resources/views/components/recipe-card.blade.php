@props(['recipe', 'favorite' => false])

{{-- Auf dem Handy eine kompakte Zeile (Foto links), ab Tablet eine Kachel mit großem Foto --}}
<article class="group relative flex gap-3.5 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-accent sm:flex-col sm:gap-3"
         style="--recipe: {{ $recipe->accent_color }}">
    <div class="recipe-tint relative size-24 shrink-0 overflow-hidden rounded-xl sm:aspect-[4/3] sm:size-auto sm:w-full">
        @if ($recipe->image_url)
            <img src="{{ $recipe->image_url }}" alt="" class="size-full object-cover" loading="lazy">
        @else
            <span class="absolute inset-0 grid place-items-center text-5xl sm:text-7xl" aria-hidden="true">
                {{ $recipe->emoji ?: '🍽️' }}
            </span>
        @endif

        @if ($favorite)
            <span class="absolute top-1.5 right-1.5 grid size-7 place-items-center rounded-full bg-surface text-sm text-accent sm:top-2.5 sm:right-2.5 sm:size-8" title="Favorit">♥</span>
        @endif
    </div>

    <div class="flex min-w-0 flex-1 flex-col gap-1">
        <h2 class="font-display text-lg leading-[1.2] font-bold sm:text-xl">
            <a href="{{ route('recipes.show', $recipe) }}" class="decoration-accent decoration-2 underline-offset-4 group-hover:underline after:absolute after:inset-0 focus-visible:outline-none">
                {{ $recipe->title }}
            </a>
        </h2>

        @if ($recipe->summary || $recipe->description)
            <p class="line-clamp-2 text-sm text-ink-soft">{{ $recipe->summary ?: $recipe->description }}</p>
        @endif

        <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-0.5 pt-1 text-xs font-medium text-ink-soft">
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
