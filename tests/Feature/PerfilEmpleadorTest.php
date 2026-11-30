<?php

namespace Tests\Feature;

use App\Models\OfertaEmpleo;
use App\Models\PerfilEmpleador;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * CRUD del perfil de empleador (PerfilEmpleadorController).
 */
class PerfilEmpleadorTest extends TestCase
{
    use RefreshDatabase;

    private function empleador(): User
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');

        return $user;
    }

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'razon_social' => 'Construcciones del Valle SAS',
            'nit' => '900123456-7',
            'correo' => 'contratacion@construccionesdelvalle.com.co',
            'telefono' => '6015551234',
            'ciudad' => 'Bogotá',
        ], $cambios);
    }

    private function perfilDe(User $user, array $cambios = []): PerfilEmpleador
    {
        return PerfilEmpleador::create(array_merge($this->datos(), ['id_user' => $user->id], $cambios));
    }

    public function test_employer_can_create_profile_with_logo(): void
    {
        Storage::fake('public');
        $user = $this->empleador();

        $this->actingAs($user)
            ->post('/perfil/empleador', $this->datos(['logo' => UploadedFile::fake()->create('logo.png', 150, 'image/png')]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $perfil = $user->perfilEmpleador()->first();
        $this->assertSame('900123456-7', $perfil->nit);
        Storage::disk('public')->assertExists($perfil->logo);

        $this->get('/dashboard')->assertOk()->assertSee('Panel de empleador')->assertSee('Mi empresa');
    }

    public function test_validation_errors_are_shown(): void
    {
        $this->actingAs($this->empleador())
            ->post('/perfil/empleador', $this->datos(['nit' => 'abc', 'correo' => 'no-es-correo', 'razon_social' => '']))
            ->assertSessionHasErrors(['nit', 'correo', 'razon_social']);
    }

    public function test_nit_must_be_unique(): void
    {
        $this->perfilDe($this->empleador());

        $this->actingAs($this->empleador())
            ->post('/perfil/empleador', $this->datos())
            ->assertSessionHasErrors('nit');
    }

    public function test_employer_can_view_and_update_profile(): void
    {
        $user = $this->empleador();
        $this->perfilDe($user);
        $this->actingAs($user);

        $this->get('/perfil/empleador')->assertOk()->assertSee('Construcciones del Valle SAS')->assertSee('NIT 900123456-7');

        $this->put('/perfil/empleador', $this->datos(['ciudad' => 'Medellín']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('perfil.empleador.show'));

        $this->assertSame('Medellín', $user->perfilEmpleador()->first()->ciudad);
    }

    public function test_employer_can_delete_profile_without_offers(): void
    {
        $user = $this->empleador();
        $this->perfilDe($user);

        $this->actingAs($user)->delete('/perfil/empleador')->assertRedirect(route('perfil.empleador.create'));

        $this->assertDatabaseCount('perfil_empleador', 0);
    }

    public function test_profile_with_offers_cannot_be_deleted(): void
    {
        $user = $this->empleador();
        $perfil = $this->perfilDe($user);
        OfertaEmpleo::create(['id_perfil_empleador' => $perfil->id_perfil_empleador, 'titulo' => 'Maestro de obra']);

        $this->actingAs($user)->delete('/perfil/empleador')->assertSessionHas('error');

        $this->assertDatabaseCount('perfil_empleador', 1);
    }
}
