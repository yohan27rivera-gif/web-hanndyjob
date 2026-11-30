<?php

use App\Models\PerfilTrabajador;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new class extends Component {
    public const TIPOS_DOCUMENTO = ['CC' => 'Cédula de ciudadanía', 'CE' => 'Cédula de extranjería', 'TI' => 'Tarjeta de identidad', 'PAS' => 'Pasaporte', 'PPT' => 'Permiso por protección temporal'];

    public const DISPONIBILIDAD = ['completa' => 'Tiempo completo', 'parcial' => 'Medio tiempo', 'fines' => 'Fines de semana', 'inmediata' => 'Inmediata'];

    #[Locked]
    public bool $existe = false;

    public string $nombre = '';
    public string $apellido = '';
    public string $tipo_documento = 'CC';
    public string $numero_documento = '';
    public string $correo = '';
    public string $telefono = '';
    public string $profesion = '';
    public string $experiencia = '';
    public string $descripcion = '';
    public string $direccion = '';
    public string $disponibilidad = 'completa';

    /**
     * Carga el perfil si ya existe; si no, propone el correo de la cuenta.
     */
    public function mount(): void
    {
        $perfil = Auth::user()->perfilTrabajador()->first();

        if ($perfil) {
            $this->existe = true;
            $this->fill(collect($perfil->only(array_keys($this->rules())))->map(fn ($v) => (string) $v)->all());
        } else {
            $this->correo = Auth::user()->email;
        }
    }

    /** Reglas según el tamaño de cada columna de perfil_trabajador. */
    public function rules(): array
    {
        $perfilId = Auth::user()->perfilTrabajador()->value('id_perfil_trabajador');

        return [
            'nombre' => ['required', 'string', 'max:50'],
            'apellido' => ['required', 'string', 'max:50'],
            'tipo_documento' => ['required', Rule::in(array_keys(self::TIPOS_DOCUMENTO))],
            'numero_documento' => ['required', 'regex:/^[0-9A-Za-z]+$/', 'max:15', Rule::unique('perfil_trabajador', 'numero_documento')->ignore($perfilId, 'id_perfil_trabajador')],
            'correo' => ['required', 'email', 'max:100'],
            'telefono' => ['required', 'regex:/^[0-9+ ]{7,15}$/'],
            'profesion' => ['required', 'string', 'max:50'],
            'experiencia' => ['nullable', 'string', 'max:500'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'direccion' => ['nullable', 'string', 'max:100'],
            'disponibilidad' => ['required', Rule::in(array_keys(self::DISPONIBILIDAD))],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Máximo :max caracteres.',
            'email' => 'Escribe un correo válido.',
            'in' => 'Elige una opción de la lista.',
            'numero_documento.regex' => 'Solo letras y números, sin puntos ni espacios.',
            'numero_documento.unique' => 'Ya existe un perfil con este documento.',
            'telefono.regex' => 'Escribe entre 7 y 15 dígitos.',
        ];
    }

    /**
     * Crea o actualiza el perfil del trabajador que inició sesión.
     */
    public function guardar(): void
    {
        $datos = $this->validate();

        PerfilTrabajador::updateOrCreate(['id_user' => Auth::id()], $datos);

        if (! $this->existe) {
            session()->flash('status', 'perfil-creado');
            $this->redirect(route('dashboard', absolute: false), navigate: true);

            return;
        }

        $this->dispatch('perfil-guardado');
    }
}; ?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">{{ $existe ? 'Mi perfil de trabajador' : 'Completa tu perfil de trabajador' }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ $existe ? 'Mantén tus datos al día para que los empleadores te encuentren.' : 'Con estos datos los empleadores podrán conocerte y contratarte.' }}
    </flux:subheading>
    <flux:separator variant="subtle" />

    <form wire:submit="guardar" class="my-6 space-y-6">
        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="nombre" label="Nombre" maxlength="50" required autofocus />
            <flux:input wire:model="apellido" label="Apellido" maxlength="50" required />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:select wire:model="tipo_documento" label="Tipo de documento">
                @foreach ($this::TIPOS_DOCUMENTO as $valor => $texto)
                    <flux:select.option value="{{ $valor }}">{{ $texto }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:input wire:model="numero_documento" label="Número de documento" maxlength="15" required />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="correo" label="Correo de contacto" type="email" maxlength="100" required />
            <flux:input wire:model="telefono" label="Teléfono" type="tel" maxlength="15" required />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="profesion" label="Profesión u oficio" placeholder="Ej: Electricista" maxlength="50" required />
            <flux:select wire:model="disponibilidad" label="Disponibilidad">
                @foreach ($this::DISPONIBILIDAD as $valor => $texto)
                    <flux:select.option value="{{ $valor }}">{{ $texto }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:input wire:model="direccion" label="Barrio o dirección" maxlength="100" />
        <flux:textarea wire:model="experiencia" label="Experiencia" placeholder="Trabajos que has hecho, años de experiencia…" maxlength="500" rows="3" />
        <flux:textarea wire:model="descripcion" label="Sobre ti" maxlength="500" rows="3" />

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">{{ $existe ? 'Guardar cambios' : 'Crear perfil' }}</flux:button>
            <x-action-message on="perfil-guardado">Guardado.</x-action-message>
        </div>
    </form>
</section>
