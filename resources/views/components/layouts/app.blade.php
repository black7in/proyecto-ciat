<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>

    <!-- Notificación tipo toast (Free) -->
    <div x-data="{
        open: false,
        msg: '',
        variant: 'success',
        hide() { this.open = false },
        show(p) {
            clearTimeout(this._t);
            this.msg = p.text || p;
            this.variant = p.variant || 'success';
            this.open = true;
            this._t = setTimeout(() => this.hide(), 3000);
        }
    }" x-on:notify.window="show($event.detail)" x-show="open"
        x-transition.opacity.duration.200ms class="fixed top-6 right-6 z-50" style="pointer-events:none">

        <div class="flex items-center gap-2 px-4 py-2 rounded-lg shadow-lg border"
            :class="{
                'bg-green-600 text-white border-green-700': variant === 'success',
                'bg-yellow-500 text-black border-yellow-600': variant === 'warning',
                'bg-red-600 text-white border-red-700': variant === 'danger'
            }"
            style="pointer-events:auto">

            <!-- Icono dinámico según variante -->
            <template x-if="variant === 'success'">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.42 0l-3.25-3.25a1 1 0 111.42-1.42l2.54 2.54 6.54-6.54a1 1 0 011.42 0z"
                        clip-rule="evenodd" />
                </svg>
            </template>

            <template x-if="variant === 'warning'">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M8.257 3.099c.765-1.36 2.721-1.36 3.486 0l6.857 12.2c.75 1.333-.213 2.995-1.742 2.995H3.142c-1.53 0-2.492-1.662-1.742-2.995l6.857-12.2zM11 14a1 1 0 11-2 0 1 1 0 012 0zm-1-7a1 1 0 00-1 1v3a1 1 0 102 0V8a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                </svg>
            </template>

            <template x-if="variant === 'danger'">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-5a1 1 0 112 0 1 1 0 01-2 0zm.293-7.707a1 1 0 011.414 0L12 8.586l1.293-1.293a1 1 0 111.414 1.414L13.414 10l1.293 1.293a1 1 0 01-1.414 1.414L12 11.414l-1.293 1.293a1 1 0 01-1.414-1.414L10.586 10 9.293 8.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                </svg>
            </template>

            <!-- Texto del mensaje -->
            <span x-text="msg"></span>
        </div>
    </div>


</x-layouts.app.sidebar>
