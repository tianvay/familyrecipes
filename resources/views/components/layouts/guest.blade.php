@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ App\Enums\Theme::current(request())->value }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="grid min-h-screen place-items-center px-4 py-12">
    <main class="w-full max-w-sm">
        <div class="mb-8 flex flex-col items-center gap-3 text-center">
            <span class="text-5xl leading-none" aria-hidden="true">🍳</span>
            <p class="font-display text-3xl font-extrabold">Rezeptbuch</p>
        </div>

        {{ $slot }}
    </main>
</body>
</html>
