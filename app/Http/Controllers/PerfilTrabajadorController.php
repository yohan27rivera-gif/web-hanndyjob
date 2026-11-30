<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerfilTrabajadorRequest;
use App\Models\PerfilTrabajador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD del perfil del trabajador que inició sesión.
 * Cada usuario tiene un solo perfil, por eso las rutas no llevan {id}:
 * siempre se trabaja con el perfil del usuario autenticado.
 */
class PerfilTrabajadorController extends Controller
{
    /** GET /perfil/trabajador — Ver mi perfil. */
    public function show(Request $request): View|RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.trabajador.create');
        }

        return view('perfiles.trabajador.show', compact('perfil'));
    }

    /** GET /perfil/trabajador/crear — Formulario para crear el perfil. */
    public function create(Request $request): View|RedirectResponse
    {
        if ($this->perfilDe($request)) {
            return redirect()->route('perfil.trabajador.edit');
        }

        $perfil = new PerfilTrabajador(['correo' => $request->user()->email]);

        return view('perfiles.trabajador.create', compact('perfil'));
    }

    /** POST /perfil/trabajador — Guardar el perfil nuevo. */
    public function store(PerfilTrabajadorRequest $request): RedirectResponse
    {
        if ($this->perfilDe($request)) {
            return redirect()->route('perfil.trabajador.edit');
        }

        $datos = $request->safe()->except(['foto', 'quitar_foto']);
        $datos['id_user'] = $request->user()->id;

        if ($request->hasFile('foto')) {
            $datos['foto_perfil'] = $request->file('foto')->store('perfiles/trabajadores', 'public');
        }

        PerfilTrabajador::create($datos);

        return redirect()->route('dashboard')->with('status', 'perfil-creado');
    }

    /** GET /perfil/trabajador/editar — Formulario para editar el perfil. */
    public function edit(Request $request): View|RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.trabajador.create');
        }

        return view('perfiles.trabajador.edit', compact('perfil'));
    }

    /** PUT /perfil/trabajador — Guardar los cambios. */
    public function update(PerfilTrabajadorRequest $request): RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.trabajador.create');
        }

        $datos = $request->safe()->except(['foto', 'quitar_foto']);

        if ($request->hasFile('foto') || $request->boolean('quitar_foto')) {
            $this->borrarArchivo($perfil->foto_perfil);
            $datos['foto_perfil'] = $request->hasFile('foto')
                ? $request->file('foto')->store('perfiles/trabajadores', 'public')
                : null;
        }

        $perfil->update($datos);

        return redirect()->route('perfil.trabajador.show')->with('status', 'perfil-actualizado');
    }

    /** DELETE /perfil/trabajador — Eliminar el perfil (solo si no tiene postulaciones ni contrataciones). */
    public function destroy(Request $request): RedirectResponse
    {
        $perfil = $this->perfilDe($request);

        if (! $perfil) {
            return redirect()->route('perfil.trabajador.create');
        }

        if ($perfil->tieneRegistrosRelacionados()) {
            return back()->with('error', 'No puedes eliminar tu perfil porque ya tiene postulaciones o contrataciones.');
        }

        $this->borrarArchivo($perfil->foto_perfil);
        $perfil->delete();

        return redirect()->route('perfil.trabajador.create')->with('status', 'perfil-eliminado');
    }

    private function perfilDe(Request $request): ?PerfilTrabajador
    {
        return $request->user()->perfilTrabajador()->first();
    }

    private function borrarArchivo(?string $ruta): void
    {
        if ($ruta) {
            Storage::disk('public')->delete($ruta);
        }
    }
}
