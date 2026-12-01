<?php

namespace Tests\Feature;

use App\Models\OfertaEmpleo;
use App\Models\PerfilEmpleador;
use App\Models\PerfilTrabajador;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * CRUD de ofertas de empleo (OfertaEmpleoController + OfertaEmpleoPolicy).
 */
class OfertaEmpleoTest extends TestCase
{
    use RefreshDatabase;

    private int $nit = 900000000;

    /** Crea un usuario empleador con su empresa. */
    private function empleador(): User
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');
        PerfilEmpleador::create([
            'id_user' => $user->id,
            'razon_social' => 'Empresa '.$user->id,
            'nit' => (string) $this->nit++,
            'correo' => 'empresa'.$user->id.'@correo.co',
            'telefono' => '6015550000',
        ]);

        return $user;
    }

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'titulo' => 'Se necesita maestro de obra',
            'descripcion' => str_repeat('Remodelación de cocina y baño en apartamento. ', 5),
            'ubicacion' => 'Bogotá, Kennedy',
            'salario' => '$1.800.000 mensual',
            'tipo_contrato' => 'obra_labor',
            'jornada' => 'completa',
        ], $cambios);
    }

    private function ofertaDe(User $user, array $cambios = []): OfertaEmpleo
    {
        return OfertaEmpleo::create(array_merge($this->datos(), [
            'id_perfil_empleador' => $user->perfilEmpleador()->value('id_perfil_empleador'),
            'fecha_publicacion' => now()->toDateString(),
            'estado' => 'activa',
        ], $cambios));
    }

    public function test_employer_sees_empty_list(): void
    {
        $this->actingAs($this->empleador())
            ->get('/ofertas')
            ->assertOk()
            ->assertSee('Todavía no has publicado ofertas');
    }

    public function test_employer_can_publish_offer(): void
    {
        $user = $this->empleador();
        $this->actingAs($user)->get('/ofertas/crear')->assertOk()->assertSee('Publicar una oferta');

        $respuesta = $this->post('/ofertas', $this->datos());

        $oferta = OfertaEmpleo::first();
        $respuesta->assertSessionHasNoErrors()->assertRedirect(route('ofertas.show', $oferta));
        $this->assertSame('activa', $oferta->estado);
        $this->assertSame(now()->toDateString(), $oferta->fecha_publicacion->toDateString());
        $this->assertSame($user->perfilEmpleador()->value('id_perfil_empleador'), $oferta->id_perfil_empleador);

        $this->get(route('ofertas.show', $oferta))->assertOk()->assertSee('Se necesita maestro de obra')->assertSee('Obra o labor');
    }

    public function test_validation_errors_are_shown(): void
    {
        $this->actingAs($this->empleador())
            ->post('/ofertas', $this->datos(['titulo' => '', 'descripcion' => str_repeat('a', 1001), 'jornada' => 'xx']))
            ->assertSessionHasErrors(['titulo', 'descripcion', 'jornada']);

        $this->assertDatabaseCount('oferta_empleo', 0);
    }

    public function test_list_shows_only_my_offers_and_filters_by_state(): void
    {
        $yo = $this->empleador();
        $otro = $this->empleador();
        $this->ofertaDe($yo, ['titulo' => 'Pintor de fachadas']);
        $this->ofertaDe($yo, ['titulo' => 'Ayudante de obra', 'estado' => 'cerrada']);
        $this->ofertaDe($otro, ['titulo' => 'Oferta de otra empresa']);

        $this->actingAs($yo)->get('/ofertas')
            ->assertSee('Pintor de fachadas')->assertSee('Ayudante de obra')->assertDontSee('Oferta de otra empresa');

        $this->get('/ofertas?estado=activa')->assertSee('Pintor de fachadas')->assertDontSee('Ayudante de obra');
        $this->get('/ofertas?estado=cerrada')->assertSee('Ayudante de obra')->assertDontSee('Pintor de fachadas');
    }

    public function test_offers_table_is_a_full_report_with_datatables(): void
    {
        $user = $this->empleador();
        foreach (range(1, 12) as $n) {
            $this->ofertaDe($user, ['titulo' => "Oferta número $n"]);
        }

        $html = $this->actingAs($user)->get('/ofertas')->assertOk()->getContent();

        // La tabla usa DataTables, tiene título y nombre de archivo para el reporte
        $this->assertStringContainsString('class="data-table', $html);
        $this->assertStringContainsString('data-archivo="ofertas-hanndyjob-', $html);
        // La columna de acciones no se exporta ni se ordena
        $this->assertStringContainsString('class="no-export no-sort"', $html);
        // Sin paginación del servidor: las 12 ofertas están en la página (el reporte las incluye todas)
        $this->assertSame(12, substr_count($html, 'Oferta número '));
    }

    public function test_applicants_are_listed_in_a_report_table(): void
    {
        $user = $this->empleador();
        $oferta = $this->ofertaDe($user);
        $trabajador = PerfilTrabajador::create(['nombre' => 'Luis', 'apellido' => 'Mora', 'profesion' => 'Soldador', 'telefono' => '3115556677', 'correo' => 'luis@correo.co']);
        Postulacion::create(['id_perfil_trabajador' => $trabajador->id_perfil_trabajador, 'id_oferta' => $oferta->id_oferta, 'fecha_postulacion' => '2026-11-29']);

        $this->actingAs($user)->get(route('ofertas.show', $oferta))
            ->assertOk()
            ->assertSee('data-archivo="postulantes-oferta-'.$oferta->id_oferta.'"', false)
            ->assertSee('Luis Mora')
            ->assertSee('Soldador')
            ->assertSee('3115556677')
            ->assertSee('29/11/2026');
    }

    public function test_datatables_assets_are_loaded_in_the_panel(): void
    {
        $this->actingAs($this->empleador())
            ->get('/ofertas')
            ->assertSee('jquery.dataTables.min.js', false)
            ->assertSee('buttons.html5.min.js', false)
            ->assertSee('pdfmake.min.js', false);
    }

    public function test_employer_can_update_offer(): void
    {
        $user = $this->empleador();
        $oferta = $this->ofertaDe($user);

        $this->actingAs($user)->get(route('ofertas.edit', $oferta))->assertOk()->assertSee('value="Se necesita maestro de obra"', false);

        $this->put(route('ofertas.update', $oferta), $this->datos(['salario' => '$2.000.000', 'estado' => 'cerrada']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('ofertas.show', $oferta));

        $oferta->refresh();
        $this->assertSame('$2.000.000', $oferta->salario);
        $this->assertSame('cerrada', $oferta->estado);
    }

    public function test_employer_can_close_and_reopen_offer(): void
    {
        $user = $this->empleador();
        $oferta = $this->ofertaDe($user);
        $this->actingAs($user);

        $this->patch(route('ofertas.estado', $oferta))->assertSessionHas('status', 'oferta-cerrada');
        $this->assertSame('cerrada', $oferta->fresh()->estado);

        $this->patch(route('ofertas.estado', $oferta))->assertSessionHas('status', 'oferta-reabierta');
        $this->assertSame('activa', $oferta->fresh()->estado);
    }

    public function test_employer_can_delete_offer_without_applications(): void
    {
        $user = $this->empleador();
        $oferta = $this->ofertaDe($user);

        $this->actingAs($user)->delete(route('ofertas.destroy', $oferta))->assertRedirect(route('ofertas.index'));

        $this->assertDatabaseCount('oferta_empleo', 0);
    }

    public function test_offer_with_applications_cannot_be_deleted(): void
    {
        $user = $this->empleador();
        $oferta = $this->ofertaDe($user);
        $trabajador = PerfilTrabajador::create(['nombre' => 'Ana', 'apellido' => 'Gil', 'profesion' => 'Pintora']);
        Postulacion::create(['id_perfil_trabajador' => $trabajador->id_perfil_trabajador, 'id_oferta' => $oferta->id_oferta]);

        $this->actingAs($user)->delete(route('ofertas.destroy', $oferta))->assertSessionHas('error');
        $this->assertDatabaseCount('oferta_empleo', 1);

        $this->get(route('ofertas.show', $oferta))->assertSee('Postulantes (1)')->assertSee('Ana Gil');
    }

    public function test_employer_cannot_touch_offers_of_another_company(): void
    {
        $oferta = $this->ofertaDe($this->empleador());
        $intruso = $this->empleador();
        $this->actingAs($intruso);

        $this->get(route('ofertas.show', $oferta))->assertForbidden();
        $this->get(route('ofertas.edit', $oferta))->assertForbidden();
        $this->put(route('ofertas.update', $oferta), $this->datos(['titulo' => 'Hackeada']))->assertForbidden();
        $this->patch(route('ofertas.estado', $oferta))->assertForbidden();
        $this->delete(route('ofertas.destroy', $oferta))->assertForbidden();

        $this->assertSame('Se necesita maestro de obra', $oferta->fresh()->titulo);
    }

    public function test_workers_and_guests_cannot_manage_offers(): void
    {
        $this->get('/ofertas')->assertRedirect('/login');

        $trabajador = User::factory()->create();
        $trabajador->assignRole('trabajador');
        $this->actingAs($trabajador)->get('/ofertas')->assertForbidden();
        $this->post('/ofertas', $this->datos())->assertForbidden();
    }

    public function test_employer_without_company_profile_is_sent_to_create_it(): void
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');

        $this->actingAs($user)->get('/ofertas')->assertRedirect(route('perfil.empleador.create'));
    }

    public function test_missing_offer_returns_404(): void
    {
        $this->actingAs($this->empleador())->get('/ofertas/99999')->assertNotFound();
    }
}
