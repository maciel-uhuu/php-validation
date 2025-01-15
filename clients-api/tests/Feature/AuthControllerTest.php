<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa o login de um cliente com credenciais válidas.
     *
     * @return void
     */
    public function test_login_success()
    {
        $client = Client::factory()->create([
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'email' => $client->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('clients.index'));
        $this->assertAuthenticatedAs($client);
    }

    /**
     * Testa o login de um cliente com credenciais inválidas.
     *
     * @return void
     */
    public function test_login_failure()
    {
        $client = Client::factory()->create([
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'email' => $client->email,
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(['login']);
    }

    /**
     * Testa o login de um cliente com conta desativada.
     *
     * @return void
     */
    public function test_login_disabled_account()
    {
        $client = Client::factory()->create([
            'password' => Hash::make('password'),
            'is_active' => false,
        ]);

        $response = $this->post(route('login'), [
            'email' => $client->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['login']);
    }

    /**
     * Testa o logout do usuário.
     *
     * @return void
     */
    public function test_logout()
    {
        $client = Client::factory()->create([
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $this->actingAs($client);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
