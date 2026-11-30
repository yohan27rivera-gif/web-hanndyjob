<x-layouts.app :title="'Editar oferta'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <flux:heading size="xl" level="1">Editar oferta</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ $oferta->titulo }}</flux:subheading>
        <flux:separator variant="subtle" />

        {{-- PUT /ofertas/{oferta} → OfertaEmpleoController@update --}}
        <form method="POST" action="{{ route('ofertas.update', $oferta) }}" class="my-6 space-y-6">
            @csrf
            @method('PUT')

            @include('ofertas._form')

            <div class="flex items-center gap-3">
                <flux:button variant="primary" type="submit">Guardar cambios</flux:button>
                <flux:button :href="route('ofertas.show', $oferta)" variant="ghost">Cancelar</flux:button>
            </div>
        </form>
    </section>
</x-layouts.app>
