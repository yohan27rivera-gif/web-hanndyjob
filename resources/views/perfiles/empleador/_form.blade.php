{{--
    Campos del perfil de empleador. Lo usan create.blade.php y edit.blade.php.
    old('campo', $perfil->campo): si la validación falla, se conserva lo que escribió el usuario.
--}}
<div class="grid gap-6 sm:grid-cols-2">
    <flux:input name="razon_social" label="Razón social o nombre" :value="old('razon_social', $perfil->razon_social)" maxlength="100" required autofocus />
    <flux:input name="nit" label="NIT" placeholder="900123456-7" :value="old('nit', $perfil->nit)" maxlength="15" required />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <flux:input name="correo" type="email" label="Correo de contacto" :value="old('correo', $perfil->correo)" maxlength="100" required />
    <flux:input name="telefono" type="tel" label="Teléfono" :value="old('telefono', $perfil->telefono)" maxlength="15" required />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <flux:input name="direccion" label="Dirección" :value="old('direccion', $perfil->direccion)" maxlength="100" />
    <flux:input name="ciudad" label="Ciudad" :value="old('ciudad', $perfil->ciudad)" maxlength="50" />
</div>

<flux:textarea name="descripcion_empresa" label="Descripción de la empresa" maxlength="400" rows="4">{{ old('descripcion_empresa', $perfil->descripcion_empresa) }}</flux:textarea>

<div class="flex items-start gap-4">
    @if ($perfil->logoUrl())
        <img src="{{ $perfil->logoUrl() }}" alt="Logo actual" class="size-16 shrink-0 rounded-lg object-contain" />
    @endif
    <div class="flex-1 space-y-3">
        <flux:input type="file" name="logo" label="Logo de la empresa" accept="image/png,image/jpeg,image/webp" description="JPG, PNG o WEBP. Máximo 2 MB." />
        @if ($perfil->logo)
            <flux:checkbox name="quitar_logo" value="1" label="Quitar el logo actual" />
        @endif
    </div>
</div>
