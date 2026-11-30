<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Elegir rol (RolController) y acceso por rol.
 */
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

        $this->actingAs($user)
            ->post('/elegir-rol', ['rol' => 'trabajador'])
            ->assertRedirect(route('perfil.trabajador.create'));

        $this->assertTrue($user->fresh()->hasRole('trabajador'));
    }

    public function test_user_can_choose_employer_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/elegir-rol', ['rol' => 'empleador'])
            ->assertRedirect(route('perfil.empleador.create'));

        $this->assertTrue($user->fresh()->hasRole('empleador'));
    }

    public function test_invalid_role_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/elegir-rol')
            ->post('/elegir-rol', ['rol' => 'admin'])
            ->assertRedirect('/elegir-rol')
            ->assertSessionHasErrors('rol');

        $this->assertNull($user->fresh()->rolHanndy());
    }

    public function test_role_cannot_be_changed_by_choosing_again(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        $this->actingAs($user);

        $this->get('/elegir-rol')->assertRedirect(route('perfil.trabajador.create'));
        $this->post('/elegir-rol', ['rol' => 'empleador']);

        $user = $user->fresh();
        $this->assertTrue($user->hasRole('trabajador'));
        $this->assertFalse($user->hasRole('empleador'));
    }

    public function test_worker_cannot_open_employer_pages(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        $this->actingAs($user);

        $this->get('/perfil/empleador')->assertForbidden();
        $this->get('/perfil/empleador/crear')->assertForbidden();
        $this->post('/perfil/empleador', [])->assertForbidden();
    }

    public function test_employer_cannot_open_worker_pages(): void
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');
        $this->actingAs($user);

        $this->get('/perfil/trabajador')->assertForbidden();
        $this->put('/perfil/trabajador', [])->assertForbidden();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/perfil/trabajador')->assertRedirect('/login');
        $this->get('/elegir-rol')->assertRedirect('/login');
    }

    public function test_user_without_profile_is_sent_to_create_it(): void
    {
        $user = User::factory()->create();
        $user->assignRole('empleador');
        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect(route('perfil.empleador.create'));
    }
}
