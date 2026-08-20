@props([
    'title',
    'description' => null,
    'actionUrl' => null,
    'actionLabel' => null
])

<div class="card-luxury p-12 text-center max-w-md mx-auto my-8 space-y-6 animate-fade-in-up">
    <div class="w-16 h-16 mx-auto rounded-full bg-[rgba(212,160,23,0.04)] border border-[rgba(212,160,23,0.12)] flex items-center justify-center">
        <svg class="w-8 h-8 text-[var(--color-gold-600)] opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
        </svg>
    </div>

    <div class="space-y-2">
        <h3 class="font-display text-lg tracking-wider text-white uppercase">{{ $title }}</h3>
        @if($description)
            <p class="text-xs text-[var(--color-obsidian-400)] font-light leading-relaxed">{{ $description }}</p>
        @endif
    </div>

    @if($actionUrl && $actionLabel)
        <div class="pt-2">
            <a href="{{ $actionUrl }}" class="btn-gold px-6 py-2.5 text-[0.65rem] tracking-wider uppercase font-semibold">
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>
