<?php

namespace Database\Factories;

use App\Models\Comentario;
use App\Models\Noticia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comentario>
 */
class ComentarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'noticia_id' => Noticia::factory(),
            'mensaje' => fake()->sentence(),
            'valoracion' => (string) fake()->numberBetween(1, 5),
        ];
    }
}
