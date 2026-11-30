@php
    use App\Models\OfertaEmpleo;
@endphp

<x-layouts.app :title="$oferta->titulo">
    <section class="mx-auto w-full max-w-3xl">
        @include('partials.mensajes')

        <a href="{{ route('ofertas.index') }}" class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-zinc-800 dark:hover:text-white">
            <flux:icon.arrow-left class="size-4" /> Mis ofertas
        </a>

        <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-3">
                    <flux:heading size="xl" level="1">{{ $oferta->titulo }}</flux:heading>
                    <x-estado-oferta :estado="$oferta->estado" />
                </div>
                <flux:subheading size="lg">Publicada el {{ $oferta->fecha_publicacion?->format('d/m/Y') }}</flux:subheading>
            </div>

            <div class="flex flex-wrap gap-2">
                <flux:button icon="pencil-square" :href="route('ofertas.edit', $oferta)">Editar</flux:button>

                {{-- PATCH /ofertas/{oferta}/estado → cerrar o reabrir --}}
                <form method="POST" action="{{ route('ofertas.estado', $oferta) }}">
                    @csrf
                    @method('PATCH')
                    <flux:button type="submit" :icon="$oferta->estaActiva() ? 'lock-closed' : 'lock-open'">
                        {{ $oferta->estaActiva() ? 'Cerrar oferta' : 'Reabrir oferta' }}
                    </flux:button>
                </form>
            </div>
        </div>

        <dl class="mt-6 grid gap-4 rounded-xl border-t-4 border-hanndy-coral bg-zinc-50 p-5 sm:grid-cols-2 dark:bg-zinc-800/60">
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Ubicación</dt>
                <dd class="font-medium">{{ $oferta->ubicacion }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Salario o pago</dt>
                <dd class="font-medium">{{ $oferta->salario ?: 'A convenir' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Tipo de contrato</dt>
                <dd class="font-medium">{{ OfertaEmpleo::TIPOS_CONTRATO[$oferta->tipo_contrato] ?? $oferta->tipo_contrato }}</dd>
            </div>
            <div>
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Jornada</dt>
                <dd class="font-medium">{{ OfertaEmpleo::JORNADAS[$oferta->jornada] ?? $oferta->jornada }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Descripción</dt>
                <dd class="whitespace-pre-line">{{ $oferta->descripcion }}</dd>
            </div>
        </dl>

        <flux:heading size="lg" class="mt-8">Postulantes ({{ $oferta->postulacions->count() }})</flux:heading>

        @if ($oferta->postulacions->isEmpty())
            <flux:text class="mt-2">Todavía nadie se ha postulado a esta oferta.</flux:text>
        @else
            <ul class="mt-3 divide-y divide-zinc-200 rounded-xl border border-zinc-200 dark:divide-zinc-700 dark:border-zinc-700">
                @foreach ($oferta->postulacions as $postulacion)
                    <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                        <div>
                            <span class="font-semibold">{{ $postulacion->perfil_trabajador?->nombre }} {{ $postulacion->perfil_trabajador?->apellido }}</span>
                            <span class="text-sm text-zinc-500 dark:text-zinc-400">· {{ $postulacion->perfil_trabajador?->profesion }}</span>
                        </div>
                        <span class="text-sm capitalize text-zinc-600 dark:text-zinc-300">{{ $postulacion->estado }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        <flux:separator variant="subtle" class="my-8" />

        {{-- DELETE /ofertas/{oferta} → OfertaEmpleoController@destroy --}}
        <form method="POST" action="{{ route('ofertas.destroy', $oferta) }}" onsubmit="return confirm('¿Seguro que quieres eliminar esta oferta? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger" size="sm" icon="trash">Eliminar oferta</flux:button>
        </form>
    </section>
</x-layouts.app>
