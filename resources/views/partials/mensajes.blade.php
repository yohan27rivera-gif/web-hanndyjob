{{-- Mensajes de éxito o error que dejan los controladores con ->with('status'|'error', ...) --}}
@php
    $textos = [
        'perfil-creado' => '¡Tu perfil quedó creado!',
        'perfil-actualizado' => 'Cambios guardados.',
        'perfil-eliminado' => 'El perfil se eliminó. Puedes crearlo de nuevo cuando quieras.',
    ];
@endphp

@if (session('status') && isset($textos[session('status')]))
    <flux:callout icon="check-circle" variant="success" :heading="$textos[session('status')]" class="mb-6" />
@endif

@if (session('error'))
    <flux:callout icon="exclamation-triangle" variant="danger" :heading="session('error')" class="mb-6" />
@endif
