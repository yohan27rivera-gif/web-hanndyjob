<x-layouts.app :title="'Mi empresa'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <div class="flex flex-wrap items-center gap-4">
            @if ($perfil->logoUrl())
                <img src="{{ $perfil->logoUrl() }}" alt="Logo de {{ $perfil->razon_social }}" class="size-20 rounded-lg object-contain" />
            @else
                <span class="flex size-20 items-center justify-center rounded-lg bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-white">
                    <flux:icon.building-office-2 class="size-9" />
                </span>
            @endif
            <div class="min-w-0 flex-1">
                <flux:heading size="xl" level="1">{{ $perfil->razon_social }}</flux:heading>
                <flux:subheading size="lg">NIT {{ $perfil->nit }}</flux:subheading>
            </div>
            <flux:button icon="pencil-square" :href="route('perfil.empleador.edit')">Editar</flux:button>
        </div>

        <flux:separator variant="subtle" class="my-6" />

        <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Correo</dt>
                <dd class="font-medium break-all">{{ $perfil->correo }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Teléfono</dt>
                <dd class="font-medium">{{ $perfil->telefono }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Dirección</dt>
                <dd class="font-medium">{{ $perfil->direccion ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Ciudad</dt>
                <dd class="font-medium">{{ $perfil->ciudad ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Descripción</dt>
                <dd class="whitespace-pre-line">{{ $perfil->descripcion_empresa ?: '—' }}</dd>
            </div>
        </dl>

        <flux:separator variant="subtle" class="my-8" />

        {{-- DELETE /perfil/empleador → PerfilEmpleadorController@destroy --}}
        <form method="POST" action="{{ route('perfil.empleador.destroy') }}" onsubmit="return confirm('¿Seguro que quieres eliminar el perfil de tu empresa? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger" size="sm" icon="trash">Eliminar perfil</flux:button>
        </form>
    </section>
</x-layouts.app>
