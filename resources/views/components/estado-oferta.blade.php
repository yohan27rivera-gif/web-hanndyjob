@props(['estado'])

{{-- Etiqueta del estado de una oferta: verde HanndyJob si está activa, gris si está cerrada. --}}
@if ($estado === 'activa')
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full bg-hanndy-verde/15 px-2.5 py-0.5 text-xs font-semibold text-green-700 dark:text-green-400']) }}>
        <span class="size-1.5 rounded-full bg-hanndy-verde"></span> Activa
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full bg-zinc-200 px-2.5 py-0.5 text-xs font-semibold text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300']) }}>
        <span class="size-1.5 rounded-full bg-zinc-400"></span> Cerrada
    </span>
@endif
