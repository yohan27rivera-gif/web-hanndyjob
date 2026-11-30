{{--
    Campos de una oferta. Lo usan create.blade.php y edit.blade.php.
    old('campo', $oferta->campo): si la validación falla, se conserva lo escrito.
--}}
@php
    use App\Models\OfertaEmpleo;
@endphp

<flux:input name="titulo" label="Título de la oferta" placeholder="Ej: Se necesita maestro de obra" :value="old('titulo', $oferta->titulo)" maxlength="100" required autofocus />

<flux:textarea name="descripcion" label="Descripción" placeholder="¿Qué trabajo hay que hacer? ¿Qué experiencia se necesita?" maxlength="1000" rows="5" required>{{ old('descripcion', $oferta->descripcion) }}</flux:textarea>

<div class="grid gap-6 sm:grid-cols-2">
    <flux:input name="ubicacion" label="Ubicación" placeholder="Ej: Bogotá, Kennedy" :value="old('ubicacion', $oferta->ubicacion)" maxlength="100" required />
    <flux:input name="salario" label="Salario o pago" placeholder="Ej: $1.800.000 mensual" :value="old('salario', $oferta->salario)" maxlength="50" />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <flux:select name="tipo_contrato" label="Tipo de contrato">
        @foreach (OfertaEmpleo::TIPOS_CONTRATO as $valor => $texto)
            <flux:select.option :value="$valor" :selected="old('tipo_contrato', $oferta->tipo_contrato ?? 'obra_labor') === $valor">{{ $texto }}</flux:select.option>
        @endforeach
    </flux:select>
    <flux:select name="jornada" label="Jornada">
        @foreach (OfertaEmpleo::JORNADAS as $valor => $texto)
            <flux:select.option :value="$valor" :selected="old('jornada', $oferta->jornada ?? 'completa') === $valor">{{ $texto }}</flux:select.option>
        @endforeach
    </flux:select>
</div>

@if ($oferta->exists)
    <flux:select name="estado" label="Estado" description="Una oferta cerrada no recibe más postulaciones.">
        @foreach (OfertaEmpleo::ESTADOS as $valor => $texto)
            <flux:select.option :value="$valor" :selected="old('estado', $oferta->estado) === $valor">{{ $texto }}</flux:select.option>
        @endforeach
    </flux:select>
@endif
