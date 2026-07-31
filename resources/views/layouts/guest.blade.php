<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Welcome' }} — WeRush</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col" style="background-color: var(--color-obsidian-950);">

    {{-- ================================================================
         Auth Layout (Guest)
    ================================================================ --}}
    <div class="flex min-h-screen">

        {{-- Left Panel — Decorative --}}
        <div class="hidden lg:flex lg:w-1/2 relative flex-col items-center justify-center overflow-hidden"
             style="background: linear-gradient(160deg, var(--color-obsidian-900) 0%, var(--color-obsidian-950) 60%);">

            {{-- Gold geometric decorative lines --}}
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-0 left-1/2 w-px h-full" style="background: var(--color-gold-500);"></div>
                <div class="absolute left-0 top-1/2 w-full h-px" style="background: var(--color-gold-500);"></div>
                <div class="absolute top-0 left-0 w-full h-full border" style="border-color: var(--color-gold-500); margin: 3rem;"></div>
            </div>

            {{-- Gold corner ornaments --}}
            <div class="absolute top-8 left-8 w-12 h-12 opacity-30"
                 style="border-top: 1px solid var(--color-gold-500); border-left: 1px solid var(--color-gold-500);"></div>
            <div class="absolute top-8 right-8 w-12 h-12 opacity-30"
                 style="border-top: 1px solid var(--color-gold-500); border-right: 1px solid var(--color-gold-500);"></div>
            <div class="absolute bottom-8 left-8 w-12 h-12 opacity-30"
                 style="border-bottom: 1px solid var(--color-gold-500); border-left: 1px solid var(--color-gold-500);"></div>
            <div class="absolute bottom-8 right-8 w-12 h-12 opacity-30"
                 style="border-bottom: 1px solid var(--color-gold-500); border-right: 1px solid var(--color-gold-500);"></div>

            {{-- Brand Content --}}
            <div class="relative z-10 text-center px-12">
                <div class="divider-gold mb-8"></div>

                <h1 class="font-display text-5xl font-light tracking-[0.35em] uppercase text-gold-gradient mb-4">
                    WeRush
                </h1>

                <p class="text-[0.6rem] tracking-[0.5em] uppercase font-medium mb-10"
                   style="color: var(--color-gold-600);">
                    Luxury Fragrance House
                </p>

                <div class="divider-gold mb-10"></div>

                <p class="font-display text-lg font-light italic leading-relaxed max-w-xs mx-auto"
                   style="color: var(--color-obsidian-400);">
                    "A fragrance is the invisible luxury that announces your arrival and lingers after you've gone."
                </p>
            </div>
        </div>

        {{-- Right Panel — Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 relative">

            {{-- Mobile Logo --}}
            <div class="absolute top-8 left-0 right-0 flex flex-col items-center lg:hidden">
                <span class="font-display text-2xl font-light tracking-[0.3em] text-gold-gradient uppercase">WeRush</span>
                <span class="text-[0.5rem] tracking-[0.45em] uppercase font-medium mt-0.5" style="color: var(--color-gold-600);">Luxury Fragrance House</span>
            </div>

            {{-- Form Container --}}
            <div class="w-full max-w-md pt-16 lg:pt-0">
                {{ $slot }}
            </div>
        </div>
    </div>

</body>
</html>
