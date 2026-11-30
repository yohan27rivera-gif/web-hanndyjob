<x-layouts.app :title="'Crear perfil de empresa'">
    <section class="mx-auto w-full max-w-2xl">
        @include('partials.mensajes')

        <flux:heading size="xl" level="1">Completa el perfil de tu empresa</flux:heading>
        <flux:subheading size="lg" class="mb-6">Con estos datos podrás publicar ofertas de empleo.</flux:subheading>
        <flux:separator variant="subtle" />

        {{-- POST /perfil/empleador → PerfilEmpleadorController@store --}}
        <form method="POST" action="{{ route('perfil.empleador.store') }}" enctype="multipart/form-data" class="my-6 space-y-6">
            @csrf

            @include('perfiles.empleador._form')

            <flux:button variant="primary" type="submit">Crear perfil</flux:button>
        </form>
    </section>
</x-layouts.app>
