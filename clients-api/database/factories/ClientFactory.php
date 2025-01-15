<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => "senha123", // Senha padrão para testes
            'is_active' => $this->faker->boolean(80), // 80% de chance de estar ativo
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
