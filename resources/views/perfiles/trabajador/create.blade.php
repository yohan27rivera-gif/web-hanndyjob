<x-layouts.app :title="'Crear perfil'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <flux:heading size="xl" level="1">Completa tu perfil de trabajador</flux:heading>
        <flux:subheading size="lg" class="mb-6">Con estos datos los empleadores podrán conocerte y contratarte.</flux:subheading>
        <flux:separator variant="subtle" />

        {{-- POST /perfil/trabajador → PerfilTrabajadorController@store --}}
        <form method="POST" action="{{ route('perfil.trabajador.store') }}" enctype="multipart/form-data" class="my-6 space-y-6">
            @csrf

            @include('perfiles.trabajador._form')

            <flux:button variant="primary" type="submit">Crear perfil</flux:button>
        </form>
    </section>
</x-layouts.app>
