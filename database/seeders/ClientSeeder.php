<?php

namespace Database\Seeders;

use App\Models\Clients;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('pt_BR');

        for ($i = 0; $i < 50; $i++) {
            Clients::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->cellphone(false),
                'birth_date' => $faker->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
                'address' => $faker->streetAddress() . ', ' . $faker->city() . ' - ' . $faker->stateAbbr(),
                'is_active' => $faker->boolean(80), // 80% chance de estar ativo
                'password' => Hash::make('123456789'),
            ]);
        }
    }
}
