<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Paciente>
 */
class PacienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'NSS' => $this->faker->unique()->numerify('######'),
            'NombreCliente' => $this->faker->name(),
            'Dirección' => $this->faker->address(),
            'Sexo' => $this->faker->randomElement(['M', 'F']),
            'FechaNacimiento' => $this->faker->date()
        ];
    }
}
