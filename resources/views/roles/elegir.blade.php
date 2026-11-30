<x-layouts.auth :title="'Elegir rol'">
    <div class="flex flex-col gap-6">
        <x-auth-header
            title="¿Cómo quieres usar HanndyJob?"
            description="Elige una opción para crear tu perfil. Podrás completarlo en el siguiente paso."
        />

        @error('rol')
            <flux:callout icon="exclamation-triangle" variant="danger" :heading="$message" />
        @enderror

        {{-- Cada botón envía el formulario con un valor distinto en "rol" --}}
        <form method="POST" action="{{ route('elegir-rol.store') }}" class="grid gap-4">
            @csrf

            <button
                type="submit"
                name="rol"
                value="{{ \App\Support\Roles::TRABAJADOR }}"
                class="group flex items-start gap-4 rounded-xl border border-zinc-200 p-5 text-start transition hover:border-zinc-400 hover:bg-zinc-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-500 dark:border-zinc-700 dark:hover:border-zinc-500 dark:hover:bg-zinc-800"
            >
                <flux:icon.wrench-screwdriver class="mt-0.5 size-7 shrink-0 text-zinc-500 group-hover:text-zinc-800 dark:group-hover:text-white" />
                <span>
                    <span class="block font-semibold text-zinc-800 dark:text-white">Soy trabajador</span>
                    <span class="block text-sm text-zinc-500 dark:text-zinc-400">Busco ofertas de trabajo y quiero postularme.</span>
                </span>
            </button>

            <button
                type="submit"
                name="rol"
                value="{{ \App\Support\Roles::EMPLEADOR }}"
                class="group flex items-start gap-4 rounded-xl border border-zinc-200 p-5 text-start transition hover:border-zinc-400 hover:bg-zinc-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-500 dark:border-zinc-700 dark:hover:border-zinc-500 dark:hover:bg-zinc-800"
            >
                <flux:icon.building-office-2 class="mt-0.5 size-7 shrink-0 text-zinc-500 group-hover:text-zinc-800 dark:group-hover:text-white" />
                <span>
                    <span class="block font-semibold text-zinc-800 dark:text-white">Busco trabajador</span>
                    <span class="block text-sm text-zinc-500 dark:text-zinc-400">Quiero publicar ofertas y contratar personal.</span>
                </span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm text-zinc-500 underline hover:text-zinc-800 dark:hover:text-white">Cerrar sesión</button>
        </form>
    </div>
</x-layouts.auth>
