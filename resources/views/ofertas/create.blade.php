<x-layouts.app :title="'Publicar oferta'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <flux:heading size="xl" level="1">Publicar una oferta</flux:heading>
        <flux:subheading size="lg" class="mb-6">Describe el trabajo para que los trabajadores se postulen.</flux:subheading>
        <flux:separator variant="subtle" />

        {{-- POST /ofertas → OfertaEmpleoController@store --}}
        <form method="POST" action="{{ route('ofertas.store') }}" class="my-6 space-y-6">
            @csrf

            @include('ofertas._form')

            <div class="flex items-center gap-3">
                <flux:button variant="primary" type="submit">Publicar oferta</flux:button>
                <flux:button :href="route('ofertas.index')" variant="ghost">Cancelar</flux:button>
            </div>
        </form>
    </section>
</x-layouts.app>
