{{-- resources/views/components/theme-toggle.blade.php  →  <x-theme-toggle /> --}}
<button
    type="button"
    x-data="{
        dark: document.documentElement.classList.contains('dark'),
        toggle() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            try { localStorage.setItem('theme', this.dark ? 'dark' : 'light'); } catch (e) {}
        }
    }"
    x-on:click="toggle()"
    x-bind:aria-label="dark ? 'تغییر به حالت روشن' : 'تغییر به حالت تیره'"
    x-bind:title="dark ? 'حالت روشن' : 'حالت تیره'"
    {{ $attributes->merge(['class' => 'glass relative w-11 h-11 rounded-xl flex items-center justify-center
                                       text-muted hover:text-primary hover:border-primary/40
                                       transition-colors']) }}
>
    {{-- Sun (نمایش در حالت تیره) --}}
    <svg x-show="dark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
         viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
    </svg>

    {{-- Moon (نمایش در حالت روشن) --}}
    <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor"
         viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
    </svg>
</button>
