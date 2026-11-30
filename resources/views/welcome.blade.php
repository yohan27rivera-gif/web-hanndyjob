<x-layouts.auth :title="'Bienvenido'">
    {{-- Página de inicio basada en el mockup inicio.html --}}
    <div class="flex flex-col items-center gap-2 text-center">
        <span class="text-5xl" aria-hidden="true">👷</span>
        <h1 class="text-2xl font-semibold text-zinc-900 dark:text-white">¿Qué quieres hacer?</h1>
        <p class="text-sm text-zinc-600 dark:text-zinc-400">Toca una opción para empezar.</p>
    </div>

    @auth
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2 rounded-xl bg-accent px-4 py-4 font-semibold text-accent-foreground transition hover:opacity-90" wire:navigate>
            <flux:icon.home class="size-5" />
            Ir a mi panel
        </a>
    @else
        <div class="grid gap-3">
            <a href="{{ route('register') }}" class="group flex items-center gap-4 rounded-xl border-2 border-hanndy-azul/30 bg-white px-4 py-4 text-start transition hover:border-hanndy-azul dark:bg-zinc-800" wire:navigate>
                <span class="text-3xl" aria-hidden="true">🛠️</span>
                <span>
                    <span class="block font-semibold text-zinc-900 dark:text-white">Soy trabajador</span>
                    <span class="block text-sm text-zinc-600 dark:text-zinc-400">Quiero conseguir trabajo</span>
                </span>
            </a>

            <a href="{{ route('register') }}" class="group flex items-center gap-4 rounded-xl border-2 border-hanndy-verde/30 bg-white px-4 py-4 text-start transition hover:border-hanndy-verde dark:bg-zinc-800" wire:navigate>
                <span class="text-3xl" aria-hidden="true">🏗️</span>
                <span>
                    <span class="block font-semibold text-zinc-900 dark:text-white">Busco trabajador</span>
                    <span class="block text-sm text-zinc-600 dark:text-zinc-400">Soy empleador o contratista</span>
                </span>
            </a>

            <a href="{{ route('login') }}" class="group flex items-center gap-4 rounded-xl border-2 border-hanndy-coral/30 bg-white px-4 py-4 text-start transition hover:border-hanndy-coral dark:bg-zinc-800" wire:navigate>
                <span class="text-3xl" aria-hidden="true">🔐</span>
                <span class="block font-semibold text-zinc-900 dark:text-white">Ya tengo cuenta</span>
            </a>
        </div>
    @endauth
</x-layouts.auth>
