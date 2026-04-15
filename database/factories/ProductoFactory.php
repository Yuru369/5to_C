<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Nserie' => $this->faker->unique()->randomNumber(5),
            'Nombre' => $this->faker->sentence,
            'Descripcion' => $this->faker->paragraph,
            'Precio' => $this->faker->randomFloat(2, 10, 10000),
            'Stock' => $this->faker->randomNumber(3),
        ];
    }
}
