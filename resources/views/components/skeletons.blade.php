@props(['type' => 'card', 'count' => 1])

@if($type === 'card')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @for($i = 0; $i < $count; $i++)
            <div class="card-luxury animate-pulse flex flex-col h-full overflow-hidden">
                <div class="aspect-[3/4] bg-zinc-900/60 border-b border-zinc-800/40"></div>
                <div class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="h-2 bg-zinc-800/60 rounded w-1/4"></div>
                        <div class="h-4 bg-zinc-800/80 rounded w-3/4"></div>
                        <div class="h-3 bg-zinc-800/40 rounded w-5/6"></div>
                    </div>
                    <div class="pt-4 border-t border-zinc-800/40 flex justify-between items-center">
                        <div class="h-4 bg-zinc-800/80 rounded w-1/3"></div>
                        <div class="h-3 bg-zinc-800/60 rounded w-1/4"></div>
                    </div>
                </div>
            </div>
        @endfor
    </div>
@elseif($type === 'product')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 animate-pulse">
        <div class="lg:col-span-6 aspect-square bg-zinc-900/60 rounded border border-zinc-800/40"></div>
        <div class="lg:col-span-6 space-y-6">
            <div class="h-3 bg-zinc-800/60 rounded w-1/6"></div>
            <div class="h-8 bg-zinc-800/80 rounded w-3/4"></div>
            <div class="h-4 bg-zinc-800/40 rounded w-1/3"></div>
            <div class="divider-gold"></div>
            <div class="space-y-2">
                <div class="h-3.5 bg-zinc-800/55 rounded w-full"></div>
                <div class="h-3.5 bg-zinc-800/55 rounded w-5/6"></div>
                <div class="h-3.5 bg-zinc-800/55 rounded w-4/5"></div>
            </div>
            <div class="h-10 bg-zinc-800/80 rounded w-1/3 mt-8"></div>
        </div>
    </div>
@elseif($type === 'cart')
    <div class="space-y-4 animate-pulse">
        @for($i = 0; $i < $count; $i++)
            <div class="card-luxury p-6 flex items-center justify-between gap-6">
                <div class="w-16 h-20 bg-zinc-900/60 border border-zinc-800/40"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-3 bg-zinc-800/60 rounded w-1/4"></div>
                    <div class="h-4 bg-zinc-800/80 rounded w-1/2"></div>
                </div>
                <div class="h-4 bg-zinc-800/60 rounded w-16"></div>
            </div>
        @endfor
    </div>
@endif
