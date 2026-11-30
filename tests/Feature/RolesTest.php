<?php

namespace Tests\Feature;

use App\Models\PerfilEmpleador;
use App\Models\PerfilTrabajador;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_exist_after_migrating(): void
    {
        $this->assertDatabaseHas('roles', ['name' => 'trabajador']);
        $this->assertDatabaseHas('roles', ['name' => 'empleador']);
    }

    public function test_choose_role_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/elegir-rol')->assertOk()->assertSee('Soy trabajador')->assertSee('Busco trabajador');
    }

    public function test_user_can_choose_worker_role(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Volt::test('onboarding.elegir-rol')
            ->call('elegir', 'trabajador')
            ->assertRedirect(route('perfil.trabajador', absolute: false));

        $this->assertTrue($user->fresh()->hasRole('trabajador'));
    }

    public function test_user_can_choose_employer_role(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Volt::test('onboarding.elegir-rol')
            ->call('elegir', 'empleador')
            ->assertRedirect(route('perfil.empleador', absolute: false));

        $this->assertTrue($user->fresh()->hasRole('empleador'));
    }

    public function test_invalid_role_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Volt::test('onboarding.elegir-rol')->call('elegir', 'admin')->assertStatus(422);

        $this->assertNull($user->fresh()->rolHanndy());
    }

    public function test_role_cannot_be_changed_by_choosing_again(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        $this->actingAs($user);

        // Al entrar de nuevo a "elegir rol" lo envía a su perfil en vez de dejarlo cambiar.
        $this->get('/elegir-rol')->assertRedirect(route('perfil.trabajador', absolute: false));

        $user = $user->fresh();
        $this->assertTrue($user->hasRole('trabajador'));
        $this->assertFalse($user->hasRole('empleador'));
    }

    public function test_worker_can_create_and_update_profile(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        $this->actingAs($user);

        Volt::test('perfil.trabajador')
            ->set('nombre', 'Carlos')
            ->set('apellido', 'Ruiz')
            ->set('numero_documento', '1020304050')
            ->set('telefono', '3001234567')
            ->set('profesion', 'Electricista')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('perfil_trabajador', ['id_user' => $user->id, 'nombre' => 'Carlos', 'profesion' => 'Electricista']);

        Volt::test('perfil.trabajador')
            ->assertSet('nombre', 'Carlos')
            ->set('profesion', 'Plomero')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertDispatched('perfil-guardado');

        $this->assertSame(1, PerfilTrabajador::where('id_user', $user->id)->count());
        $this->assertSame('Plomero', $user->fresh()->perfilTrabajador->profesion);
    }

    public function test_worker_profile_respects_column_sizes(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        $this->actingAs($user);

        Volt::test('perfil.trabajador')
            ->set('nombre', str_repeat('a', 51))
            ->set('apellido', '')
            ->call('guardar')
            ->assertHasErrors(['nombre' => 'max', 'apellido' => 'required']);
    }

    public function test_long_real_names_are_accepted(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        $this->actingAs($user);

        Volt::test('perfil.trabajador')
            ->set('nombre', 'Maximiliano Alejandro')
            ->set('apellido', 'Rodríguez Valderrama')
            ->set('numero_documento', '1098765432')
            ->set('telefono', '3109876543')
            ->set('profesion', 'Maestro de obra')
            ->set('direccion', 'Calle 45 Sur # 12-34, barrio San Cristóbal')
            ->call('guardar')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('perfil_trabajador', ['id_user' => $user->id, 'nombre' => 'Maximiliano Alejandro']);
    }

    public function test_employer_can_create_profile(): void
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');
        $this->actingAs($user);

        Volt::test('perfil.empleador')
            ->set('razon_social', 'Construcciones SAS')
            ->set('nit', '900123456-7')
            ->set('correo', 'obra@empresa.co')
            ->set('telefono', '6015551234')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('perfil_empleador', ['id_user' => $user->id, 'nit' => '900123456-7']);
    }

    public function test_worker_cannot_open_employer_pages(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        $this->actingAs($user);

        $this->get('/perfil/empleador')->assertForbidden();
    }

    public function test_employer_cannot_open_worker_pages(): void
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');
        $this->actingAs($user);

        $this->get('/perfil/trabajador')->assertForbidden();
    }

    public function test_user_without_profile_is_sent_to_complete_it(): void
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');
        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect(route('perfil.empleador'));
    }

    public function test_employer_dashboard_shows_company(): void
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');
        PerfilEmpleador::create(['id_user' => $user->id, 'razon_social' => 'Obras Ya', 'nit' => '123', 'correo' => 'a@b.co', 'telefono' => '3000000']);
        $this->actingAs($user);

        $this->get('/dashboard')->assertOk()->assertSee('Hola, Obras Ya')->assertSee('Panel de empleador')->assertSee('Mi empresa');
    }
}
