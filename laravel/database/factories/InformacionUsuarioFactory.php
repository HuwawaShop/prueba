<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\InformacionUsuario;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InformacionUsuario>
 */
class InformacionUsuarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'genero' => $this->faker->randomElement(['M', 'F']),
        ];
    }
}
