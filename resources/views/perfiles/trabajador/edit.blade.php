<x-layouts.app :title="'Editar perfil'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <flux:heading size="xl" level="1">Editar mi perfil</flux:heading>
        <flux:subheading size="lg" class="mb-6">Mantén tus datos al día para que los empleadores te encuentren.</flux:subheading>
        <flux:separator variant="subtle" />

        {{-- PUT /perfil/trabajador → PerfilTrabajadorController@update --}}
        <form method="POST" action="{{ route('perfil.trabajador.update') }}" enctype="multipart/form-data" class="my-6 space-y-6">
            @csrf
            @method('PUT')

            @include('perfiles.trabajador._form')

            <div class="flex items-center gap-3">
                <flux:button variant="primary" type="submit">Guardar cambios</flux:button>
                <flux:button :href="route('perfil.trabajador.show')" variant="ghost">Cancelar</flux:button>
            </div>
        </form>
    </section>
</x-layouts.app>
