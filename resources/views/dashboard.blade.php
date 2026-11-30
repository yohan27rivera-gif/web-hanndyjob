@php
    $user = auth()->user();
    $esEmpleador = $user->hasRole(\App\Support\Roles::EMPLEADOR);
    $perfil = $esEmpleador ? $user->perfilEmpleador : $user->perfilTrabajador;
@endphp

<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @if (session('status') === 'perfil-creado')
            <flux:callout icon="check-circle" variant="success" heading="¡Tu perfil quedó creado!" />
        @endif

        <div>
            <flux:heading size="xl" level="1">Hola, {{ $esEmpleador ? $perfil->razon_social : $perfil->nombre }}</flux:heading>
            <flux:subheading size="lg">
                {{ $esEmpleador ? 'Panel de empleador: publica ofertas y revisa a tus postulantes.' : 'Panel de trabajador: encuentra ofertas y sigue tus postulaciones.' }}
            </flux:subheading>
        </div>

        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                <flux:text>Tu rol</flux:text>
                <flux:heading size="lg" class="mt-1">{{ $esEmpleador ? 'Empleador' : 'Trabajador' }}</flux:heading>
            </div>

            @if ($esEmpleador)
                <a href="{{ route('ofertas.index', ['estado' => 'activa']) }}" class="rounded-xl border border-neutral-200 p-5 transition hover:border-hanndy-azul dark:border-neutral-700">
                    <flux:text>Ofertas activas</flux:text>
                    <flux:heading size="lg" class="mt-1">{{ $perfil->oferta_empleos()->where('estado', 'activa')->count() }}</flux:heading>
                </a>
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <flux:text>Contrataciones</flux:text>
                    <flux:heading size="lg" class="mt-1">{{ $perfil->contratacions()->count() }}</flux:heading>
                </div>
            @else
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <flux:text>Mis postulaciones</flux:text>
                    <flux:heading size="lg" class="mt-1">{{ $perfil->postulacions()->count() }}</flux:heading>
                </div>
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <flux:text>Ofertas activas</flux:text>
                    <flux:heading size="lg" class="mt-1">{{ \App\Models\OfertaEmpleo::where('estado', 'activa')->count() }}</flux:heading>
                </div>
            @endif
        </div>

        @if ($esEmpleador)
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border-t-4 border-hanndy-coral bg-zinc-50 p-5 dark:bg-zinc-800/60">
                <div>
                    <flux:heading size="lg">¿Necesitas personal?</flux:heading>
                    <flux:text>Publica una oferta y recibe postulaciones de trabajadores.</flux:text>
                </div>
                <div class="flex gap-2">
                    <flux:button variant="primary" icon="plus" :href="route('ofertas.create')">Publicar oferta</flux:button>
                    <flux:button icon="briefcase" :href="route('ofertas.index')">Mis ofertas</flux:button>
                </div>
            </div>
        @endif

        <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
            <flux:heading size="lg">{{ $esEmpleador ? $perfil->razon_social : $perfil->nombre.' '.$perfil->apellido }}</flux:heading>
            <flux:text class="mt-1">
                {{ $esEmpleador ? 'NIT '.$perfil->nit : $perfil->profesion }} · {{ $perfil->correo }} · {{ $perfil->telefono }}
            </flux:text>
            <flux:button
                class="mt-4"
                size="sm"
                icon="pencil-square"
                :href="route($esEmpleador ? 'perfil.empleador.edit' : 'perfil.trabajador.edit')"
                wire:navigate
            >
                Editar mi perfil
            </flux:button>
        </div>
    </div>
</x-layouts.app>
