<?php

use App\Support\Roles;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    /**
     * Si ya eligió rol, no puede volver a elegir: lo enviamos a su perfil o al panel.
     */
    public function mount(): void
    {
        if (Auth::user()->rolHanndy()) {
            $this->redirect($this->destino(), navigate: true);
        }
    }

    /**
     * Guarda el rol elegido (Spatie) y lo lleva a completar su perfil.
     */
    public function elegir(string $rol): void
    {
        abort_unless(in_array($rol, Roles::TODOS, true), 422);

        $user = Auth::user();

        // Solo se asigna una vez; cambiar de rol se hará con un proceso aparte.
        if (! $user->rolHanndy()) {
            $user->assignRole($rol);
        }

        $this->redirect($this->destino(), navigate: true);
    }

    private function destino(): string
    {
        $user = Auth::user()->fresh();

        if ($user->tienePerfil()) {
            return route('dashboard', absolute: false);
        }

        return route($user->rolHanndy() === Roles::TRABAJADOR ? 'perfil.trabajador' : 'perfil.empleador', absolute: false);
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header
        title="¿Cómo quieres usar HanndyJob?"
        description="Elige una opción para crear tu perfil. Podrás completarlo en el siguiente paso."
    />

    <div class="grid gap-4">
        <button
            type="button"
            wire:click="elegir('{{ Roles::TRABAJADOR }}')"
            class="group flex items-start gap-4 rounded-xl border border-zinc-200 p-5 text-start transition hover:border-zinc-400 hover:bg-zinc-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-500 dark:border-zinc-700 dark:hover:border-zinc-500 dark:hover:bg-zinc-800"
        >
            <flux:icon.wrench-screwdriver class="mt-0.5 size-7 shrink-0 text-zinc-500 group-hover:text-zinc-800 dark:group-hover:text-white" />
            <span>
                <span class="block font-semibold text-zinc-800 dark:text-white">Soy trabajador</span>
                <span class="block text-sm text-zinc-500 dark:text-zinc-400">Busco ofertas de trabajo y quiero postularme.</span>
            </span>
        </button>

        <button
            type="button"
            wire:click="elegir('{{ Roles::EMPLEADOR }}')"
            class="group flex items-start gap-4 rounded-xl border border-zinc-200 p-5 text-start transition hover:border-zinc-400 hover:bg-zinc-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-500 dark:border-zinc-700 dark:hover:border-zinc-500 dark:hover:bg-zinc-800"
        >
            <flux:icon.building-office-2 class="mt-0.5 size-7 shrink-0 text-zinc-500 group-hover:text-zinc-800 dark:group-hover:text-white" />
            <span>
                <span class="block font-semibold text-zinc-800 dark:text-white">Busco trabajador</span>
                <span class="block text-sm text-zinc-500 dark:text-zinc-400">Quiero publicar ofertas y contratar personal.</span>
            </span>
        </button>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="text-center">
        @csrf
        <button type="submit" class="text-sm text-zinc-500 underline hover:text-zinc-800 dark:hover:text-white">Cerrar sesión</button>
    </form>
</div>
