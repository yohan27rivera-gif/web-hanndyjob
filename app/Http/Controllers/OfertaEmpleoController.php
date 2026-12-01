<?php

namespace App\Http\Controllers;

use App\Http\Requests\OfertaEmpleoRequest;
use App\Models\OfertaEmpleo;
use App\Models\PerfilEmpleador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * CRUD de las ofertas de empleo del empleador que inició sesión.
 * Rutas: Route::resource('ofertas', ...) → index, create, store, show, edit, update, destroy.
 * Gate::authorize(...) usa OfertaEmpleoPolicy para que nadie toque ofertas de otra empresa.
 */
class OfertaEmpleoController extends Controller
{
    /**
     * GET /ofertas — Mis ofertas (con filtro por estado).
     * Se traen todas (sin paginar en el servidor) porque DataTables pagina en el navegador
     * y así el reporte de Excel/PDF incluye todas las ofertas, no solo una página.
     */
    public function index(Request $request): View
    {
        $estado = $request->query('estado');

        $ofertas = $this->empresa($request)
            ->oferta_empleos()
            ->withCount('postulacions')
            ->when(array_key_exists((string) $estado, OfertaEmpleo::ESTADOS), fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('id_oferta')
            ->get();

        return view('ofertas.index', compact('ofertas', 'estado'));
    }

    /** GET /ofertas/crear — Formulario para publicar una oferta. */
    public function create(): View
    {
        return view('ofertas.create', ['oferta' => new OfertaEmpleo]);
    }

    /** POST /ofertas — Guardar la oferta nueva (queda activa y con la fecha de hoy). */
    public function store(OfertaEmpleoRequest $request): RedirectResponse
    {
        $datos = $request->safe()->except('estado');
        $datos['id_perfil_empleador'] = $this->empresa($request)->id_perfil_empleador;
        $datos['fecha_publicacion'] = now()->toDateString();
        $datos['estado'] = 'activa';

        $oferta = OfertaEmpleo::create($datos);

        return redirect()->route('ofertas.show', $oferta)->with('status', 'oferta-creada');
    }

    /** GET /ofertas/{oferta} — Ver el detalle de una oferta y sus postulantes. */
    public function show(OfertaEmpleo $oferta): View
    {
        Gate::authorize('view', $oferta);

        $oferta->load(['postulacions.perfil_trabajador']);

        return view('ofertas.show', compact('oferta'));
    }

    /** GET /ofertas/{oferta}/editar — Formulario para editar. */
    public function edit(OfertaEmpleo $oferta): View
    {
        Gate::authorize('update', $oferta);

        return view('ofertas.edit', compact('oferta'));
    }

    /** PUT /ofertas/{oferta} — Guardar los cambios. */
    public function update(OfertaEmpleoRequest $request, OfertaEmpleo $oferta): RedirectResponse
    {
        Gate::authorize('update', $oferta);

        $oferta->update($request->validated());

        return redirect()->route('ofertas.show', $oferta)->with('status', 'oferta-actualizada');
    }

    /** PATCH /ofertas/{oferta}/estado — Cerrar una oferta activa o reabrir una cerrada. */
    public function cambiarEstado(OfertaEmpleo $oferta): RedirectResponse
    {
        Gate::authorize('update', $oferta);

        $oferta->update(['estado' => $oferta->estaActiva() ? 'cerrada' : 'activa']);

        return back()->with('status', $oferta->estaActiva() ? 'oferta-reabierta' : 'oferta-cerrada');
    }

    /** DELETE /ofertas/{oferta} — Eliminar (solo si nadie se ha postulado; si no, se debe cerrar). */
    public function destroy(OfertaEmpleo $oferta): RedirectResponse
    {
        Gate::authorize('delete', $oferta);

        if ($oferta->postulacions()->exists()) {
            return back()->with('error', 'Esta oferta ya tiene postulaciones y no se puede eliminar. Puedes cerrarla para que no reciba más.');
        }

        $oferta->delete();

        return redirect()->route('ofertas.index')->with('status', 'oferta-eliminada');
    }

    /** Empresa del usuario. Existe siempre: la ruta usa el middleware perfil.completo. */
    private function empresa(Request $request): PerfilEmpleador
    {
        return $request->user()->perfilEmpleador()->firstOrFail();
    }
}
