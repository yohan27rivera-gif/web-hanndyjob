<?php

namespace App\Http\Controllers;

use App\Support\Roles;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Elegir el rol (trabajador o empleador) después de registrarse.
 * El rol se guarda con Spatie Laravel Permission y solo se elige una vez.
 */
class RolController extends Controller
{
    /** GET /elegir-rol — Pantalla "¿Cómo quieres usar HanndyJob?". */
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->rolHanndy()) {
            return $this->siguientePaso($request->user());
        }

        return view('roles.elegir');
    }

    /** POST /elegir-rol — Guardar el rol elegido. */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'rol' => ['required', Rule::in(Roles::TODOS)],
        ], [
            'rol.required' => 'Elige una opción.',
            'rol.in' => 'Elige una opción válida.',
        ]);

        $user = $request->user();

        // Si ya tenía rol no se cambia (cambiar de rol será un proceso aparte).
        if (! $user->rolHanndy()) {
            $user->assignRole($request->input('rol'));
        }

        return $this->siguientePaso($user->fresh());
    }

    /** Lleva al usuario a crear su perfil o, si ya lo tiene, al panel. */
    private function siguientePaso(User $user): RedirectResponse
    {
        if ($user->tienePerfil()) {
            return redirect()->route('dashboard');
        }

        return redirect()->route($user->rolHanndy() === Roles::TRABAJADOR
            ? 'perfil.trabajador.create'
            : 'perfil.empleador.create');
    }
}
