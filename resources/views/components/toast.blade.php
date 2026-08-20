<div x-data="{
        toasts: [],
        add(e) {
            let id = Date.now();
            this.toasts.push({
                id: id,
                message: e.detail.message,
                type: e.detail.type || 'success'
            });
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 4000);
        }
     }"
     x-on:toast.window="add($event)"
     x-on:show-toast.window="add($event)"
     x-on:session-toast.window="add($event)"
     x-init="
        @if(session('success'))
            $nextTick(() => { $dispatch('toast', { message: '{{ session('success') }}', type: 'success' }) });
        @endif
        @if(session('error'))
            $nextTick(() => { $dispatch('toast', { message: '{{ session('error') }}', type: 'error' }) });
        @endif
        @if(session('warning'))
            $nextTick(() => { $dispatch('toast', { message: '{{ session('warning') }}', type: 'warning' }) });
        @endif
     "
     class="fixed bottom-6 right-6 z-[100] flex flex-col gap-3 w-full max-w-sm pointer-events-none"
     role="status"
     aria-live="polite">
    
    <template x-for="toast in toasts" :key="toast.id">
        <div x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-2 opacity-0 scale-95"
             x-transition:enter-end="translate-y-0 opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="pointer-events-auto flex items-center justify-between p-4 bg-[var(--color-obsidian-950)] border text-xs font-light tracking-wide shadow-2xl transition-all"
             :class="{
                'border-[rgba(212,160,23,0.3)] text-white': toast.type === 'success',
                'border-red-900/40 text-red-400': toast.type === 'error',
                'border-yellow-900/40 text-yellow-400': toast.type === 'warning',
                'border-zinc-800 text-zinc-400': toast.type === 'info'
             }">
            <div class="flex items-center gap-3">
                <span class="w-1.5 h-1.5 rounded-full"
                      :class="{
                        'bg-[var(--color-gold-500)]': toast.type === 'success',
                        'bg-red-500': toast.type === 'error',
                        'bg-yellow-500': toast.type === 'warning',
                        'bg-zinc-500': toast.type === 'info'
                      }"></span>
                <span x-text="toast.message"></span>
            </div>
            <button x-on:click="toasts = toasts.filter(t => t.id !== toast.id)" 
                    class="ml-4 text-zinc-600 hover:text-white transition-colors"
                    aria-label="Close notification">
                &times;
            </button>
        </div>
    </template>
</div>
