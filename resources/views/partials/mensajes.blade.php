{{-- Mensajes de éxito o error que dejan los controladores con ->with('status'|'error', ...) --}}
@php
    $textos = [
        'perfil-creado' => '¡Tu perfil quedó creado!',
        'perfil-actualizado' => 'Cambios guardados.',
        'perfil-eliminado' => 'El perfil se eliminó. Puedes crearlo de nuevo cuando quieras.',
        'oferta-creada' => '¡Oferta publicada! Ya la pueden ver los trabajadores.',
        'oferta-actualizada' => 'Cambios guardados.',
        'oferta-cerrada' => 'La oferta se cerró y ya no recibirá postulaciones.',
        'oferta-reabierta' => 'La oferta está activa otra vez.',
        'oferta-eliminada' => 'La oferta se eliminó.',
    ];
@endphp

@if (session('status') && isset($textos[session('status')]))
    <flux:callout icon="check-circle" variant="success" :heading="$textos[session('status')]" class="mb-6" />
@endif

@if (session('error'))
    <flux:callout icon="exclamation-triangle" variant="danger" :heading="session('error')" class="mb-6" />
@endif
