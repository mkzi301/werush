<?php

declare(strict_types=1);

?>
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between items-center bg-[var(--color-obsidian-800)] border border-[rgba(212,160,23,0.15)] px-6 py-4 rounded-[2px]">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="text-[0.65rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-500)] font-semibold cursor-not-allowed select-none">
                ← Previous
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="text-[0.65rem] tracking-[0.2em] uppercase text-[var(--color-gold-500)] hover:text-[var(--color-gold-300)] font-semibold transition-colors duration-300">
                ← Previous
            </a>
        @endif

        <span class="text-xs text-[var(--color-obsidian-400)] tracking-widest font-light">
            Page {{ $paginator->currentPage() }}
        </span>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="text-[0.65rem] tracking-[0.2em] uppercase text-[var(--color-gold-500)] hover:text-[var(--color-gold-300)] font-semibold transition-colors duration-300">
                Next →
            </a>
        @else
            <span class="text-[0.65rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-500)] font-semibold cursor-not-allowed select-none">
                Next →
            </span>
        @endif
    </nav>
@endif
