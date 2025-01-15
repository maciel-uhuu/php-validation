<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ClientControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa a criação de um cliente.
     *
     * @return void
     */
    public function test_create_client()
    {
        $user = Client::factory()->create([
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $data = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'is_active' => true,
        ];

        $this->actingAs($user); // Autentica o usuário

        $response = $this->post(route('clients.store'), $data);

        $response->assertRedirect(route('clients.index'));
        $this->assertDatabaseHas('clients', ['email' => 'john.doe@example.com']);
    }

    /**
     * Testa a atualização de um cliente.
     *
     * @return void
     */
    public function test_update_client()
    {
        $user = Client::factory()->create([
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $client = Client::factory()->create();

        $data = [
            'name' => 'Updated Name',
            'email' => 'updated.email@example.com',
        ];

        $this->actingAs($user); // Autentica o usuário

        $response = $this->put(route('clients.update', $client), $data);

        $response->assertRedirect(route('clients.index'));
        $this->assertDatabaseHas('clients', ['email' => 'updated.email@example.com']);
    }

    /**
     * Testa a exclusão de um cliente.
     *
     * @return void
     */
    public function test_delete_client()
    {
        $user = Client::factory()->create([
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $client = Client::factory()->create();

        $this->actingAs($user); // Autentica o usuário

        $response = $this->delete(route('clients.destroy', $client));

        $response->assertRedirect(route('clients.index'));
        $this->assertSoftDeleted('clients', ['id' => $client->id]);
    }
}
