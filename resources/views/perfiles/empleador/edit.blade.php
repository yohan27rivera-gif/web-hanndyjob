<x-layouts.app :title="'Editar empresa'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <flux:heading size="xl" level="1">Editar el perfil de mi empresa</flux:heading>
        <flux:subheading size="lg" class="mb-6">Estos datos los ven los trabajadores en tus ofertas.</flux:subheading>
        <flux:separator variant="subtle" />

        {{-- PUT /perfil/empleador → PerfilEmpleadorController@update --}}
        <form method="POST" action="{{ route('perfil.empleador.update') }}" enctype="multipart/form-data" class="my-6 space-y-6">
            @csrf
            @method('PUT')

            @include('perfiles.empleador._form')

            <div class="flex items-center gap-3">
                <flux:button variant="primary" type="submit">Guardar cambios</flux:button>
                <flux:button :href="route('perfil.empleador.show')" variant="ghost">Cancelar</flux:button>
            </div>
        </form>
    </section>
</x-layouts.app>
