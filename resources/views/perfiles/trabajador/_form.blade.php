{{--
    Campos del perfil de trabajador. Lo usan create.blade.php y edit.blade.php.
    old('campo', $perfil->campo): si la validación falla, se conserva lo que escribió el usuario.
--}}
@php
    use App\Models\PerfilTrabajador;
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <flux:input name="nombre" label="Nombre" :value="old('nombre', $perfil->nombre)" maxlength="50" required autofocus />
    <flux:input name="apellido" label="Apellido" :value="old('apellido', $perfil->apellido)" maxlength="50" required />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <flux:select name="tipo_documento" label="Tipo de documento">
        @foreach (PerfilTrabajador::TIPOS_DOCUMENTO as $valor => $texto)
            <flux:select.option :value="$valor" :selected="old('tipo_documento', $perfil->tipo_documento ?? 'CC') === $valor">{{ $texto }}</flux:select.option>
        @endforeach
    </flux:select>
    <flux:input name="numero_documento" label="Número de documento" :value="old('numero_documento', $perfil->numero_documento)" maxlength="15" required />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <flux:input name="correo" type="email" label="Correo de contacto" :value="old('correo', $perfil->correo)" maxlength="100" required />
    <flux:input name="telefono" type="tel" label="Teléfono" :value="old('telefono', $perfil->telefono)" maxlength="15" required />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <flux:input name="profesion" label="Profesión u oficio" placeholder="Ej: Electricista" :value="old('profesion', $perfil->profesion)" maxlength="50" required />
    <flux:select name="disponibilidad" label="Disponibilidad">
        @foreach (PerfilTrabajador::DISPONIBILIDAD as $valor => $texto)
            <flux:select.option :value="$valor" :selected="old('disponibilidad', $perfil->disponibilidad ?? 'completa') === $valor">{{ $texto }}</flux:select.option>
        @endforeach
    </flux:select>
</div>

<flux:input name="direccion" label="Barrio o dirección" :value="old('direccion', $perfil->direccion)" maxlength="100" />

<flux:textarea name="experiencia" label="Experiencia" placeholder="Trabajos que has hecho, años de experiencia…" maxlength="500" rows="3">{{ old('experiencia', $perfil->experiencia) }}</flux:textarea>

<flux:textarea name="descripcion" label="Sobre ti" maxlength="500" rows="3">{{ old('descripcion', $perfil->descripcion) }}</flux:textarea>

<div class="flex items-start gap-4">
    @if ($perfil->fotoUrl())
        <img src="{{ $perfil->fotoUrl() }}" alt="Foto actual" class="size-16 shrink-0 rounded-full object-cover" />
    @endif
    <div class="flex-1 space-y-3">
        <flux:input type="file" name="foto" label="Foto de perfil" accept="image/png,image/jpeg,image/webp" description="JPG, PNG o WEBP. Máximo 2 MB." />
        @if ($perfil->foto_perfil)
            <flux:checkbox name="quitar_foto" value="1" label="Quitar la foto actual" />
        @endif
    </div>
</div>
