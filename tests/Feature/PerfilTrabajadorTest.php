<?php

namespace Tests\Feature;

use App\Models\OfertaEmpleo;
use App\Models\PerfilEmpleador;
use App\Models\PerfilTrabajador;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * CRUD del perfil de trabajador (PerfilTrabajadorController).
 */
class PerfilTrabajadorTest extends TestCase
{
    use RefreshDatabase;

    private function trabajador(): User
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');

        return $user;
    }

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'nombre' => 'Carlos',
            'apellido' => 'Ruiz',
            'tipo_documento' => 'CC',
            'numero_documento' => '1020304050',
            'correo' => 'carlos@correo.com',
            'telefono' => '3001234567',
            'profesion' => 'Electricista',
            'disponibilidad' => 'completa',
        ], $cambios);
    }

    private function perfilDe(User $user, array $cambios = []): PerfilTrabajador
    {
        return PerfilTrabajador::create(array_merge($this->datos(), ['id_user' => $user->id], $cambios));
    }

    public function test_create_form_is_displayed(): void
    {
        $this->actingAs($this->trabajador())
            ->get('/perfil/trabajador/crear')
            ->assertOk()
            ->assertSee('Completa tu perfil de trabajador');
    }

    public function test_show_without_profile_redirects_to_create(): void
    {
        $this->actingAs($this->trabajador())
            ->get('/perfil/trabajador')
            ->assertRedirect(route('perfil.trabajador.create'));
    }

    public function test_worker_can_create_profile_with_photo(): void
    {
        Storage::fake('public');
        $user = $this->trabajador();

        $this->actingAs($user)
            ->post('/perfil/trabajador', $this->datos([
                'foto' => UploadedFile::fake()->create('foto.jpg', 200, 'image/jpeg'),
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $perfil = $user->perfilTrabajador()->first();
        $this->assertSame('Carlos', $perfil->nombre);
        $this->assertNotNull($perfil->foto_perfil);
        Storage::disk('public')->assertExists($perfil->foto_perfil);

        $this->get('/dashboard')->assertOk()->assertSee('Hola, Carlos');
    }

    public function test_long_real_names_are_accepted(): void
    {
        $user = $this->trabajador();

        $this->actingAs($user)
            ->post('/perfil/trabajador', $this->datos([
                'nombre' => 'Maximiliano Alejandro',
                'apellido' => 'Rodríguez Valderrama',
                'direccion' => 'Calle 45 Sur # 12-34, barrio San Cristóbal',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('perfil_trabajador', ['id_user' => $user->id, 'nombre' => 'Maximiliano Alejandro']);
    }

    public function test_validation_errors_are_shown(): void
    {
        $this->actingAs($this->trabajador())
            ->from('/perfil/trabajador/crear')
            ->post('/perfil/trabajador', $this->datos([
                'nombre' => str_repeat('a', 51),
                'apellido' => '',
                'telefono' => '123',
                'tipo_documento' => 'XX',
            ]))
            ->assertRedirect('/perfil/trabajador/crear')
            ->assertSessionHasErrors(['nombre', 'apellido', 'telefono', 'tipo_documento']);

        $this->assertDatabaseCount('perfil_trabajador', 0);
    }

    public function test_document_must_be_unique(): void
    {
        $this->perfilDe($this->trabajador());

        $this->actingAs($this->trabajador())
            ->post('/perfil/trabajador', $this->datos())
            ->assertSessionHasErrors('numero_documento');
    }

    public function test_cannot_create_two_profiles(): void
    {
        $user = $this->trabajador();
        $this->perfilDe($user);

        $this->actingAs($user)->get('/perfil/trabajador/crear')->assertRedirect(route('perfil.trabajador.edit'));
        $this->post('/perfil/trabajador', $this->datos(['numero_documento' => '999']))->assertRedirect(route('perfil.trabajador.edit'));

        $this->assertSame(1, PerfilTrabajador::where('id_user', $user->id)->count());
    }

    public function test_worker_can_view_profile(): void
    {
        $user = $this->trabajador();
        $this->perfilDe($user);

        $this->actingAs($user)
            ->get('/perfil/trabajador')
            ->assertOk()
            ->assertSee('Carlos Ruiz')
            ->assertSee('Electricista')
            ->assertSee('Tiempo completo');
    }

    public function test_worker_can_update_profile_and_keep_document(): void
    {
        $user = $this->trabajador();
        $this->perfilDe($user);

        $this->actingAs($user)->get('/perfil/trabajador/editar')->assertOk()->assertSee('value="Carlos"', false);

        $this->put('/perfil/trabajador', $this->datos(['profesion' => 'Plomero']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('perfil.trabajador.show'));

        $this->assertSame('Plomero', $user->perfilTrabajador()->first()->profesion);
    }

    public function test_worker_can_replace_and_remove_photo(): void
    {
        Storage::fake('public');
        $user = $this->trabajador();
        $vieja = UploadedFile::fake()->create('vieja.png', 100, 'image/png')->store('perfiles/trabajadores', 'public');
        $this->perfilDe($user, ['foto_perfil' => $vieja]);
        $this->actingAs($user);

        $this->put('/perfil/trabajador', $this->datos(['foto' => UploadedFile::fake()->create('nueva.jpg', 100, 'image/jpeg')]))
            ->assertSessionHasNoErrors();

        $nueva = $user->perfilTrabajador()->first()->foto_perfil;
        Storage::disk('public')->assertMissing($vieja);
        Storage::disk('public')->assertExists($nueva);

        $this->put('/perfil/trabajador', $this->datos(['quitar_foto' => '1']))->assertSessionHasNoErrors();

        $this->assertNull($user->perfilTrabajador()->first()->foto_perfil);
        Storage::disk('public')->assertMissing($nueva);
    }

    public function test_photo_must_be_an_image(): void
    {
        $this->actingAs($this->trabajador())
            ->post('/perfil/trabajador', $this->datos(['foto' => UploadedFile::fake()->create('hoja.pdf', 100, 'application/pdf')]))
            ->assertSessionHasErrors('foto');
    }

    public function test_worker_can_delete_profile(): void
    {
        $user = $this->trabajador();
        $this->perfilDe($user);

        $this->actingAs($user)
            ->delete('/perfil/trabajador')
            ->assertRedirect(route('perfil.trabajador.create'));

        $this->assertDatabaseCount('perfil_trabajador', 0);
        $this->assertTrue($user->fresh()->hasRole('trabajador'));
    }

    public function test_profile_with_applications_cannot_be_deleted(): void
    {
        $user = $this->trabajador();
        $perfil = $this->perfilDe($user);
        $empresa = PerfilEmpleador::create(['razon_social' => 'Obras', 'nit' => '1', 'correo' => 'o@o.co', 'telefono' => '3000000']);
        $oferta = OfertaEmpleo::create(['id_perfil_empleador' => $empresa->id_perfil_empleador, 'titulo' => 'Pintor']);
        Postulacion::create(['id_perfil_trabajador' => $perfil->id_perfil_trabajador, 'id_oferta' => $oferta->id_oferta]);

        $this->actingAs($user)
            ->from('/perfil/trabajador')
            ->delete('/perfil/trabajador')
            ->assertRedirect('/perfil/trabajador')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('perfil_trabajador', 1);
    }
}
