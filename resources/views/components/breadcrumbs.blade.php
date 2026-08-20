@props(['items' => []])

@if(!empty($items))
    <nav aria-label="Breadcrumb" class="text-[0.65rem] tracking-[0.2em] uppercase text-[var(--color-obsidian-400)] my-6">
        <ol class="flex flex-wrap items-center gap-2">
            <li>
                <a href="{{ route('home') }}" class="hover:text-[var(--color-gold-400)] transition-colors">Home</a>
            </li>
            @foreach($items as $label => $url)
                <li class="flex items-center gap-2">
                    <span class="text-zinc-700" aria-hidden="true">/</span>
                    @if($url && ! $loop->last)
                        <a href="{{ $url }}" class="hover:text-[var(--color-gold-400)] transition-colors">{{ $label }}</a>
                    @else
                        <span class="text-[var(--color-gold-500)] font-semibold" aria-current="page">{{ $label }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>

    {{-- SEO Structured Breadcrumb JSON-LD --}}
    @php
        $elements = [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => "Home",
                "item" => route('home')
            ]
        ];
        $pos = 2;
        foreach($items as $label => $url) {
            $elements[] = [
                "@type" => "ListItem",
                "position" => $pos++,
                "name" => $label,
                "item" => $url ? url($url) : url()->current()
            ];
        }
        $breadcrumbSchema = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => $elements
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES) !!}
    </script>
@endif
