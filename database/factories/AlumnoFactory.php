<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Alumno;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alumno>
 */
class AlumnoFactory extends Factory
{
    protected $model = Alumno::class;
    public function definition(): array
    {
        return [
            'AlumnoId' => $this->faker->unique()->randomNumber(4),
            'Nombre' => $this->faker->name(),
            'email' => $this->faker->email(),
            'Dirección' => $this->faker->address(),
            'Cuidad' => $this->faker->city(),
            'Estado' => $this->faker->state(),
            'CodPos' => $this->faker->randomNumber(5),
        ];
    }
}
