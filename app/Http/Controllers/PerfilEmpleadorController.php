<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerfilEmpleadorRequest;
use App\Models\PerfilEmpleador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD del perfil (empresa) del empleador que inició sesión.
 * Cada usuario tiene un solo perfil, por eso las rutas no llevan {id}:
 * siempre se trabaja con el perfil del usuario autenticado.
 */
class PerfilEmpleadorController extends Controller
{
    /** GET /perfil/empleador — Ver el perfil de mi empresa. */
    public function show(Request $request): View|RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.empleador.create');
        }

        return view('perfiles.empleador.show', compact('perfil'));
    }

    /** GET /perfil/empleador/crear — Formulario para crear el perfil. */
    public function create(Request $request): View|RedirectResponse
    {
        if ($this->perfilDe($request)) {
            return redirect()->route('perfil.empleador.edit');
        }

        $perfil = new PerfilEmpleador(['correo' => $request->user()->email]);

        return view('perfiles.empleador.create', compact('perfil'));
    }

    /** POST /perfil/empleador — Guardar el perfil nuevo. */
    public function store(PerfilEmpleadorRequest $request): RedirectResponse
    {
        if ($this->perfilDe($request)) {
            return redirect()->route('perfil.empleador.edit');
        }

        $datos = $request->safe()->except(['logo', 'quitar_logo']);
        $datos['id_user'] = $request->user()->id;

        if ($request->hasFile('logo')) {
            $datos['logo'] = $request->file('logo')->store('perfiles/empresas', 'public');
        }

        PerfilEmpleador::create($datos);

        return redirect()->route('dashboard')->with('status', 'perfil-creado');
    }

    /** GET /perfil/empleador/editar — Formulario para editar el perfil. */
    public function edit(Request $request): View|RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.empleador.create');
        }

        return view('perfiles.empleador.edit', compact('perfil'));
    }

    /** PUT /perfil/empleador — Guardar los cambios. */
    public function update(PerfilEmpleadorRequest $request): RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.empleador.create');
        }

        $datos = $request->safe()->except(['logo', 'quitar_logo']);

        if ($request->hasFile('logo') || $request->boolean('quitar_logo')) {
            $this->borrarArchivo($perfil->logo);
            $datos['logo'] = $request->hasFile('logo')
                ? $request->file('logo')->store('perfiles/empresas', 'public')
                : null;
        }

        $perfil->update($datos);

        return redirect()->route('perfil.empleador.show')->with('status', 'perfil-actualizado');
    }

    /** DELETE /perfil/empleador — Eliminar el perfil (solo si no tiene ofertas ni contrataciones). */
    public function destroy(Request $request): RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.empleador.create');
        }

        if ($perfil->tieneRegistrosRelacionados()) {
            return back()->with('error', 'No puedes eliminar el perfil porque la empresa ya tiene ofertas o contrataciones.');
        }

        $this->borrarArchivo($perfil->logo);
        $perfil->delete();

        return redirect()->route('perfil.empleador.create')->with('status', 'perfil-eliminado');
    }

    private function perfilDe(Request $request): ?PerfilEmpleador
    {
        return $request->user()->perfilEmpleador()->first();
    }

    private function borrarArchivo(?string $ruta): void
    {
        if ($ruta) {
            Storage::disk('public')->delete($ruta);
        }
    }
}
