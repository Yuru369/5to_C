<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Cliente;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Cliente::class;
    public function definition(): array
    {
        return [
            'Id_cliente' => $this->faker->unique()->randomNumber(3),
            'NombreCliente' => $this->faker->name(),
            'Dirección' => $this->faker->address(),
            'email' => $this->faker->unique()->email(),
            'Telefono' => $this->faker->phoneNumber(10),
            'Empresa' => $this->faker->company(),
        ];
    }
}
