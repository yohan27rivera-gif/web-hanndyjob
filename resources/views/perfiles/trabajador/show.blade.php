@php
    use App\Models\PerfilTrabajador;
@endphp

<x-layouts.app :title="'Mi perfil'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <div class="flex flex-wrap items-center gap-4">
            @if ($perfil->fotoUrl())
                <img src="{{ $perfil->fotoUrl() }}" alt="Foto de {{ $perfil->nombre }}" class="size-20 rounded-full object-cover" />
            @else
                <span class="flex size-20 items-center justify-center rounded-full bg-zinc-200 text-2xl font-semibold text-zinc-700 dark:bg-zinc-700 dark:text-white">
                    {{ mb_substr($perfil->nombre, 0, 1) }}{{ mb_substr($perfil->apellido, 0, 1) }}
                </span>
            @endif
            <div class="min-w-0 flex-1">
                <flux:heading size="xl" level="1">{{ $perfil->nombre }} {{ $perfil->apellido }}</flux:heading>
                <flux:subheading size="lg">{{ $perfil->profesion }}</flux:subheading>
            </div>
            <flux:button icon="pencil-square" :href="route('perfil.trabajador.edit')">Editar</flux:button>
        </div>

        <flux:separator variant="subtle" class="my-6" />

        <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Documento</dt>
                <dd class="font-medium">{{ PerfilTrabajador::TIPOS_DOCUMENTO[$perfil->tipo_documento] ?? $perfil->tipo_documento }} {{ $perfil->numero_documento }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Disponibilidad</dt>
                <dd class="font-medium">{{ PerfilTrabajador::DISPONIBILIDAD[$perfil->disponibilidad] ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Correo</dt>
                <dd class="font-medium break-all">{{ $perfil->correo }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Teléfono</dt>
                <dd class="font-medium">{{ $perfil->telefono }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Barrio o dirección</dt>
                <dd class="font-medium">{{ $perfil->direccion ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Experiencia</dt>
                <dd class="whitespace-pre-line">{{ $perfil->experiencia ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Sobre mí</dt>
                <dd class="whitespace-pre-line">{{ $perfil->descripcion ?: '—' }}</dd>
            </div>
        </dl>

        <flux:separator variant="subtle" class="my-8" />

        {{-- DELETE /perfil/trabajador → PerfilTrabajadorController@destroy --}}
        <form method="POST" action="{{ route('perfil.trabajador.destroy') }}" onsubmit="return confirm('¿Seguro que quieres eliminar tu perfil? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger" size="sm" icon="trash">Eliminar perfil</flux:button>
        </form>
    </section>
</x-layouts.app>
