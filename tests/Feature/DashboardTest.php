<?php

namespace Tests\Feature;

use App\Models\PerfilTrabajador;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_users_without_role_are_sent_to_choose_one(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/dashboard')->assertRedirect(route('elegir-rol'));
    }

    public function test_users_with_role_and_profile_can_visit_the_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('trabajador');
        PerfilTrabajador::create(['id_user' => $user->id, 'nombre' => 'Ana', 'apellido' => 'Gil', 'profesion' => 'Pintora']);
        $this->actingAs($user);

        $this->get('/dashboard')->assertOk()->assertSee('Hola, Ana');
    }
}
