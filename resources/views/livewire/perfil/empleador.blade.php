<?php

use App\Models\PerfilEmpleador;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new class extends Component {
    #[Locked]
    public bool $existe = false;

    public string $razon_social = '';
    public string $nit = '';
    public string $correo = '';
    public string $telefono = '';
    public string $descripcion_empresa = '';
    public string $direccion = '';
    public string $ciudad = '';

    /**
     * Carga el perfil si ya existe; si no, propone el correo de la cuenta.
     */
    public function mount(): void
    {
        $perfil = Auth::user()->perfilEmpleador()->first();

        if ($perfil) {
            $this->existe = true;
            $this->fill(collect($perfil->only(array_keys($this->rules())))->map(fn ($v) => (string) $v)->all());
        } elseif (strlen(Auth::user()->email) <= 100) {
            $this->correo = Auth::user()->email;
        }
    }

    /** Reglas según el tamaño de cada columna de perfil_empleador. */
    public function rules(): array
    {
        $perfilId = Auth::user()->perfilEmpleador()->value('id_perfil_empleador');

        return [
            'razon_social' => ['required', 'string', 'max:100'],
            'nit' => ['required', 'regex:/^[0-9-]+$/', 'max:15', Rule::unique('perfil_empleador', 'nit')->ignore($perfilId, 'id_perfil_empleador')],
            'correo' => ['required', 'email', 'max:100'],
            'telefono' => ['required', 'regex:/^[0-9+ ]{7,15}$/'],
            'descripcion_empresa' => ['nullable', 'string', 'max:400'],
            'direccion' => ['nullable', 'string', 'max:100'],
            'ciudad' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Máximo :max caracteres.',
            'email' => 'Escribe un correo válido.',
            'nit.regex' => 'Solo números y guion. Ej: 900123456-7',
            'nit.unique' => 'Ya existe una empresa con este NIT.',
            'telefono.regex' => 'Escribe entre 7 y 15 dígitos.',
        ];
    }

    /**
     * Crea o actualiza el perfil del empleador que inició sesión.
     */
    public function guardar(): void
    {
        $datos = $this->validate();

        PerfilEmpleador::updateOrCreate(['id_user' => Auth::id()], $datos);

        if (! $this->existe) {
            session()->flash('status', 'perfil-creado');
            $this->redirect(route('dashboard', absolute: false), navigate: true);

            return;
        }

        $this->dispatch('perfil-guardado');
    }
}; ?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">{{ $existe ? 'Perfil de mi empresa' : 'Completa el perfil de tu empresa' }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ $existe ? 'Estos datos los ven los trabajadores en tus ofertas.' : 'Con estos datos podrás publicar ofertas de empleo.' }}
    </flux:subheading>
    <flux:separator variant="subtle" />

    <form wire:submit="guardar" class="my-6 space-y-6">
        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="razon_social" label="Razón social o nombre" maxlength="100" required autofocus />
            <flux:input wire:model="nit" label="NIT" placeholder="900123456-7" maxlength="15" required />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="correo" label="Correo de contacto" type="email" maxlength="100" required />
            <flux:input wire:model="telefono" label="Teléfono" type="tel" maxlength="15" required />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="direccion" label="Dirección" maxlength="100" />
            <flux:input wire:model="ciudad" label="Ciudad" maxlength="50" />
        </div>

        <flux:textarea wire:model="descripcion_empresa" label="Descripción de la empresa" maxlength="400" rows="4" />

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">{{ $existe ? 'Guardar cambios' : 'Crear perfil' }}</flux:button>
            <x-action-message on="perfil-guardado">Guardado.</x-action-message>
        </div>
    </form>
</section>
