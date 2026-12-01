<x-layouts.app :title="'Mis ofertas'">
    <section class="mx-auto w-full max-w-5xl">
        @include('partials.mensajes')

        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <flux:heading size="xl" level="1">Mis ofertas</flux:heading>
                <flux:subheading size="lg">Publica trabajos y revisa quién se postula.</flux:subheading>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('ofertas.create')">Publicar oferta</flux:button>
        </div>

        {{-- Filtro por estado: /ofertas?estado=activa --}}
        <nav class="mt-6 flex gap-2 text-sm" aria-label="Filtrar por estado">
            @foreach (['' => 'Todas', 'activa' => 'Activas', 'cerrada' => 'Cerradas'] as $valor => $texto)
                <a
                    href="{{ route('ofertas.index', $valor ? ['estado' => $valor] : []) }}"
                    @class([
                        'rounded-full px-3 py-1 font-medium transition',
                        'bg-accent text-accent-foreground' => (string) $estado === $valor,
                        'bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700' => (string) $estado !== $valor,
                    ])
                >{{ $texto }}</a>
            @endforeach
        </nav>

        @if ($ofertas->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700">
                <flux:icon.briefcase class="mx-auto size-10 text-zinc-400" />
                <flux:heading size="lg" class="mt-3">{{ $estado ? 'No hay ofertas con este estado' : 'Todavía no has publicado ofertas' }}</flux:heading>
                <flux:text class="mt-1">Publica tu primera oferta para empezar a recibir postulaciones.</flux:text>
            </div>
        @else
            {{-- Tabla con DataTables: buscador, paginación y reportes en Excel/PDF (ver partials/datatables.blade.php) --}}
            <div class="tabla-reporte mt-6">
                <table
                    class="data-table w-full text-left text-sm"
                    data-titulo="Ofertas de empleo · {{ auth()->user()->perfilEmpleador?->razon_social }}{{ $estado ? ' ('.(\App\Models\OfertaEmpleo::ESTADOS[$estado] ?? $estado).'s)' : '' }}"
                    data-archivo="ofertas-hanndyjob-{{ now()->format('Y-m-d') }}"
                >
                    <thead>
                        <tr>
                            <th>Oferta</th>
                            <th>Ubicación</th>
                            <th>Jornada</th>
                            <th>Salario</th>
                            <th>Publicada</th>
                            <th>Estado</th>
                            <th>Postulantes</th>
                            <th class="no-export no-sort"><span class="sr-only">Acciones</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ofertas as $oferta)
                            <tr>
                                <td>
                                    <a href="{{ route('ofertas.show', $oferta) }}" class="font-semibold text-zinc-900 hover:text-accent-content dark:text-white">{{ $oferta->titulo }}</a>
                                </td>
                                <td>{{ $oferta->ubicacion }}</td>
                                <td>{{ \App\Models\OfertaEmpleo::JORNADAS[$oferta->jornada] ?? $oferta->jornada }}</td>
                                <td>{{ $oferta->salario ?: 'A convenir' }}</td>
                                <td class="whitespace-nowrap" data-order="{{ $oferta->fecha_publicacion?->format('Y-m-d') }}">{{ $oferta->fecha_publicacion?->format('d/m/Y') }}</td>
                                <td data-order="{{ $oferta->estado }}"><x-estado-oferta :estado="$oferta->estado" /></td>
                                <td class="font-semibold">{{ $oferta->postulacions_count }}</td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        <flux:button size="sm" variant="ghost" icon="eye" :href="route('ofertas.show', $oferta)" aria-label="Ver" />
                                        <flux:button size="sm" variant="ghost" icon="pencil-square" :href="route('ofertas.edit', $oferta)" aria-label="Editar" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-layouts.app>
